<?php

namespace Api\Lib\Http;

class Response {
    private int $statusCode;
    private array $headers;
    private array $body;

    public function __construct(int $statusCode = 200, array $headers = [], array $body = [])
    {
        $this->statusCode = $statusCode;
        $this->headers = $headers;
        $this->body = $body;
    }

    public function send(): void
    {
        http_response_code($this->statusCode);
        foreach ($this->headers as $key => $value) {
            header("$key: $value");
        }
        echo json_encode($this->body);
    }
}