<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * Gestione magazzino ricambi.
 */
final class SparePart
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT id, code, name, stock_quantity, minimum_stock FROM spare_parts ORDER BY name');
        return $stmt->fetchAll();
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare('INSERT INTO spare_parts (code, name, stock_quantity, minimum_stock, location, created_at) VALUES (:code, :name, :stock_quantity, :minimum_stock, :location, NOW())');
        $stmt->execute([
            'code' => $data['code'],
            'name' => $data['name'],
            'stock_quantity' => $data['stock_quantity'],
            'minimum_stock' => $data['minimum_stock'],
            'location' => $data['location'],
        ]);
    }
}
