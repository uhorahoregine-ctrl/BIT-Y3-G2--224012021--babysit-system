<?php
namespace App\Models;

use PDO;

class SitterModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(string $orderCol = 'sitter_id'): array
    {
        $allowed = ['sitter_id', 'full_name', 'hourly_rate', 'experience_years'];
        $col = in_array($orderCol, $allowed, true) ? $orderCol : 'sitter_id';
        return $this->pdo->query("SELECT * FROM babysitters ORDER BY {$col} DESC")->fetchAll();
    }

    public function searchAvailable(string $q = ''): array
    {
        $term = trim($q);
        if ($term === '') {
            return $this->pdo->query(
                'SELECT sitter_id, full_name, phone, hourly_rate, experience_years
                 FROM babysitters WHERE is_available = 1 ORDER BY full_name ASC'
            )->fetchAll();
        }

        $stmt = $this->pdo->prepare(
            'SELECT sitter_id, full_name, phone, hourly_rate, experience_years
             FROM babysitters WHERE is_available = 1 AND full_name LIKE :prefix ORDER BY full_name ASC'
        );
        $stmt->execute([':prefix' => $term . '%']);
        $first = $stmt->fetchAll();

        $stmt2 = $this->pdo->prepare(
            'SELECT sitter_id, full_name, phone, hourly_rate, experience_years
             FROM babysitters
             WHERE is_available = 1 AND full_name LIKE :any AND full_name NOT LIKE :prefix
             ORDER BY full_name ASC'
        );
        $stmt2->execute([':any' => '%' . $term . '%', ':prefix' => $term . '%']);
        return array_merge($first, $stmt2->fetchAll());
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM babysitters WHERE sitter_id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findAvailableById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM babysitters WHERE sitter_id = :id AND is_available = 1 LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function add(int $userId, string $name, string $phone, float $rate, int $exp, int $avail): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO babysitters (user_id, full_name, phone, hourly_rate, experience_years, is_available)
             VALUES (:uid, :name, :phone, :rate, :exp, :avail)'
        );
        $stmt->execute([
            ':uid'   => $userId,
            ':name'  => $name,
            ':phone' => $phone,
            ':rate'  => $rate,
            ':exp'   => $exp,
            ':avail' => $avail,
        ]);
    }

    public function edit(int $id, string $name, string $phone, float $rate, int $exp, int $avail): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE babysitters
             SET full_name = :name, phone = :phone, hourly_rate = :rate,
                 experience_years = :exp, is_available = :avail
             WHERE sitter_id = :id'
        );
        $stmt->execute([
            ':name'  => $name,
            ':phone' => $phone,
            ':rate'  => $rate,
            ':exp'   => $exp,
            ':avail' => $avail,
            ':id'    => $id,
        ]);
    }

    public function remove(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM babysitters WHERE sitter_id = :id');
        $stmt->execute([':id' => $id]);
    }
}