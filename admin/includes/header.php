<?php
$base_admin = '/kedai-kopi/admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kedai Kopi - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/kedai-kopi/assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>☕ Kedai Kopi</h2>
    
    <a href="<?= $base_admin ?>/dashboard.php"><i class="fas fa-home"></i> <span>Dashboard</span></a>
    <a href="<?= $base_admin ?>/menu.php"><i class="fas fa-coffee"></i> <span>Menu Kopi</span></a>
    <a href="<?= $base_admin ?>/pelanggan.php"><i class="fas fa-users"></i> <span>Pelanggan</span></a>
    <a href="<?= $base_admin ?>/karyawan.php"><i class="fas fa-user-tie"></i> <span>Karyawan</span></a>
    <a href="<?= $base_admin ?>/transaksi.php"><i class="fas fa-cash-register"></i> <span>Transaksi</span></a>
    <a href="<?= $base_admin ?>/laporan/laporan.php"><i class="fas fa-chart-bar"></i> <span>Laporan</span></a>
    
    <a href="/kedai-kopi/logout.php" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
    </a>
</div>