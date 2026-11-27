<?php

namespace MicroApiFramework\Routing;

use Error;
use MicroApiFramework\Auth\Authentication\AuthenticatorInterface;
use MicroApiFramework\Auth\Authorization\AuthorizationInterface;
use MicroApiFramework\Exceptions\ResponseException;
use MicroApiFramework\Http\Request;
use MicroApiFramework\Processing\Controller;

class Route {

    public function __construct(
        protected string $method,
        protected string $path,
        protected ?string $authentication,
        protected ?string $authorization,
        protected ?string $role,
        protected string $controller,
        protected string $action,
        protected array $queryParams,
        protected array $body
    ) {}

    public function getMethod(): string {
        return $this->method;
    }

    public function getAuthenticationHandler(Request $request): AuthenticatorInterface {
        if (!is_null($this->authentication)) {
            try {
                return new $this->authentication($request);
            } catch (Error $ex) {
                throw new ResponseException(
                    debugMsg: "Invalid authencation handler: {$ex->getMessage()}",
                    trace: $ex->getTrace()
                );
            }
        }
        throw new ResponseException(debugMsg: 'Missing authencation handler.');
    }

    public function getAuthorizationHandler(): AuthorizationInterface {
        if (!is_null($this->authorization)) {
            try {
                return new $this->authorization();
            } catch (Error $ex) {
                throw new ResponseException(
                    debugMsg: "Invalid authorization handler: {$ex->getMessage()}",
                    trace: $ex->getTrace()
                );
            }
        }
        throw new ResponseException(debugMsg: 'Missing authorization handler.');
    }

    public function getRole(): string {
        return $this->role ?? '';
    }

    public function getControllerObject(Request $request): Controller {
        return new $this->controller($request);
    }

    public function getAction(): string {
        return $this->action;
    }

    public function getQueryParams(): array {
        return $this->queryParams;
    }

    public function getBody(): array {
        return $this->body;
    }

    final public function matches(string $method, string $uri): bool {
        if ($this->method !== strtoupper($method)) {
            return false;
        }
        $pattern = $this->getPathPattern();
        return (bool) preg_match($pattern, $uri);
    }

    final public function getUriParams(string $uri): array {
        preg_match_all('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', $this->path, $parameterNames);
        $pattern = $this->getPathPattern();
        preg_match($pattern, $uri, $matches);
        array_shift($matches);
        return array_combine($parameterNames[1], $matches) ?: [];
    }

    final protected function getPathPattern(): string {
        $path = preg_quote($this->path, '#');
        $pattern = preg_replace('/\\\\\{[a-zA-Z_][a-zA-Z0-9_]*\\\\\}/', '([^/]+)', $path);
        return "#^$pattern$#";
    }
}