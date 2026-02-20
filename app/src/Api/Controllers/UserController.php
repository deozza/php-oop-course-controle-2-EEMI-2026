<?php
declare(strict_types=1);

namespace App\Api\Controllers;

use App\Api\Repositories\PostRepository;
use App\Api\Repositories\UserRepository;

class UserController
{
    public function posts(int $id): void
    {
        $userRepo = new UserRepository();
        $user = $userRepo->findById($id);

        if ($user === null) {
            http_response_code(404);
            echo json_encode(['error' => 'User not found'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $postRepo = new PostRepository();
        $posts = $postRepo->findByUserId($id);

        echo json_encode(['user' => $user, 'posts' => $posts], JSON_UNESCAPED_UNICODE);
    }
}