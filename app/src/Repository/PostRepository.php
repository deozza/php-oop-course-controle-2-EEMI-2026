<?php

namespace App\Src\Repository;

use PDO;

class PostRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function countAll(): int {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM posts");
        return $stmt->fetchColumn();
    }

    public function countByUserId(int $userId): int {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM posts WHERE user_id = :id");
        $stmt->execute(['id' => $userId]);
        return $stmt->fetchColumn();
    }

    public function findByUserIdPaginated(int $userId, int $page, int $limit): array {
        $offset = ($page - 1) * $limit;

        $sql = "SELECT posts.id, posts.title, posts.created_at
                FROM posts
                WHERE posts.user_id = :id
                ORDER BY posts.created_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByUserId(int $userId): array {
        $sql = "SELECT posts.id, posts.title, posts.created_at
                FROM posts
                WHERE posts.user_id = :id
                ORDER BY posts.created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findPaginated(int $page, int $limit): array {
        $offset = ($page - 1) * $limit;

        $sql = "SELECT posts.id, posts.title, posts.created_at, users.name, users.id as user_id
                FROM posts
                INNER JOIN users ON posts.user_id = users.id
                ORDER BY posts.created_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findWithAuthor(int $postId): array {
        $sql = "SELECT posts.*, users.name AS author_name, users.id AS author_id
                FROM posts
                INNER JOIN users ON posts.user_id = users.id
                WHERE posts.id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $postId]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function create(int $userId, string $title, string $content): int {
        $sql = "INSERT INTO posts (title, content, user_id)
                VALUES (:title, :content, :user_id)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['title' => $title, 'content' => $content, 'user_id' => $userId]);

        return $this->pdo->lastInsertId();
    }
}