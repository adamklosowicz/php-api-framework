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
            [$keysExist, $msg] = $this->keysExist(['name', 'user', 'password'], $config['database'], "Missing required field '<placeholder>' in database config.");
            if (!$keysExist) {
                throw new Exception($msg);
            }
            $this->db = Database::getInstance(
                host: $config['database']['host'] ?? 'localhost',
                driver: $config['database']['driver'] ?? 'mysql',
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
                    isset($entity['authenticationHandler']),
                    $entity['authorizationHandler'] ?? null,
                    isset($entity['authorizationHandler']),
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

                [$keyExists, $msg] = $this->keyExists('name', $route, 'Missing route name in config.');
                if (!$keyExists) {
                    throw new Exception($msg);
                }
                [$keysExist, $msg] = $this->keysExist(['path', 'controller', 'action'], $route, "Missing required param '<placeholder>' for route '{$route['name']}'.");
                if (!$keysExist) {
                    throw new Exception($msg);
                }
                $this->routes->add($route['name'], 
                    new Route(
                        $route['method'] ?? 'GET', 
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

    protected function keysExist(array $keys, array $array, string $msg, string $placeholder = '<placeholder>'): array {
        foreach ($keys as $key) {
            $result = $this->keyExists($key, $array, $msg, $placeholder);
            if (!$result[0]) {
                return $result;
            }
        }
        return [true, ''];
    }

    protected function keyExists(string $key, array $array, string $msg, string $placeholder = '<placeholder>'): array {
        if (isset($array[$key])) {
            return [true, ''];
        }
        return [false, str_replace($placeholder, $key, $msg)];
    }
}