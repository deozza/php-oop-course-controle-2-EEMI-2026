<?php
declare(strict_types=1);

namespace App\Api\Repositories;

use App\Api\Database;

class PostRepository
{
    public function findAll(): array
    {
        $pdo = Database::getConnection();

        $sql = "
            SELECT p.id, p.title, p.content, p.user_id, p.created_at, u.name AS author
            FROM posts p
            JOIN users u ON u.id = p.user_id
            ORDER BY p.created_at DESC
        ";

        return $pdo->query($sql)->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $pdo = Database::getConnection();

        $sql = "
            SELECT p.id, p.title, p.content, p.user_id, p.created_at, u.name AS author
            FROM posts p
            JOIN users u ON u.id = p.user_id
            WHERE p.id = :id
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        $post = $stmt->fetch();

        return $post ?: null;
    }
    public function create(string $title, string $content, int $userId): array
{
    $pdo = Database::getConnection();

    $stmt = $pdo->prepare("
        INSERT INTO posts (title, content, user_id, created_at)
        VALUES (:title, :content, :userId, NOW())
    ");
    $stmt->execute([
        'title' => $title,
        'content' => $content,
        'userId' => $userId,
    ]);

    $id = (int)$pdo->lastInsertId();

    $stmt2 = $pdo->prepare("
        SELECT p.id, p.title, p.content, p.user_id, p.created_at, u.name AS author
        FROM posts p
        JOIN users u ON u.id = p.user_id
        WHERE p.id = :id
    ");
    $stmt2->execute(['id' => $id]);

    return $stmt2->fetch();
}

    public function findByUserId(int $userId): array
{
    $pdo = Database::getConnection();

    $stmt = $pdo->prepare("
        SELECT p.id, p.title, p.content, p.user_id, p.created_at, u.name AS author
        FROM posts p
        JOIN users u ON u.id = p.user_id
        WHERE p.user_id = :userId
        ORDER BY p.created_at DESC
    ");
    $stmt->execute(['userId' => $userId]);

    return $stmt->fetchAll();
}
}