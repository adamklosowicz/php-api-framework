<?php

namespace MicroApiFramework\Auth\Authentication;

use MicroApiFramework\Auth\User\UserInterface;
use MicroApiFramework\Config\Config;
use MicroApiFramework\Http\Request;

interface AuthenticatorInterface {
    public function authenticate(Config $config, Request $request): ?UserInterface;
}