<?php

namespace MicroApiFramework\Auth\Authentication;

use MicroApiFramework\Auth\Token\TokenRepositoryFactory;
use MicroApiFramework\Auth\User\UserInterface;
use MicroApiFramework\Exceptions\ResponseException;

class ApiKeyAuthenticator extends AbstractAuthenticator {
    
    public function authenticate(): ?UserInterface {
        $apiKey = $this->request->getHeader('X-API-Key');

        if (is_null($apiKey)) {
            throw new ResponseException('Missing API key.');
        }
        
        $provider = TokenRepositoryFactory::create($this->config, "database");
        $token = $provider->findByHash($apiKey);

        if (is_null($token)) {
            throw new ResponseException('Authentication failed.');
        }
        return $token->getUser();
    }
}