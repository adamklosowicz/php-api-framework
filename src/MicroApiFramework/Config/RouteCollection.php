<?php

namespace MicroApiFramework\Config;

use MicroApiFramework\Routing\Route;

class RouteCollection {

    protected array $routes = [];

    final public function getAll(): array {
        return $this->routes;
    }

    final public function add(string $name, Route $route): void {
        $this->routes[$name] = $route;
    }

    final public function find(string $method, string $uri): ?Route {
        foreach ($this->routes as $route) {
            if ($route->matches($method, $uri)) {
                return $route;
            }
        }
        return null;
    }
}