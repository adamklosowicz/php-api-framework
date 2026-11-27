<?php

namespace MicroApiFramework\Auth\User;

use MicroApiFramework\Config\Config;
use MicroApiFramework\Exceptions\ResponseException;

class UserRepositoryFactory {

    public static function create(Config $config, string $type): UserRepositoryInterface {
        return match ($type) {
            "database" => self::getDatabaseRepository($config),
            default => throw new ResponseException(debugMsg: 'Invalid user repository')
        };
    }

    public static function getDatabaseRepository(Config $config): DatabaseUserRepository {
        $pdo = $config->getDatabase()->getConnection();
        return new DatabaseUserRepository($pdo);
    }
}