<?php
declare(strict_types=1);

namespace App\Api\Repositories;

use App\Api\Database;

class CommentRepository
{
    public function findByPostId(int $postId): array
    {
        $pdo = Database::getConnection();

        $sql = "
            SELECT c.id, c.content, c.user_id, c.post_id, c.created_at, u.name AS author
            FROM comments c
            JOIN users u ON u.id = c.user_id
            WHERE c.post_id = :postId
            ORDER BY c.created_at ASC
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['postId' => $postId]);

        return $stmt->fetchAll();
    }
    public function create(int $postId, int $userId, string $content): array
{
    $pdo = Database::getConnection();

    $sql = "
        INSERT INTO comments (content, user_id, post_id, created_at)
        VALUES (:content, :userId, :postId, NOW())
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'content' => $content,
        'userId' => $userId,
        'postId' => $postId,
    ]);

    $id = (int)$pdo->lastInsertId();

    // retourne le commentaire créé (avec author)
    $sqlSelect = "
        SELECT c.id, c.content, c.user_id, c.post_id, c.created_at, u.name AS author
        FROM comments c
        JOIN users u ON u.id = c.user_id
        WHERE c.id = :id
    ";

    $stmt2 = $pdo->prepare($sqlSelect);
    $stmt2->execute(['id' => $id]);

    return $stmt2->fetch();
}
}