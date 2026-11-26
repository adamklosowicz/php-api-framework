<?php

namespace MicroApiFramework\Auth\Middleware;

use MicroApiFramework\Http\Request;
use MicroApiFramework\Http\Response;

interface MiddlewareInterface {
    public function handle(Request $request, callable $next): Response;
}