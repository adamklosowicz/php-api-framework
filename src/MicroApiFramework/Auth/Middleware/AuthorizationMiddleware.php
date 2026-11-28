<?php

namespace MicroApiFramework\Auth\Middleware;

use MicroApiFramework\Exceptions\ResponseException;
use MicroApiFramework\Http\HttpStatus;
use MicroApiFramework\Http\Request;
use MicroApiFramework\Http\Response;
use MicroApiFramework\Routing\Route;

class AuthorizationMiddleware implements MiddlewareInterface {

    public function __construct(
        protected Route $route,
    ) {}

    public function handle(Request $request, callable $next): Response {
        $user = $request->getUser();

        if (is_null($user)) {
            throw new ResponseException(
                errorMsg: 'Unauthorized',
                statusCode: HttpStatus::UNAUTHORIZED
            );
        }
        $requiredRole = $this->route->getAuthEntity()->getRole();
        if (empty($requiredRole)) {
            throw new ResponseException(debugMsg: 'Required param \'role\' is not defined for authorization handler in route definition.');
        }
        if (!$this->route->getAuthEntity()->getAuthorizationHandler($request)->isGranted($requiredRole)) {
            throw new ResponseException(
                errorMsg: 'Forbidden',
                statusCode: HttpStatus::FORBIDDEN
            );
        }
        return $next($request);
    }
}