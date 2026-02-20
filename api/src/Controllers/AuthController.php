<?php

namespace Api\Controllers;

class AuthController extends \Api\Lib\Controller\AbstractController
{
    public function handle(\Api\Lib\Http\Request $request): \Api\Lib\Http\Response
    {
        $data = $request->getBody();
        if (!isset($data['username']) || !isset($data['password'])) {
            return new \Api\Lib\Http\Response(400, [], ['error' => 'Username and password are required']);
        }
        if ($data['username'] === 'admin' && $data['password'] === 'password') {
            return new \Api\Lib\Http\Response(200, [], ['message' => 'Login successful']);
        } else {
            return new \Api\Lib\Http\Response(401, [], ['error' => 'Invalid credentials']);
        }
    }
}