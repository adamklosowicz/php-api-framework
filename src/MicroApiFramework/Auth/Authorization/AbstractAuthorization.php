<?php

namespace MicroApiFramework\Auth\Authorization;

use MicroApiFramework\Auth\AuthEntity;
use MicroApiFramework\Http\Request;

abstract class AbstractAuthorization {

    public function __construct(
        protected AuthEntity $authEntity,
        protected Request $request
    ) {}

    abstract public function isGranted(): bool;
}