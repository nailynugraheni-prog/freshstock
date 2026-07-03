<?php /** @var array $user */ ?>

<!-- Kotak Deskripsi Sistem -->
<section class="card" style="margin-bottom: 20px; border-left: 4px solid #3b82f6; background-color: rgba(59, 130, 246, 0.05);">
    <p style="margin: 0 0 8px 0; font-weight: 500; line-height: 1.5; color: inherit;">
        Sistem cerdas untuk menentukan jumlah produksi harian yang optimal untuk menjaga kesegaran stok berdasarkan data permintaan pasar dan sisa persediaan di gudang.
    </p>
    <p style="margin: 0; font-style: italic; color: #6b7280; font-size: 0.95em;">
        Hasil yang akan ditampilkan adalah jumlah produk yang harus diproduksi (dalam satuan unit/pcs).
    </p>
</section>

<section class="hero">
    <div>
        <p class="eyebrow">Dashboard</p>
        <h1>Halo, <?= e($user['name']) ?></h1>
        <p class="subtitle">
            Role: <strong><?= e($user['role_name']) ?></strong> •
            Total riwayat produksi roti: <strong><?= e($historyCount) ?></strong>
        </p>
    </div>
    <div class="hero-box">
        <div class="hero-label">Email aktif</div>
        <div class="hero-value"><?= e($user['email']) ?></div>
    </div>
</section>

<section class="card">
    <h2>Riwayat terbaru</h2>

    <?php if (empty($latest)): ?>
        <p class="muted">Belum ada data produksi yang tersimpan.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pengguna</th>
                        <th>Permintaan</th>
                        <th>Persediaan</th>
                        <th>Output</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($latest as $row): ?>
                        <tr>
                            <td><?= e($row['calc_date']) ?></td>
                            <td><?= e($row['name']) ?> <span class="muted">(<?= e($row['role_name']) ?>)</span></td>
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
