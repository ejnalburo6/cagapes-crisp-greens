<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\UserRepository;
use PDO;
use RuntimeException;

final class AuthService
{
    private UserRepository $users;
    private AuditService $audit;

    public function __construct(private PDO $db)
    {
        $this->users = new UserRepository($db);
        $this->audit = new AuditService($db);
    }

    public function login(string $email, string $password): bool
    {
        $user = $this->users->findByEmail($email);
        // Use the same outward response for unknown, disabled, locked, and incorrect accounts.
        if (!$user || !(bool)$user['is_active']) {
            password_verify($password, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30k4e9gV9d9W7e');
            $this->audit->record(null, 'auth.login_failed', 'user', null, ['reason' => 'credentials_or_account']);
            return false;
        }
        if ($user['locked_until'] !== null && strtotime($user['locked_until'] . ' UTC') > time()) {
            $this->audit->record((int)$user['id'], 'auth.login_blocked', 'user', (string)$user['id']);
            return false;
        }
        if (!password_verify($password, $user['password_hash'])) {
            $this->users->recordFailedAttempt((int)$user['id']);
            $this->audit->record((int)$user['id'], 'auth.login_failed', 'user', (string)$user['id']);
            return false;
        }
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            $stmt = $this->db->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
            $stmt->execute(['hash' => password_hash($password, PASSWORD_DEFAULT), 'id' => $user['id']]);
        }
        $this->users->resetFailedAttempts((int)$user['id']);
        $access = $this->users->rolesAndPermissions((int)$user['id']);
        session_regenerate_id(true);
        $_SESSION['auth'] = [
            'user_id' => (int)$user['id'],
            'full_name' => $user['full_name'],
            'email' => $user['email'],
            'roles' => $access['roles'],
            'permissions' => $access['permissions'],
            'authenticated_at' => time(),
        ];
        $this->audit->record((int)$user['id'], 'auth.login_succeeded', 'user', (string)$user['id']);
        return true;
    }

    public function logout(): void
    {
        $userId = isset($_SESSION['auth']['user_id']) ? (int)$_SESSION['auth']['user_id'] : null;
        if ($userId) $this->audit->record($userId, 'auth.logout', 'user', (string)$userId);
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool)$params['secure'], (bool)$params['httponly']);
        }
        session_destroy();
    }

    public static function user(): ?array
    {
        return isset($_SESSION['auth']) && is_array($_SESSION['auth']) ? $_SESSION['auth'] : null;
    }

    public static function can(string $permission): bool
    {
        return in_array($permission, self::user()['permissions'] ?? [], true);
    }

    public function changePassword(int $userId, string $currentPassword, string $newPassword): void
    {
        $stmt = $this->db->prepare('SELECT password_hash FROM users WHERE id = :id AND is_active = 1');
        $stmt->execute(['id' => $userId]);
        $row = $stmt->fetch();
        if (!$row || !password_verify($currentPassword, $row['password_hash'])) {
            throw new RuntimeException('Current password is incorrect.');
        }
        if (strlen($newPassword) < 12 || !preg_match('/[A-Z]/', $newPassword) || !preg_match('/[a-z]/', $newPassword) || !preg_match('/[0-9]/', $newPassword)) {
            throw new RuntimeException('Use at least 12 characters with uppercase, lowercase, and a number.');
        }
        $update = $this->db->prepare('UPDATE users SET password_hash = :hash, password_changed_at = UTC_TIMESTAMP() WHERE id = :id');
        $update->execute(['hash' => password_hash($newPassword, PASSWORD_DEFAULT), 'id' => $userId]);
        $this->audit->record($userId, 'auth.password_changed', 'user', (string)$userId);
    }
}
