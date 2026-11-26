<?php

namespace MicroApiFramework\Auth\Middleware;

use MicroApiFramework\Auth\Authorization\AuthorizationInterface;
use MicroApiFramework\Exceptions\ResponseException;
use MicroApiFramework\Http\HttpStatus;
use MicroApiFramework\Http\Request;
use MicroApiFramework\Http\Response;

class AuthorizationMiddleware implements MiddlewareInterface {

    public function __construct(
        protected AuthorizationInterface $authorizationHandler,
        protected string $requiredRole
    ) {}

    public function handle(Request $request, callable $next): Response {
        $user = $request->getUser();

        if (is_null($user)) {
            throw new ResponseException(
                errorMsg: 'Unauthorized',
                statusCode: HttpStatus::UNAUTHORIZED
            );
        }
        if (!$this->authorizationHandler->isGranted($user, $this->requiredRole)) {
            throw new ResponseException(
                errorMsg: 'Forbidden',
                statusCode: HttpStatus::FORBIDDEN
            );
        }
        return $next($request);
    }
}