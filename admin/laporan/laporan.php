<?php 
// PATH YANG BENAR untuk folder admin/laporan/
include __DIR__ . '/../../includes/header.php'; 
?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">📊 Modul Laporan</h2>
            <small class="text-muted">17 Mei 2026</small>
        </div>
    </div>

    <div class="row g-4">

        <!-- Laporan Transaksi -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm border-0 hover-card">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <span class="display-4">🛒</span>
                    </div>
                    <h5 class="card-title">Laporan Transaksi</h5>
                    <p class="text-muted small">Riwayat penjualan & transaksi terbaru</p>
                    <a href="transaksi.php" class="btn btn-primary w-100 mt-2">
                        <i class="bi bi-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan Pendapatan -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm border-0 hover-card">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <span class="display-4">📈</span>
                    </div>
                    <h5 class="card-title">Laporan Pendapatan</h5>
                    <p class="text-muted small">Total pendapatan harian, mingguan, bulanan</p>
                    <a href="pendapatan.php" class="btn btn-success w-100 mt-2">
                        <i class="bi bi-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan Pengeluaran -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm border-0 hover-card">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <span class="display-4">💰</span>
                    </div>
                    <h5 class="card-title">Laporan Pengeluaran</h5>
                    <p class="text-muted small">Pengeluaran operasional kedai</p>
                    <a href="pengeluaran.php" class="btn btn-danger w-100 mt-2">
                        <i class="bi bi-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan Stok -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm border-0 hover-card">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <span class="display-4">📦</span>
                    </div>
                    <h5 class="card-title">Laporan Stok Barang</h5>
                    <p class="text-muted small">Stok kopi & bahan baku</p>
                    <a href="stok.php" class="btn btn-warning w-100 mt-2 text-dark">
                        <i class="bi bi-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan Pelanggan -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm border-0 hover-card">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <span class="display-4">👥</span>
                    </div>
                    <h5 class="card-title">Laporan Pelanggan</h5>
                    <p class="text-muted small">Data pelanggan & frekuensi kunjungan</p>
                    <a href="pelanggan.php" class="btn btn-info w-100 mt-2">
                        <i class="bi bi-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan Karyawan -->
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm border-0 hover-card">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <span class="display-4">👔</span>
                    </div>
                    <h5 class="card-title">Laporan Karyawan</h5>
                    <p class="text-muted small">Data karyawan & performa</p>
                    <a href="karyawan.php" class="btn btn-secondary w-100 mt-2">
                        <i class="bi bi-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
.hover-card {
    transition: all 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15) !important;
}
</style>

<?php include __DIR__ . '/../../includes/footer.php'; ?>