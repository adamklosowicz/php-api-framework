<?php

namespace MicroApiFramework\Auth\Authorization;

use MicroApiFramework\Exceptions\ResponseException;

class RoleAuthorization extends AbstractAuthorization {
    
    public function isGranted(): bool {
        $requiredRole = $this->authEntity->getRole();
        if (empty($requiredRole)) {
            throw new ResponseException(debugMsg: 'Required param \'role\' is not defined for authorization handler in route definition.');
        }
        return in_array($requiredRole, $this->request->getUser()->getRoles());
    }
}