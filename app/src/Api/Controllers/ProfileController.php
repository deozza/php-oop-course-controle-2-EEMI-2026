<?php
declare(strict_types=1);

namespace App\Api\Controllers;

use App\Api\Repositories\UserRepository;

class ProfileController
{
    private function jsonBody(): ?array
    {
        $raw = file_get_contents('php://input') ?: '';
        $data = json_decode($raw, true);
        return is_array($data) ? $data : null;
    }

    public function update(): void
    {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $data = $this->jsonBody();
        if (!$data) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $name = trim((string)($data['name'] ?? ''));
        $email = trim((string)($data['email'] ?? ''));
        $password = (string)($data['password'] ?? '');

        if ($name === '' || $email === '') {
            http_response_code(422);
            echo json_encode(['error' => 'name and email are required'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $repo = new UserRepository();
        $passwordHash = $password !== '' ? password_hash($password, PASSWORD_BCRYPT) : null;

        $user = $repo->update($userId, $name, $email, $passwordHash);

        echo json_encode(['user' => $user], JSON_UNESCAPED_UNICODE);
    }
}