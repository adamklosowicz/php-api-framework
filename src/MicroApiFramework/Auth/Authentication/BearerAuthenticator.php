<?php

namespace MicroApiFramework\Auth\Authentication;

use MicroApiFramework\Auth\Token\TokenRepositoryFactory;
use MicroApiFramework\Auth\User\UserInterface;
use MicroApiFramework\Config\Config;
use MicroApiFramework\Exceptions\ResponseException;
use MicroApiFramework\Http\Request;

class BearerAuthenticator implements AuthenticatorInterface {
    
    public function authenticate(Config $config, Request $request): ?UserInterface {
        $authorization = $request->getHeader('Authorization');

        preg_match('/^Bearer\s+(\S+)$/i', $authorization, $matches);

        $token = $matches[1] ?? null;

        if (is_null($token === null)) {
            throw new ResponseException('Missing bearer token.');
        }

        $provider = TokenRepositoryFactory::create($config, "database");
        $token = $provider->findByHash($token);

        if (is_null($token)) {
            throw new ResponseException('Authentication failed.');
        }
        return $token->getUser();
    }
}