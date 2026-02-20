<?php
declare(strict_types=1);

namespace App\Api\Controllers;

use App\Api\Repositories\UserRepository;

class AuthController
{
    private function jsonBody(): ?array
    {
        $raw = file_get_contents('php://input') ?: '';
        $data = json_decode($raw, true);
        return is_array($data) ? $data : null;
    }

    public function register(): void
    {
        $data = $this->jsonBody();
        if (!$data) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $name = trim((string)($data['name'] ?? ''));
        $email = trim((string)($data['email'] ?? ''));
        $password = (string)($data['password'] ?? '');

        if ($name === '' || $email === '' || $password === '') {
            http_response_code(422);
            echo json_encode(['error' => 'name, email, password are required'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $repo = new UserRepository();
        if ($repo->findByEmail($email)) {
            http_response_code(409);
            echo json_encode(['error' => 'Email already exists'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $user = $repo->create($name, $email, $hash);

        // auto-login
        $_SESSION['user_id'] = (int)$user['id'];

        http_response_code(201);
        echo json_encode(['user' => $user], JSON_UNESCAPED_UNICODE);
    }

    public function login(): void
    {
        $data = $this->jsonBody();
        if (!$data) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $email = trim((string)($data['email'] ?? ''));
        $password = (string)($data['password'] ?? '');

        if ($email === '' || $password === '') {
            http_response_code(422);
            echo json_encode(['error' => 'email and password are required'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $repo = new UserRepository();
        $userRow = $repo->findByEmail($email);

        if (!$userRow || !password_verify($password, (string)$userRow['password'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid credentials'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $_SESSION['user_id'] = (int)$userRow['id'];

        $user = $repo->findById((int)$userRow['id']);
        echo json_encode(['user' => $user], JSON_UNESCAPED_UNICODE);
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (session_id() !== '') {
            session_destroy();
        }
        echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
    }
}