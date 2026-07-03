<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\ProductionHistory;

final class DashboardController
{
    public function index(): void
    {
        $user = Auth::user();

        if (!$user) {
            redirect('index.php?page=login');
        }

        $latest = ProductionHistory::latest(5);
        $historyCount = ProductionHistory::countAll();

        View::render('dashboard', [
            'user' => $user,
            'latest' => $latest,
            'historyCount' => $historyCount,
        ]);
    }
}
