<?php

namespace MicroApiFramework\Http;

class Response {
    
    public function __construct(
        protected mixed $data,
        protected int $statusCode = HttpStatus::OK,
        protected array $headers = []
    ) {}

    public function send(): void {
        http_response_code($this->statusCode);

        header('Content-Type: application/json');
        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }

        echo json_encode($this->data);
    }
}