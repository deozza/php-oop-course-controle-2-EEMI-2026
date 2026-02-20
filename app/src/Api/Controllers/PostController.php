<?php
declare(strict_types=1);

namespace App\Api\Controllers;

use App\Api\Repositories\PostRepository;

class PostController
{
    public function index(): void
    {
        $repo = new PostRepository();
        $posts = $repo->findAll();

        echo json_encode($posts, JSON_UNESCAPED_UNICODE);
    }
    public function show(int $id): void
{
    $postRepo = new \App\Api\Repositories\PostRepository();
    $commentRepo = new \App\Api\Repositories\CommentRepository();

    $post = $postRepo->findById($id);

    if ($post === null) {
        http_response_code(404);
        echo json_encode(['error' => 'Post not found'], JSON_UNESCAPED_UNICODE);
        return;
    }

    $comments = $commentRepo->findByPostId($id);

    echo json_encode([
        'post' => $post,
        'comments' => $comments
    ], JSON_UNESCAPED_UNICODE);
}
    public function store(): void
{
    $userId = (int)($_SESSION['user_id'] ?? 0);
    if ($userId <= 0) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized'], JSON_UNESCAPED_UNICODE);
        return;
    }

    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '', true);

    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON'], JSON_UNESCAPED_UNICODE);
        return;
    }

    $title = trim((string)($data['title'] ?? ''));
    $content = trim((string)($data['content'] ?? ''));

    if ($title === '' || $content === '') {
        http_response_code(422);
        echo json_encode(['error' => 'title and content are required'], JSON_UNESCAPED_UNICODE);
        return;
    }

    $repo = new \App\Api\Repositories\PostRepository();
    $post = $repo->create($title, $content, $userId);

    http_response_code(201);
    echo json_encode($post, JSON_UNESCAPED_UNICODE);
}
}