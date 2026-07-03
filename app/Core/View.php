<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(404);
            die("View {$view} tidak ditemukan.");
        }

        require __DIR__ . '/../../views/partials/header.php';
        require $viewFile;
        require __DIR__ . '/../../views/partials/footer.php';
    }
}
