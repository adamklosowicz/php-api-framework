<?php

namespace MicroApiFramework\Auth\User;

interface UserRepositoryInterface {
    public function findById(string|int $id): ?UserInterface;

    public function findByUsername(string $username): ?UserInterface;
}