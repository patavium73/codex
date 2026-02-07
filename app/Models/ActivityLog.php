<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * Registra le attività utente per auditing.
 */
final class ActivityLog
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function record(?int $userId, string $action, string $details = ''): void
    {
        $stmt = $this->db->prepare('INSERT INTO activity_logs (user_id, action, details, created_at) VALUES (:user_id, :action, :details, NOW())');
        $stmt->execute([
            'user_id' => $userId,
            'action' => $action,
            'details' => $details,
        ]);
    }
}
