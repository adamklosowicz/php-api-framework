<?php

namespace MicroApiFramework\Auth\Authorization;

class RoleAuthorization extends AbstractAuthorization {
    
    public function isGranted(string $permission): bool {
        return in_array($permission, $this->request->getUser()->getRoles());
    }
}