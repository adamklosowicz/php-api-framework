<?php

namespace MicroApiFramework\Auth\Token;

interface TokenRepositoryInterface {
    public function findByHash(string $tokenHash): ?Token;

    // public function save(Token $token): void;

    // public function revoke(Token $token): void;

    // public function deleteExpired(): int;
}