<?php
declare(strict_types=1);

namespace App\Api\Repositories;

use App\Api\Database;

class UserRepository
{
    public function findByEmail(string $email): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT id, name, email, created_at FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(string $name, string $email, string $passwordHash): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, created_at)
            VALUES (:name, :email, :password, NOW())
        ");
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $passwordHash,
        ]);

        $id = (int)$pdo->lastInsertId();
        return $this->findById($id) ?? ['id' => $id, 'name' => $name, 'email' => $email];
    }

    public function update(int $id, string $name, string $email, ?string $passwordHash): ?array
    {
        $pdo = Database::getConnection();

        if ($passwordHash !== null) {
            $stmt = $pdo->prepare("UPDATE users SET name=:name, email=:email, password=:password WHERE id=:id");
            $stmt->execute(['name'=>$name,'email'=>$email,'password'=>$passwordHash,'id'=>$id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name=:name, email=:email WHERE id=:id");
            $stmt->execute(['name'=>$name,'email'=>$email,'id'=>$id]);
        }

        return $this->findById($id);
    }
}