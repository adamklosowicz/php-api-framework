<?php

namespace MicroApiFramework\Auth\User;

class User implements UserInterface {

    public function __construct(
        protected string|int $id,
        protected string $username,
        protected string $roles
    ) {}

    public function getId(): string {
        return $this->id;
    }

    public function getRoles(): array {
        return json_decode($this->roles, true);
    }
}