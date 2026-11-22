<?php

namespace MicroApiFramework\Processing;

use MicroApiFramework\Config\Config;
use MicroApiFramework\Exceptions\ResponseException;
use MicroApiFramework\Http\HttpStatus;
use MicroApiFramework\Http\Request;
use MicroApiFramework\Http\Response;
use MicroApiFramework\Processing\Validation\ProcessValidator;
use MicroApiFramework\Processing\Validation\Validator;
use MicroApiFramework\Routing\Route;
use Throwable;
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
        } catch (Throwable $ex) {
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
            $response = call_user_func_array($handler, array_values($params));
        } catch (TypeError $ex) {
            throw new ResponseException(
                errorMsg: 'Invalid URI parameter values. Check your request!',
                statusCode: HttpStatus::BAD_REQUEST,
                debugMsg: $ex->getMessage(),
                trace: $ex->getTrace()
            );
        } catch (Throwable $ex) {
            throw new ResponseException(
                debugMsg: $ex->getMessage(),
                trace: $ex->getTrace()
            );
        }
        
        ProcessValidator::validateResponse($response);
        return $response;
    }
}