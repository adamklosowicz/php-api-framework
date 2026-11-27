<?php

namespace MicroApiFramework\Auth\Middleware;

use MicroApiFramework\Config\Config;
use MicroApiFramework\Exceptions\ResponseException;
use MicroApiFramework\Http\HttpStatus;
use MicroApiFramework\Http\Request;
use MicroApiFramework\Http\Response;
use MicroApiFramework\Routing\Route;

class AuthenticationMiddleware implements MiddlewareInterface {

    public function __construct(
        protected Config $config,
        protected Route $route,
    ) {}

    public function handle(Request $request, callable $next): Response {
        $user = $this->route
            ->getAuthEntity()
            ->getAuthenticationHandler($request)
            ->authenticate($this->config, $request);

        if (is_null($user)) {
            throw new ResponseException(
                errorMsg: 'Unauthenticated',
                statusCode: HttpStatus::UNAUTHORIZED
            );
        }
        $request->setUser($user);

        return $next($request);
    }
}