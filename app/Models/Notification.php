<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * Gestione notifiche interne/email.
 */
final class Notification
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare('INSERT INTO notifications (user_id, type, title, message, is_read, created_at) VALUES (:user_id, :type, :title, :message, 0, NOW())');
        $stmt->execute([
            'user_id' => $data['user_id'],
            'type' => $data['type'],
            'title' => $data['title'],
            'message' => $data['message'],
        ]);
    }
}
