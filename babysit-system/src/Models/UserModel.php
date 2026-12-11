<?php
namespace App\Models;

use PDO;

class UserModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function existsByEmailOrUsername(string $email, string $username): bool
    {
        $stmt = $this->pdo->prepare(
            'SELECT user_id FROM users WHERE email = :email OR username = :username LIMIT 1'
        );
        $stmt->execute([':email' => $email, ':username' => $username]);
        return (bool)$stmt->fetch();
    }

    public function create(string $username, string $email, string $hash, string $role): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :p, :r)'
        );
        $stmt->execute([':u' => $username, ':e' => $email, ':p' => $hash, ':r' => $role]);
        return (int)$this->pdo->lastInsertId();
    }

    public function getParentIdByUserId(int $userId): ?int
    {
        $stmt = $this->pdo->prepare('SELECT parent_id FROM parents WHERE user_id = :uid LIMIT 1');
        $stmt->execute([':uid' => $userId]);
        $row = $stmt->fetch();
        return $row ? (int)$row['parent_id'] : null;
    }

    public function getAllParents(): array
    {
        return $this->pdo->query(
            'SELECT parent_id, user_id, full_name, phone, address, created_at FROM parents ORDER BY parent_id ASC'
        )->fetchAll();
    }

    public function deleteParent(int $parentId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM parents WHERE parent_id = :id');
        $stmt->execute([':id' => $parentId]);
        return $stmt->rowCount() > 0;
    }

    public function deleteAllParents(): int
    {
        $stmt = $this->pdo->prepare('DELETE FROM parents');
        $stmt->execute();
        return $stmt->rowCount();
    }
}