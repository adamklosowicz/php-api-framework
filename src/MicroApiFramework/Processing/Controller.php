<?php

namespace MicroApiFramework\Processing;

use MicroApiFramework\Exceptions\ResponseException;
use MicroApiFramework\Http\HttpStatus;
use MicroApiFramework\Http\Request;

class Controller {

    public function __construct(
        protected Request $request
    ) {}
}