<?php /** @var string|null $error */ ?>
<div class="auth-layout">
    <!-- Kotak Deskripsi Sistem -->
    <div class="auth-card" style="margin-bottom: 20px; text-align: left; border-left: 4px solid #3b82f6;">
        <p style="margin: 0 0 10px 0; font-weight: 500; line-height: 1.5;">
            Sistem cerdas untuk menentukan jumlah produksi harian yang optimal untuk menjaga kesegaran stok berdasarkan data permintaan pasar dan sisa persediaan di gudang.
        </p>
        <p style="margin: 0; font-style: italic; color: #6b7280; font-size: 0.95em;">
            Hasil yang akan ditampilkan adalah jumlah produk yang harus diproduksi (dalam satuan unit/pcs).
        </p>
    </div>

    <!-- Kartu Login -->
    <div class="auth-card">
        <div class="auth-head">
            <div class="brand-badge large">FS</div>
            <h1>Login FreshStock</h1>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=login" class="form">
            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>

            <button type="submit" class="btn">Masuk</button>
        </form>
    </div>
</div>
