<?php

namespace MicroApiFramework\Auth\Authentication;

use MicroApiFramework\Auth\Token\TokenRepositoryFactory;
use MicroApiFramework\Auth\User\UserInterface;
use MicroApiFramework\Config\Config;
use MicroApiFramework\Exceptions\ResponseException;
use MicroApiFramework\Http\Request;

class ApiKeyAuthenticator implements AuthenticatorInterface {
    
    public function authenticate(Config $config, Request $request): ?UserInterface {
        $apiKey = $request->getHeader('X-API-Key');

        if (is_null($apiKey)) {
            throw new ResponseException('Missing API key.');
        }
        
        $provider = TokenRepositoryFactory::create($config, "database");
        $token = $provider->findByHash($apiKey);

        if (is_null($token)) {
            throw new ResponseException('Authentication failed.');
        }
        return $token->getUser();
    }
}