<?php

namespace MicroApiFramework\Auth\Token;

use Exception;
use MicroApiFramework\Auth\User\DatabaseUserRepository;
use MicroApiFramework\Config\Config;

class TokenRepositoryFactory {

    static public function create(Config $config, string $type): TokenRepositoryInterface {
        return match ($type) {
            "database" => self::getDatabaseRepository($config),
            default => throw new Exception('Invalid token repository')
        };
    }

    static public function getDatabaseRepository(Config $config): DatabaseTokenRepository {
        $pdo = $config->getDatabase()->getConnection();
        return new DatabaseTokenRepository($pdo, new DatabaseUserRepository($pdo));
    }
}