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
        if (!$this->route->getAuthEntity()->getAuthorizationHandler($request)->isGranted()) {
            throw new ResponseException(
                errorMsg: 'Forbidden',
                statusCode: HttpStatus::FORBIDDEN
            );
        }
        return $next($request);
    }
}