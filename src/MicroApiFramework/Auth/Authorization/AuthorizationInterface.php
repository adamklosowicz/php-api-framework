<?php

namespace MicroApiFramework\Auth\Authorization;

use MicroApiFramework\Auth\User\UserInterface;

interface AuthorizationInterface {
    public function isGranted(UserInterface $user, string $permission): bool;
}