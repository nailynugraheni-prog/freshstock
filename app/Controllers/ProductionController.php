<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\View;
use App\Models\ProductionHistory;
use App\Services\TsukamotoService;

final class ProductionController
{
    public function index(?array $data = null): void
    {
        $user = Auth::user();
        $history = $this->fetchHistoryByRole($user);

        View::render('production/index', [
            'user' => $user,
            'history' => $history,
            'data' => $data,
        ]);
    }

    public function store(): void
    {
        $user = Auth::user();

        if (!$user) {
            redirect('index.php?page=login');
            return;
        }

        $req = filter_input(INPUT_POST, 'input_req', FILTER_VALIDATE_INT);
        $inv = filter_input(INPUT_POST, 'input_inv', FILTER_VALIDATE_INT);

        if ($req === false || $req === null || $inv === false || $inv === null) {
            $this->index([
                'error' => 'Input permintaan dan persediaan harus berupa angka bulat.',
            ]);
            return;
        }

        if ($req < 0 || $inv < 0) {
            $this->index([
                'error' => 'Nilai input tidak boleh negatif.',
            ]);
            return;
        }

        if ($req > 500 || $inv > 500) {
            $this->index([
                'error' => 'Nilai input maksimal 500.',
            ]);
            return;
        }

        $tsukamoto = new TsukamotoService();
        $result = $tsukamoto->calculate($req, $inv);

        ProductionHistory::create(
            (int) $user['id_user'],
            $req,
            $inv,
            $result['result_int']
        );

        $history = $this->fetchHistoryByRole($user);

        View::render('production/result', [
            'user' => $user,
            'result' => $result,
            'history' => $history,
        ]);
    }

    public function history(): void
    {
        $user = Auth::user();
        $history = $this->fetchHistoryByRole($user);

        View::render('production/history', [
            'user' => $user,
            'history' => $history,
        ]);
    }

    private function fetchHistoryByRole(?array $user): array
    {
        if (!$user) {
            return [];
        }

        if (($user['role_name'] ?? '') === 'Pemilik') {
            return ProductionHistory::allWithUsers();
        }

        return ProductionHistory::byUser((int) $user['id_user']);
    }
}