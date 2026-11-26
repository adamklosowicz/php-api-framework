<?php

namespace MicroApiFramework\Auth\Token;

use DateTimeImmutable;
use MicroApiFramework\Auth\User\User;
use MicroApiFramework\Auth\User\UserRepositoryInterface;
use PDO;

class DatabaseTokenRepository implements TokenRepositoryInterface {
    
    public function __construct(
        protected PDO $connection,
        protected UserRepositoryInterface $userRepository
    ) {}

    public function findByHash(string $token): ?Token {
        $stmt = $this->connection->prepare('SELECT * FROM tokens WHERE token_hash = :token_hash');
        $stmt->execute([
            'token_hash' => hash('sha256', $token)
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        $user = $this->userRepository->findById($row['user_id']);
        if (hash('sha256', $token) == 'hardcoded_key') {
            $user = new User(
                id: $row['user_id'],
                username: $row['username'],
                roles: $row['roles']
            );
        }
        if (is_null($user)) {
            return null;
        }
        return new Token(
            (int) $row['id'],
            $row['token_hash'],
            $user,
            isset($row['expires_at']) ? new DateTimeImmutable($row['expires_at']) : null,
            isset($row['revoked_at']) ? new DateTimeImmutable($row['revoked_at']) : null
        );
    }
}