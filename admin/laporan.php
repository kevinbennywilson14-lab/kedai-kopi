<?php
// Mengambil halaman sub-laporan yang dipilih, default-nya langsung ke 'transaksi'
$page = isset($_GET['page']) ? $_GET['page'] : 'transaksi';

// Daftar laporan yang valid sesuai dengan file di foto kedua
$daftar_laporan = [
    'transaksi'   => 'Laporan Transaksi',
    'pendapatan'  => 'Laporan Pendapatan',
    'pengeluaran' => 'Laporan Pengeluaran',
    'stok'        => 'Laporan Stok Menu',
    'pelanggan'   => 'Laporan Pelanggan',
    'karyawan'    => 'Laporan Karyawan'
];
?>

<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="color: #4a3424;">Modul Laporan</h2>
        <span class="badge bg-secondary p-2"><?php echo date('d F Y'); ?></span>
    </div>

    <ul class="nav nav-tabs mb-4" id="reportTabs" role="tablist" style="border-bottom: 2px solid #6f4e37;">
        <?php foreach ($daftar_laporan as $key => $title) : ?>
            <li class="nav-item">
                <a class="nav-link <?php echo ($page == $key) ? 'active fw-bold' : ''; ?>" 
                   href="?page=<?php echo $key; ?>" 
                   style="<?php echo ($page == $key) ? 'background-color: #6f4e37; color: white; border-color: #6f4e37;' : 'color: #6f4e37;'; ?>">
                   <?php echo $title; ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="card-title mb-4 border-bottom pb-2 text-secondary">
                <i class="bi bi-file-earmark-bar-graph me-2"></i>
                Isi <?php echo $daftar_laporan[$page]; ?>
            </h4>

            <?php
            // Menentukan path file target di dalam folder 'laporan'
            // Diasumsikan file utama berada di folder 'admin', sehingga masuk ke 'laporan/file.php'
            $file_laporan = "laporan/" . $page . ".php";

            // Cek apakah file fisik laporan benar-benar ada sebelum di-include
            if (file_exists($file_laporan)) {
                include($file_laporan);
            } else {
                echo "
                <div class='alert alert-danger text-center my-4' role='alert'>
                    <i class='bi bi-exclamation-triangle-fill fs-3 d-block mb-2'></i>
                    Gagal memuat halaman! File <strong>laporan/{$page}.php</strong> tidak ditemukan.
                </div>";
            }
            ?>
        </div>
    </div>
</div>

<style>
    .nav-tabs .nav-link {
        border-radius: 8px 8px 0 0;
        margin-right: 4px;
        transition: all 0.2s ease;
    }
    .nav-tabs .nav-link:hover:not(.active) {
        background-color: #f8f9fa;
        color: #4a3424;
        border-color: #dee2e6 #dee2e6 #6f4e37;
    }
    .card {
        border-radius: 12px;
    }
</style>