<?php

namespace MicroApiFramework\Auth\User;

use Exception;
use MicroApiFramework\Config\Config;

class UserRepositoryFactory {

    static public function create(Config $config, string $type): UserRepositoryInterface {
        return match ($type) {
            "database" => self::getDatabaseRepository($config),
            default => throw new Exception('Invalid user repository')
        };
    }

    static public function getDatabaseRepository(Config $config): DatabaseUserRepository {
        $pdo = $config->getDatabase()->getConnection();
        return new DatabaseUserRepository($pdo);
    }
}