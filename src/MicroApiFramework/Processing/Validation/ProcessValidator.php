<?php

namespace MicroApiFramework\Processing\Validation;

use MicroApiFramework\Exceptions\ResponseException;
use MicroApiFramework\Http\HttpStatus;
use MicroApiFramework\Http\Response;
use MicroApiFramework\Processing\Controller;
use MicroApiFramework\Routing\Route;

class ProcessValidator {

    public static function validateRoute(?Route $route): void {
        if (is_null($route)) {
            throw new ResponseException(
                errorMsg: 'Invalid URI!',
                statusCode: HttpStatus::NOT_FOUND
            );
        }
    }

    public static function validateController(mixed $controller): void {
        if (!$controller instanceof Controller) {
            throw new ResponseException(
                debugMsg: 'Route controller has wrong implementation.'
            );
        }
    }

    public static function validateResponse(mixed $response): void {
        if (!$response instanceof Response) {
            throw new ResponseException(
                debugMsg: 'Request handler must return a Response instance.'
            );
        }
    }
}