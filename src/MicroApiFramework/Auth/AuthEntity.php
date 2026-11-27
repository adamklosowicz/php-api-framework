<?php

namespace MicroApiFramework\Auth;

use Error;
use MicroApiFramework\Auth\Authentication\AuthenticatorInterface;
use MicroApiFramework\Auth\Authorization\AuthorizationInterface;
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

    public function getAuthenticationHandler(Request $request): AuthenticatorInterface {
        if (!is_null($this->authenticationHandler)) {
            try {
                return new $this->authenticationHandler($request);
            } catch (Error $ex) {
                throw new ResponseException(
                    debugMsg: "Invalid authencation handler: {$ex->getMessage()}",
                    trace: $ex->getTrace()
                );
            }
        }
        throw new ResponseException(debugMsg: 'Missing authencation handler.');
    }

    public function getAuthorizationHandler(): AuthorizationInterface {
        if (!is_null($this->authorizationHandler)) {
            try {
                return new $this->authorizationHandler();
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