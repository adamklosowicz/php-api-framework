<?php

namespace MicroApiFramework\Processing;

use Error;
use Exception;
use MicroApiFramework\Auth\Authorization\RoleAuthorization;
use MicroApiFramework\Auth\Middleware\AuthenticationMiddleware;
use MicroApiFramework\Auth\Middleware\AuthorizationMiddleware;
use MicroApiFramework\Config\Config;
use MicroApiFramework\Exceptions\ResponseException;
use MicroApiFramework\Http\HttpStatus;
use MicroApiFramework\Http\Request;
use MicroApiFramework\Http\Response;
use MicroApiFramework\Processing\Validation\ProcessValidator;
use MicroApiFramework\Processing\Validation\Validator;
use MicroApiFramework\Routing\Route;
use TypeError;

class RequestHandler {

    public function __construct(
        protected Config $config,
        protected ?Route $route,
        protected Request $request
    ) {}
    
    public function process(): Response {
        try {
            return $this->validateAndDispatch();
        } catch (ResponseException $ex) {
            return $ex->getResponse($this->config->isDebug());
        }
    }

    protected function validateAndDispatch(): Response {
        ProcessValidator::validateRoute($this->route);

        try {
            $controller = $this->route->getControllerObject($this->request);
        } catch (Exception $ex) {
            throw new ResponseException(
                debugMsg: $ex->getMessage(),
                trace: $ex->getTrace()
            ); 
        }
        ProcessValidator::validateController($controller);

        Validator::validate($this->route->getQueryParams(), $this->request->getQueryParams());
        Validator::validate($this->route->getBody(), $this->request->getBody(), 'body');

        $handler = [$controller, $this->route->getAction()];
        $params = $this->route->getUriParams($this->request->getUri());
        try {
            $authenticationHandler = $this->route->getAuthenticationHandler($this->request);
            if (!is_null($authenticationHandler)) {
                $authentication = new AuthenticationMiddleware($this->config, $authenticationHandler);
                $next = fn() => call_user_func_array($handler, array_values($params));
                $authorizationHandler = $this->route->getAuthorizationHandler();
                if (!is_null($authorizationHandler)) {
                    $authorization = new AuthorizationMiddleware($this->route);
                    $next = fn() => $authorization->handle($this->request, $next);
                    $response = $authentication->handle($this->request, $next);
                }
                $response = $authentication->handle($this->request, $next);
            } else {
                $response = call_user_func_array($handler, array_values($params));
            }
        } catch (TypeError $ex) {
            throw new ResponseException(
                errorMsg: 'Invalid URI parameter values. Check your request!',
                statusCode: HttpStatus::BAD_REQUEST,
                debugMsg: $ex->getMessage(),
                trace: $ex->getTrace()
            );
        } catch (Error $ex) {
            throw new ResponseException(
                debugMsg: $ex->getMessage(),
                trace: $ex->getTrace()
            );
        } catch (ResponseException $ex) {
            throw $ex;
        } catch (Exception $ex) {
            throw new ResponseException(
                debugMsg: $ex->getMessage(),
                trace: $ex->getTrace()
            );
        }
        
        ProcessValidator::validateResponse($response);
        return $response;
    }
}