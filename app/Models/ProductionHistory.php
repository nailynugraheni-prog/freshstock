<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class ProductionHistory
{
    public static function create(int $idUser, int $req, int $inv, int $out): int
    {
        $sql = "
            INSERT INTO production_histories (id_user, input_req, input_inv, output_res)
            VALUES (:id_user, :input_req, :input_inv, :output_res)
        ";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([
            'id_user' => $idUser,
            'input_req' => $req,
            'input_inv' => $inv,
            'output_res' => $out,
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public static function allWithUsers(): array
    {
        $sql = "
            SELECT ph.*, u.name, u.email, r.role_name
            FROM production_histories ph
            INNER JOIN users u ON ph.id_user = u.id_user
            INNER JOIN roles r ON u.id_role = r.id_role
            ORDER BY ph.calc_date DESC, ph.id_history DESC
        ";

        return Database::connection()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function byUser(int $idUser): array
    {
        $sql = "
            SELECT ph.*, u.name, u.email, r.role_name
            FROM production_histories ph
            INNER JOIN users u ON ph.id_user = u.id_user
            INNER JOIN roles r ON u.id_role = r.id_role
            WHERE ph.id_user = :id_user
            ORDER BY ph.calc_date DESC, ph.id_history DESC
        ";

        $stmt = Database::connection()->prepare($sql);
        $stmt->execute(['id_user' => $idUser]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function latest(int $limit = 5): array
    {
        $limit = max(1, $limit);

        $sql = "
            SELECT ph.*, u.name, u.email, r.role_name
            FROM production_histories ph
            INNER JOIN users u ON ph.id_user = u.id_user
            INNER JOIN roles r ON u.id_role = r.id_role
            ORDER BY ph.calc_date DESC, ph.id_history DESC
            LIMIT {$limit}
        ";

        return Database::connection()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function countAll(): int
    {
        return (int) Database::connection()->query("SELECT COUNT(*) FROM production_histories")->fetchColumn();
    }
}
