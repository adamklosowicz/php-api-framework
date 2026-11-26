<?php

namespace MicroApiFramework\Auth\User;

use PDO;

class DatabaseUserRepository implements UserRepositoryInterface {
    
    public function __construct(
        protected PDO $connection
    ) {}

    public function findById(string|int $id): ?UserInterface {
        $stmt = $this->connection->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute([
            'id' => $id
        ]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return new User(
            id: (int) $user['id'],
            username: $user['username'],
            roles: $user['roles']
        );
    }

    public function findByUsername(string $username): ?UserInterface {
        $stmt = $this->connection->prepare('SELECT * FROM users WHERE username = :username');
        $stmt->execute([
            'username' => $username
        ]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return new User(
            id: (int) $user['id'],
            username: $user['username'],
            roles: $user['roles']
        );
    }
}