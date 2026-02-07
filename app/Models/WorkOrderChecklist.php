<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * Checklist per work order.
 */
final class WorkOrderChecklist
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function items(int $workOrderId): array
    {
        $stmt = $this->db->prepare('SELECT id, description, completed FROM work_order_checklist WHERE work_order_id = :id ORDER BY id');
        $stmt->execute(['id' => $workOrderId]);
        return $stmt->fetchAll();
    }

    public function addItem(int $workOrderId, string $description): void
    {
        $stmt = $this->db->prepare('INSERT INTO work_order_checklist (work_order_id, description, completed) VALUES (:id, :description, 0)');
        $stmt->execute([
            'id' => $workOrderId,
            'description' => $description,
        ]);
    }
}
