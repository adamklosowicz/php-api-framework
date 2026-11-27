<?php

namespace MicroApiFramework\Config;

use Exception;
use MicroApiFramework\Routing\Route;
use Symfony\Component\Yaml\Yaml;

class Config {

    protected bool $debug = false;
    protected ?Database $db = null;
    protected ?RouteCollection $routes = null;

    public function __construct(string $configYmlPath) {
        $config = Yaml::parseFile($configYmlPath);

        if (isset($config['debug'])) {
            $this->debug = (bool) $config['debug'];
        }
        if (isset($config['database'])) {
            $this->db = Database::getInstance(
                host: $config['database']['host'],
                driver: $config['database']['driver'],
                name: $config['database']['name'],
                user: $config['database']['user'],
                password: $config['database']['password'],
                port: $config['database']['port'] ?? 3306
            );
        }
        $this->routes = new RouteCollection();
        if (isset($config['routes'])) {
            foreach ($config['routes'] ?? [] as $route) {
                $authentication = $route['authentication_handler'] ?? null;
                $authorization = $route['authorization_handler'] ?? null;
                $role = $route['role'] ?? null;
                $queryParams = $route['queryParams'] ?? [];
                $body = $route['body'] ?? [];
                $this->routes->add($route['name'], 
                    new Route($route['method'], 
                        $route['path'], 
                        $authentication, 
                        $authorization, 
                        $role, 
                        $route['controller'], 
                        $route['action'], 
                        $queryParams, 
                        $body
                    )
                );
            }
        } else {
            throw new Exception('Routes are not defined in config.');
        }
    }

    public function isDebug(): bool {
        return $this->debug;
    }

    public function getDatabase(): Database {
        return $this->db;
    }

    public function getRoutes(): RouteCollection {
        return $this->routes;
    }
}