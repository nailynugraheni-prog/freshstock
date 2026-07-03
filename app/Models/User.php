<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class User
{
    public static function findByEmailWithRole(string $email): ?array
    {
        $sql = "
            SELECT u.*, r.role_name
            FROM users u
            INNER JOIN roles r ON u.id_role = r.id_role
            WHERE u.email = :email
            LIMIT 1
        ";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public static function findByIdWithRole(int $idUser): ?array
    {
        $sql = "
            SELECT u.*, r.role_name
            FROM users u
            INNER JOIN roles r ON u.id_role = r.id_role
            WHERE u.id_user = :id_user
            LIMIT 1
        ";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(['id_user' => $idUser]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public static function all(): array
    {
        $sql = "
            SELECT u.id_user, u.name, u.email, r.role_name
            FROM users u
            INNER JOIN roles r ON u.id_role = r.id_role
            ORDER BY u.id_user DESC
        ";

        return Database::connection()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
