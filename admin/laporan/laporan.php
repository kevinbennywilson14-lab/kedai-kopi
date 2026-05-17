<?php 
// PATH YANG BENAR untuk folder admin/laporan/
include __DIR__ . '/../includes/header.php'; 
?>
<div class="content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1>📊 Modul Laporan</h1>
        <small style="color: #666;"><?= date('d F Y') ?></small>
    </div>

    <div class="stats-grid">
        <!-- Laporan Transaksi -->
        <a href="transaksi.php" style="text-decoration: none; color: inherit;">
            <div class="stat-card stat-blue">
                <div class="stat-icon">🛒</div>
                <div class="stat-content">
                    <div class="stat-label">Laporan Transaksi</div>
                    <div class="stat-desc" style="margin-top: 8px;">Riwayat penjualan & transaksi terbaru</div>
                </div>
            </div>
        </a>

        <!-- Laporan Pendapatan -->
        <a href="pendapatan.php" style="text-decoration: none; color: inherit;">
            <div class="stat-card stat-green">
                <div class="stat-icon">📈</div>
                <div class="stat-content">
                    <div class="stat-label">Laporan Pendapatan</div>
                    <div class="stat-desc" style="margin-top: 8px;">Pendapatan harian, mingguan, bulanan</div>
                </div>
            </div>
        </a>

        <!-- Laporan Pengeluaran -->
        <a href="pengeluaran.php" style="text-decoration: none; color: inherit;">
            <div class="stat-card stat-red">
                <div class="stat-icon">💰</div>
                <div class="stat-content">
                    <div class="stat-label">Laporan Pengeluaran</div>
                    <div class="stat-desc" style="margin-top: 8px;">Pengeluaran operasional kedai</div>
                </div>
            </div>
        </a>

        <!-- Laporan Stok -->
        <a href="stok.php" style="text-decoration: none; color: inherit;">
            <div class="stat-card stat-orange">
                <div class="stat-icon">📦</div>
                <div class="stat-content">
                    <div class="stat-label">Laporan Stok Barang</div>
                    <div class="stat-desc" style="margin-top: 8px;">Stok kopi & bahan baku</div>
                </div>
            </div>
        </a>

        <!-- Laporan Pelanggan -->
        <a href="pelanggan.php" style="text-decoration: none; color: inherit;">
            <div class="stat-card stat-cyan">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <div class="stat-label">Laporan Pelanggan</div>
                    <div class="stat-desc" style="margin-top: 8px;">Data pelanggan & kunjungan</div>
                </div>
            </div>
        </a>

        <!-- Laporan Karyawan -->
        <a href="karyawan.php" style="text-decoration: none; color: inherit;">
            <div class="stat-card stat-purple">
                <div class="stat-icon">👔</div>
                <div class="stat-content">
                    <div class="stat-label">Laporan Karyawan</div>
                    <div class="stat-desc" style="margin-top: 8px;">Data karyawan & performa</div>
                </div>
            </div>
        </a>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>