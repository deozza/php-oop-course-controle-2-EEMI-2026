<?php

namespace App\Src\Repository;

use PDO;

class UserRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findById(int $id): array {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function findByEmail(string $email): array {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    }

    public function existsByEmailOrName(string $email, string $name): bool {
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = :email OR name = :name");
        $stmt->execute(['email' => $email, 'name' => $name]);
        return (bool)$stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(string $name, string $email, string $hashedPassword): void {
        $stmt = $this->pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
        $stmt->execute(['name' => $name, 'email' => $email, 'password' => $hashedPassword]);
    }

    public function update(int $id, string $name, string $email, ?string $password): void {
        $sql = "UPDATE users SET name = :name, email = :email";
        $params = ['name' => $name, 'email' => $email, 'id' => $id];

        if ($password) {
            $sql .= ", password = :password";
            $params['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $sql .= " WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
    }
}