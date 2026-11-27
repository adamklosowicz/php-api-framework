<?php

namespace MicroApiFramework\Processing;

use MicroApiFramework\Http\Request;

class Controller {

    public function __construct(
        protected Request $request
    ) {}
}