<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Asset
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT id, asset_tag, name, location, status FROM assets ORDER BY name');
        return $stmt->fetchAll();
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare('INSERT INTO assets (asset_tag, name, location, status, created_at) VALUES (:asset_tag, :name, :location, :status, NOW())');
        $stmt->execute([
            'asset_tag' => $data['asset_tag'],
            'name' => $data['name'],
            'location' => $data['location'],
            'status' => $data['status'],
        ]);
    }
}
