<?php /** @var array $result */ ?>
<?php /** @var array $history */ ?>

<section class="card">
    <p class="eyebrow">Hasil Perhitungan</p>
    <h1>Output produksi tersimpan</h1>
    <p class="subtitle">
        Nilai akhir produksi roti yang disarankan adalah <strong><?= e($result['result_int'] ?? '-') ?></strong>.
    </p>

    <div class="result-box">
        <div>
            <span>Permintaan roti</span>
            <strong><?= e($result['inputs']['permintaan'] ?? '-') ?></strong>
        </div>
        <div>
            <span>Persediaan roti</span>
            <strong><?= e($result['inputs']['persediaan'] ?? '-') ?></strong>
        </div>
        <div>
            <span>Hasil Akhir</span>
            <strong><?= e($result['result_float'] ?? '-') ?></strong>
        </div>
    </div>

    <div class="btn-row">
        <a class="btn" href="index.php?page=history">Lihat Riwayat</a>
        <a class="btn btn-outline" href="index.php?page=production">Hitung Lagi</a>
    </div>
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