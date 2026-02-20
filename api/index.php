<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Api\Lib\Http\Request;
use Api\Lib\Http\Response;
use Api\Lib\Router\Router;

try {
    $request = new Request();
    $response = Router::run($request);
    $response->send();
    exit();
} catch (Exception $e) {
    $response = new Response(500, [], ['error' => 'Internal Server Error']);
}