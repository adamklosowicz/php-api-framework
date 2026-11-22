<?php

namespace MicroApiFramework\Exceptions;

use Exception;
use MicroApiFramework\Http\HttpStatus;
use MicroApiFramework\Http\Response;

class ResponseException extends Exception {
    
    public function __construct(
        protected string $errorMsg = 'Request cannot be processed.',
        protected int $statusCode = HttpStatus::INTERNAL_SERVER_ERROR,
        protected ?string $debugMsg = null,
        protected ?array $trace = null,
        protected ?array $issues = null
    ) {}
    
    public function getResponse(bool $isDebug): Response {
        $responseArr = ['error' => $this->errorMsg];
        if (!is_null($this->issues)) {
            $responseArr['issues'] = $this->issues;
        }
        if ($isDebug) {
            if (!is_null($this->debugMsg)) {
                $responseArr['debug'] = $this->debugMsg;
            }
            if (!is_null($this->trace)) {
                $responseArr['trace'] = $this->trace;
            }
        }
        return new Response($responseArr, $this->statusCode);
    }
}