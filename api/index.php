<?php

require_once __DIR__ . '/../vendor/autoload.php';

try {
    $request = new \Api\Lib\Http\Request();
    $response = \Api\Lib\Http\Router::run($request);
    $response->send();
    exit();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}