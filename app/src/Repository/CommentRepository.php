<?php

namespace App\Src\Repository;

use PDO;

class CommentRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findByPostId(int $postId): array {
        $sql = "SELECT comments.*, users.name as user_name, users.id as user_id
                FROM comments
                INNER JOIN users ON comments.user_id = users.id
                WHERE post_id = :post_id
                ORDER BY comments.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['post_id' => $postId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(int $postId, int $userId, string $content): void {
        $sql = "INSERT INTO comments (content, post_id, user_id)
                VALUES (:content, :post_id, :user_id)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['content' => $content, 'post_id' => $postId, 'user_id' => $userId]);
    }
}