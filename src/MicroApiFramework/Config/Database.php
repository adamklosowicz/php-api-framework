<?php

namespace MicroApiFramework\Config;

use LogicException;
use PDO;

class Database {
    
    private static ?self $instance = null;

    protected ?PDO $connection = null;

    private function __construct(
        protected string $host,
        protected string $driver,
        protected string $name,
        protected string $user,
        protected string $password,
        protected int $port = 3306
    ) {
        $dsn = sprintf(
            '%s:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $this->driver,
            $this->host,
            $this->port,
            $this->name
        );

        $this->connection = new PDO(
            $dsn,
            $this->user,
            $this->password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }

    public static function getInstance(
        string $host,
        string $driver,
        string $name,
        string $user,
        string $password,
        int $port = 3306
    ): self {
        if (self::$instance === null) {
            self::$instance = new self(
                $host,
                $driver,
                $name,
                $user,
                $password,
                $port
            );
        }

        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->connection;
    }

    private function __clone() {}

    public function __wakeup(): void {
        throw new LogicException('Cannot unserialize singleton');
    }
}