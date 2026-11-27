<?php

namespace MicroApiFramework\Config;

use Exception;
use MicroApiFramework\Auth\AuthEntity;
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
        
        $authEntities = [];
        if (isset($config['authEntities'])) {
            foreach ($config['authEntities'] as $name => $entity) {
                $authEntities[$name] = new AuthEntity(
                    $entity['authenticationHandler'] ?? null,
                    $entity['authorizationHandler'] ?? null,
                    $entity['role'] ?? null
                );
            }
        }

        $this->routes = new RouteCollection();
        if (isset($config['routes'])) {
            foreach ($config['routes'] ?? [] as $route) {
                $authEntityName = $route['authEntity'] ?? '';
                $authEntity = $authEntities[$authEntityName] ?? null;
                $queryParams = $route['queryParams'] ?? [];
                $body = $route['body'] ?? [];
                $this->routes->add($route['name'], 
                    new Route($route['method'], 
                        $route['path'],
                        $route['controller'], 
                        $route['action'], 
                        $authEntity,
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