<?php

namespace MicroApiFramework\Auth\Authorization;

use MicroApiFramework\Http\Request;

abstract class AbstractAuthorization {

    public function __construct(
        protected Request $request
    ) {}

    abstract public function isGranted(string $permission): bool;
}