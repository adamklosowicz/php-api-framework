<?php

namespace MicroApiFramework\Auth\Authorization;

use MicroApiFramework\Auth\Authorization\AuthorizationInterface;
use MicroApiFramework\Auth\User\UserInterface;

class RoleAuthorization implements AuthorizationInterface {
    
    public function isGranted(UserInterface $user, string $permission): bool {
        return in_array($permission, $user->getRoles());
    }
}