<?php /** @var array $history */ ?>
<section class="card">
    <p class="eyebrow">Riwayat Produksi</p>
    <h1>Data kalkulasi tersimpan</h1>
    <p class="subtitle">Halaman ini menampilkan riwayat sesuai akses role.</p>

    <?php if (empty($history)): ?>
        <p class="muted">Belum ada data.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Role</th>
                        <th>Permintaan</th>
                        <th>Persediaan</th>
                        <th>Output</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $row): ?>
                        <tr>
                            <td><?= e($row['id_history']) ?></td>
                            <td><?= e($row['calc_date']) ?></td>
                            <td><?= e($row['name']) ?></td>
                            <td><?= e($row['role_name']) ?></td>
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
