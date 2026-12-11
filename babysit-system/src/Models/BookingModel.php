<?php
namespace App\Models;

use PDO;

class BookingModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function countForSitter(int $sitterId): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM bookings WHERE sitter_id = :sid');
        $stmt->execute([':sid' => $sitterId]);
        return (int)$stmt->fetchColumn();
    }

    public function create(int $sitterId, int $parentId, string $start, string $end, float $total): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO bookings (sitter_id, parent_id, start_time, end_time, total, status)
             VALUES (:sid, :pid, :start, :end, :total, \'Pending\')'
        );
        $stmt->execute([
            ':sid'   => $sitterId,
            ':pid'   => $parentId,
            ':start' => $start,
            ':end'   => $end,
            ':total' => $total,
        ]);
    }

    public function getForParentUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT b.*, bs.full_name AS sitter_name
             FROM bookings b
             INNER JOIN babysitters bs ON b.sitter_id = bs.sitter_id
             INNER JOIN parents p ON b.parent_id = p.parent_id
             WHERE p.user_id = :uid
             ORDER BY b.created_at DESC'
        );
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function getAll(): array
    {
        return $this->pdo->query(
            'SELECT b.*, bs.full_name AS sitter_name, p.full_name AS parent_name
             FROM bookings b
             INNER JOIN babysitters bs ON b.sitter_id = bs.sitter_id
             INNER JOIN parents p ON b.parent_id = p.parent_id
             ORDER BY b.created_at DESC'
        )->fetchAll();
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->pdo->prepare('UPDATE bookings SET status = :status WHERE booking_id = :id');
        $stmt->execute([':status' => $status, ':id' => $id]);
    }

    public function remove(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM bookings WHERE booking_id = :id');
        $stmt->execute([':id' => $id]);
    }
}