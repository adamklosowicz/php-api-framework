<?php

namespace MicroApiFramework\Auth\User;

interface UserInterface {
    public function getId(): string;

    public function getRoles(): array;
}