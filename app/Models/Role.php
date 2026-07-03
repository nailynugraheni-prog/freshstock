<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Role
{
    public static function all(): array
    {
        $sql = "SELECT * FROM roles ORDER BY id_role ASC";
        return Database::connection()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findByName(string $name): ?array
    {
        $sql = "SELECT * FROM roles WHERE LOWER(role_name) = LOWER(:name) LIMIT 1";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(['name' => $name]);
        $role = $stmt->fetch(PDO::FETCH_ASSOC);

        return $role ?: null;
    }
}
