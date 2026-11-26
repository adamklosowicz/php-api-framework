<?php

namespace MicroApiFramework\Auth\Token;

use DateTimeImmutable;
use MicroApiFramework\Auth\User\UserInterface;

class Token {

    public function __construct(
        private int $id,
        private string $tokenHash,
        private UserInterface $user,
        private ?DateTimeImmutable $expiresAt = null,
        private ?DateTimeImmutable $revokedAt = null
    ) {}

    public function getTokenHash(): string {
        return $this->tokenHash;
    }

    public function getUser(): UserInterface {
        return $this->user;
    }

    public function isExpired(): bool {
        return $this->expiresAt !== null
            && $this->expiresAt <= new DateTimeImmutable();
    }

    public function isRevoked(): bool {
        return $this->revokedAt !== null;
    }
}