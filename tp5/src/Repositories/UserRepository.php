<?php
namespace App\Repositories;

use App\Database\Database;
use PDO;

class UserRepository
{
    private PDO $pdo;
    public function __construct() { $this->pdo = Database::getConnection(); }
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ?: null;
    }
    public function create(array $user): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO users (firstname, lastname, email, password, role) VALUES (:firstname, :lastname, :email, :password, :role)');
        $stmt->execute($user);
        return (int) $this->pdo->lastInsertId();
    }
}
