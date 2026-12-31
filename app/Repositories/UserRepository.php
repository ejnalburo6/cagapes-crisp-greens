<?php
declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class UserRepository
{
    public function __construct(private PDO $db) {}

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => strtolower(trim($email))]);
        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, full_name, email, is_active, last_login_at, created_at FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function rolesAndPermissions(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.name AS role_name, p.permission_key
             FROM user_roles ur
             JOIN roles r ON r.id = ur.role_id
             LEFT JOIN role_permissions rp ON rp.role_id = r.id
             LEFT JOIN permissions p ON p.id = rp.permission_id
             WHERE ur.user_id = :user_id ORDER BY r.name, p.permission_key'
        );
        $stmt->execute(['user_id' => $userId]);
        $roles = []; $permissions = [];
        foreach ($stmt->fetchAll() as $row) {
            $roles[$row['role_name']] = true;
            if ($row['permission_key'] !== null) $permissions[$row['permission_key']] = true;
        }
        return ['roles' => array_keys($roles), 'permissions' => array_keys($permissions)];
    }

    public function recordFailedAttempt(int $id, int $limit = 5, int $lockMinutes = 15): void
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET failed_login_attempts = failed_login_attempts + 1,
             locked_until = CASE WHEN failed_login_attempts + 1 >= :limit
               THEN DATE_ADD(UTC_TIMESTAMP(), INTERVAL :lock_minutes MINUTE) ELSE locked_until END
             WHERE id = :id'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':lock_minutes', $lockMinutes, PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function resetFailedAttempts(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE users SET failed_login_attempts = 0, locked_until = NULL, last_login_at = UTC_TIMESTAMP() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function create(string $name, string $email, string $passwordHash): int
    {
        $stmt = $this->db->prepare('INSERT INTO users (full_name, email, password_hash, password_changed_at) VALUES (:name, :email, :hash, UTC_TIMESTAMP())');
        $stmt->execute(['name' => trim($name), 'email' => strtolower(trim($email)), 'hash' => $passwordHash]);
        return (int)$this->db->lastInsertId();
    }

    public function assignRole(int $userId, string $roleName): void
    {
        $stmt = $this->db->prepare('INSERT INTO user_roles (user_id, role_id) SELECT :user_id, id FROM roles WHERE name = :role_name');
        $stmt->execute(['user_id' => $userId, 'role_name' => $roleName]);
        if ($stmt->rowCount() !== 1) throw new \RuntimeException('Requested role does not exist.');
    }
}
