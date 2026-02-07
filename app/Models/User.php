<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * Modello per la gestione utenti e credenziali.
 */
final class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT u.id, u.name, u.email, u.password_hash, r.slug AS role FROM users u INNER JOIN roles r ON r.id = u.role_id WHERE u.email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function create(array $data): int
    {
        $roleId = $this->roleIdBySlug($data['role']);
        $stmt = $this->db->prepare('INSERT INTO users (name, email, password_hash, role_id, created_at) VALUES (:name, :email, :password_hash, :role_id, NOW())');
        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
            'role_id' => $roleId,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function roleIdBySlug(string $slug): int
    {
        $stmt = $this->db->prepare('SELECT id FROM roles WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        return $row ? (int) $row['id'] : 1;
    }

    public function permissionsForUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT p.slug FROM permissions p
            INNER JOIN role_permissions rp ON rp.permission_id = p.id
            INNER JOIN users u ON u.role_id = rp.role_id
            WHERE u.id = :userId');
        $stmt->execute(['userId' => $userId]);
        return array_column($stmt->fetchAll(), 'slug');
    }

    public function storePasswordReset(int $userId, string $token): void
    {
        $stmt = $this->db->prepare('INSERT INTO password_resets (user_id, token, created_at) VALUES (:user_id, :token, NOW())');
        $stmt->execute([
            'user_id' => $userId,
            'token' => $token,
        ]);
    }

    public function findResetByToken(string $token): ?array
    {
        $stmt = $this->db->prepare('SELECT pr.id, pr.user_id, pr.created_at, u.email FROM password_resets pr INNER JOIN users u ON u.id = pr.user_id WHERE pr.token = :token LIMIT 1');
        $stmt->execute(['token' => $token]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function updatePassword(int $userId, string $passwordHash): void
    {
        $stmt = $this->db->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
        $stmt->execute([
            'hash' => $passwordHash,
            'id' => $userId,
        ]);
    }

    public function deleteResetToken(int $resetId): void
    {
        $stmt = $this->db->prepare('DELETE FROM password_resets WHERE id = :id');
        $stmt->execute(['id' => $resetId]);
    }
}
