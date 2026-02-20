<?php
declare(strict_types=1);

namespace App\Api\Controllers;

use App\Api\Repositories\CommentRepository;

class CommentController
{
    public function store(int $postId): void
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw ?: '', true);

        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid JSON'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $content = trim((string)($data['content'] ?? ''));
        $userId = (int)($data['user_id'] ?? 0);

        if ($content === '' || $userId <= 0) {
            http_response_code(422);
            echo json_encode(['error' => 'content and user_id are required'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $repo = new CommentRepository();
        $created = $repo->create($postId, $userId, $content);

        http_response_code(201);
        echo json_encode($created, JSON_UNESCAPED_UNICODE);
    }
}