<?php

namespace MicroApiFramework\Http;

use MicroApiFramework\Auth\User\UserInterface;

class Request {

    protected ?UserInterface $user = null;
    
    public function __construct(
        protected string $method,
        protected string $uri,
        protected array $headers,
        protected array $queryParams,
        protected array $body
    ) {
        $this->uri = $this->removeTrailingChar($uri);
    }

    public static function capture(): self {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];

        return new self(
            $_SERVER['REQUEST_METHOD'],
            parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),
            getallheaders() ?? [],
            $_GET,
            $body
        );
    }

    public function getMethod(): string {
        return $this->method;
    }

    public function getUri(): string {
        return $this->uri;
    }

    public function getHeader(string $name): ?string {
        foreach ($this->headers as $key => $value) {
            if (strcasecmp($key, $name) === 0) {
                return is_string($value) ? $value : null;
            }
        }
        return null;
    }

    public function getQueryParams(): array {
        return $this->queryParams;
    }

    public function getBody(): array {
        return $this->body;
    }

    public function setUser(UserInterface $user): void {
        $this->user = $user;
    }

    public function getUser(): ?UserInterface {
        return $this->user;
    }

    public function isAuthenticated(): bool {
        return !is_null($this->user);
    }
    
    protected function removeTrailingChar(string $string, string $char = '/'): string {
        if (str_ends_with($string, $char)) {
            return substr($string, 0, -strlen($char));
        }
        return $string;
    }
}