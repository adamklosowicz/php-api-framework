<?php

namespace MicroApiFramework\Auth\Authentication;

use MicroApiFramework\Auth\User\UserInterface;
use MicroApiFramework\Config\Config;
use MicroApiFramework\Http\Request;

abstract class AbstractAuthenticator {

    public function __construct(
        protected Config $config,
        protected Request $request
    ) {}

    abstract public function authenticate(): ?UserInterface;
}