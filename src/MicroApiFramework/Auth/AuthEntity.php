<?php

namespace MicroApiFramework\Auth;

use Error;
use MicroApiFramework\Auth\Authentication\AbstractAuthenticator;
use MicroApiFramework\Auth\Authorization\AbstractAuthorization;
use MicroApiFramework\Config\Config;
use MicroApiFramework\Exceptions\ResponseException;
use MicroApiFramework\Http\Request;

class AuthEntity {

    public function __construct(
        protected ?string $authenticationHandler,
        protected bool $authenticationRequired,
        protected ?string $authorizationHandler,
        protected bool $authorizationRequired,
        protected ?string $role,
    ) {}

    public function isAuthenticationRequired(): bool {
        return $this->authenticationRequired;
    }

    public function isAuthorizationRequired(): bool {
        return $this->authorizationRequired;
    }

    public function getAuthenticationHandler(Config $config, Request $request): AbstractAuthenticator {
        if (!is_null($this->authenticationHandler)) {
            try {
                return new $this->authenticationHandler($config, $request);
            } catch (Error $ex) {
                throw new ResponseException(
                    debugMsg: "Invalid authencation handler: {$ex->getMessage()}",
                    trace: $ex->getTrace()
                );
            }
        }
        throw new ResponseException(debugMsg: 'Missing authencation handler.');
    }

    public function getAuthorizationHandler(Request $request): AbstractAuthorization {
        if (!is_null($this->authorizationHandler)) {
            try {
                return new $this->authorizationHandler($this, $request);
            } catch (Error $ex) {
                throw new ResponseException(
                    debugMsg: "Invalid authorization handler: {$ex->getMessage()}",
                    trace: $ex->getTrace()
                );
            }
        }
        throw new ResponseException(debugMsg: 'Missing authorization handler.');
    }

    public function getRole(): string {
        return $this->role ?? '';
    }
}