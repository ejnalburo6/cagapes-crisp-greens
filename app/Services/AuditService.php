<?php
declare(strict_types=1);

namespace App\Services;

use PDO;
use Throwable;

final class AuditService
{
    public function __construct(private PDO $db) {}

    public function record(?int $userId, string $action, ?string $entityType = null, ?string $entityId = null, array $details = []): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO audit_logs (user_id, action, entity_type, entity_id, ip_address, user_agent, details)
             VALUES (:user_id, :action, :entity_type, :entity_id, :ip, :agent, :details)'
        );
        $stmt->execute([
            'user_id' => $userId, 'action' => $action, 'entity_type' => $entityType,
            'entity_id' => $entityId, 'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            'agent' => isset($_SERVER['HTTP_USER_AGENT']) ? substr($_SERVER['HTTP_USER_AGENT'], 0, 500) : null,
            'details' => $details ? json_encode($details, JSON_THROW_ON_ERROR) : null,
        ]);
    }
}
