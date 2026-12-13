<?php
namespace App\Repositories;

use App\Database\Database;
use PDO;

class TicketRepository
{
    private PDO $pdo;
    public function __construct() { $this->pdo = Database::getConnection(); }

    public function findAll(): array
    {
        return $this->pdo->query('SELECT * FROM tickets ORDER BY created_at DESC')->fetchAll();
    }
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM tickets WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }
    public function findByUserId(int $userId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM tickets WHERE user_id = :user_id ORDER BY created_at DESC');
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }
    public function create(array $ticket): int
    {
        $sql = 'INSERT INTO tickets (title, description, priority, status, user_id) VALUES (:title, :description, :priority, :status, :user_id)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($ticket);
        return (int) $this->pdo->lastInsertId();
    }
    public function update(array $ticket): bool
    {
        $sql = 'UPDATE tickets SET title=:title, description=:description, priority=:priority, status=:status WHERE id=:id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($ticket);
        return $stmt->rowCount() > 0;
    }
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM tickets WHERE id=:id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
