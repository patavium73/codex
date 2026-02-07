<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class WorkOrder
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT id, code, title, priority, status, scheduled_date FROM work_orders ORDER BY scheduled_date DESC');
        return $stmt->fetchAll();
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare('INSERT INTO work_orders (code, title, description, priority, status, scheduled_date, created_at) VALUES (:code, :title, :description, :priority, :status, :scheduled_date, NOW())');
        $stmt->execute([
            'code' => $data['code'],
            'title' => $data['title'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'status' => $data['status'],
            'scheduled_date' => $data['scheduled_date'],
        ]);
    }
}
