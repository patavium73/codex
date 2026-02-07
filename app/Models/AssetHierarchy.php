<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * Gestione gerarchia asset (parent-child).
 */
final class AssetHierarchy
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function children(int $assetId): array
    {
        $stmt = $this->db->prepare('SELECT a.id, a.asset_tag, a.name FROM assets a INNER JOIN asset_hierarchy ah ON ah.child_asset_id = a.id WHERE ah.parent_asset_id = :id');
        $stmt->execute(['id' => $assetId]);
        return $stmt->fetchAll();
    }

    public function addChild(int $parentId, int $childId): void
    {
        $stmt = $this->db->prepare('INSERT INTO asset_hierarchy (parent_asset_id, child_asset_id) VALUES (:parent_id, :child_id)');
        $stmt->execute([
            'parent_id' => $parentId,
            'child_id' => $childId,
        ]);
    }
}
