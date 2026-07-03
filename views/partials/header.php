<?php
use App\Core\Auth;

$user = Auth::user();
$currentPage = $_GET['page'] ?? 'dashboard';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FreshStock - Tsukamoto</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">
        <div class="brand-badge">FS</div>
        <div>
            <strong>FreshStock</strong>
            <div class="muted">Sistem Produksi Tsukamoto</div>
        </div>
    </div>

    <?php if ($user): ?>
    <nav class="nav">
        <a class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>" href="index.php?page=dashboard">Dashboard</a>
        <a class="<?= $currentPage === 'production' ? 'active' : '' ?>" href="index.php?page=production">Hitung Produksi</a>
        <a class="<?= $currentPage === 'history' ? 'active' : '' ?>" href="index.php?page=history">Riwayat</a>
        <a href="logout.php">Logout</a>
    </nav>
    <?php endif; ?>
</header>

<main class="container">
