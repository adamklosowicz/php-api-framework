<?php

namespace MicroApiFramework\Auth\Token;

use MicroApiFramework\Auth\User\DatabaseUserRepository;
use MicroApiFramework\Config\Config;
use MicroApiFramework\Exceptions\ResponseException;

class TokenRepositoryFactory {

    public static function create(Config $config, string $type = 'database'): TokenRepositoryInterface {
        return match ($type) {
            'database' => self::getDatabaseRepository($config),
            default => throw new ResponseException(debugMsg: 'Invalid token repository')
        };
    }

    public static function getDatabaseRepository(Config $config): DatabaseTokenRepository {
        $pdo = $config->getDatabase()->getConnection();
        return new DatabaseTokenRepository($pdo, new DatabaseUserRepository($pdo));
    }
}