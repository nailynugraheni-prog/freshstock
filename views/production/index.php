<?php
/** @var array|null $data */
/** @var array $user */
/** @var array $history */

$error = $data['error'] ?? null;
?>
<section class="card">
    <p class="eyebrow">Metode Tsukamoto</p>
    <h1>Hitung Produksi roti</h1>
    <p class="subtitle">
        Isi nilai permintaan dan persediaan. Sistem akan menghitung output produksi otomatis.
    </p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=production-store" class="form grid-form">
        <div>
            <label>Permintaan roti</label>
            <input
                type="number"
                name="input_req"
                id="input_req"
                min="0"
                max="500"
                step="1"
                placeholder="0 - 500"
                required
            >
        </div>

        <div>
            <label>Persediaan roti</label>
            <input
                type="number"
                name="input_inv"
                id="input_inv"
                min="0"
                max="500"
                step="1"
                placeholder="0 - 500"
                required
            >
        </div>

        <div class="full">
            <button type="submit" class="btn">Proses Perhitungan</button>
        </div>
    </form>
</section>

<section class="card">
    <h2>Riwayat untuk akun ini</h2>

    <?php if (empty($history)): ?>
        <p class="muted">Belum ada riwayat pada akun ini.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Permintaan</th>
                        <th>Persediaan</th>
                        <th>Output</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($history as $row): ?>
                    <tr>
                        <td><?= e($row['calc_date']) ?></td>
                        <td><?= e($row['input_req']) ?></td>
                        <td><?= e($row['input_inv']) ?></td>
                        <td><strong><?= e($row['output_res']) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<script>
    function capAt500(el) {
        el.addEventListener('input', function () {
            let value = parseInt(this.value, 10);

            if (!isNaN(value) && value > 500) {
                this.value = 500;
            }
        });
    }

    const inputReq = document.getElementById('input_req');
    const inputInv = document.getElementById('input_inv');

    if (inputReq) capAt500(inputReq);
    if (inputInv) capAt500(inputInv);
</script>