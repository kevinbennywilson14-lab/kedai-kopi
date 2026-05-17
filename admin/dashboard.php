<?php 
include '../config.php';
include 'includes/header.php'; 

// STATISTIK UTAMA
$total_menu = $pdo->query("SELECT COUNT(*) FROM menu")->fetchColumn();
$total_pelanggan = $pdo->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn();
$total_karyawan = $pdo->query("SELECT COUNT(*) FROM karyawan")->fetchColumn();

// STATISTIK TRANSAKSI HARI INI
$total_transaksi_hari = $pdo->query("SELECT COUNT(*) FROM transaksi WHERE DATE(tanggal)=CURDATE()")->fetchColumn();
$pendapatan_hari_ini = $pdo->query("SELECT COALESCE(SUM(total),0) FROM transaksi WHERE DATE(tanggal)=CURDATE()")->fetchColumn();

// STATISTIK TRANSAKSI BULAN INI
$total_transaksi_bulan = $pdo->query("SELECT COUNT(*) FROM transaksi WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())")->fetchColumn();
$pendapatan_bulan_ini = $pdo->query("SELECT COALESCE(SUM(total),0) FROM transaksi WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())")->fetchColumn();

// STATISTIK TOTAL
$total_pendapatan = $pdo->query("SELECT COALESCE(SUM(total),0) FROM transaksi")->fetchColumn();
$menu_stok_rendah = $pdo->query("SELECT COUNT(*) FROM menu WHERE stok <= 10")->fetchColumn();

// DATA GRAFIK - PENDAPATAN PER HARI (7 HARI TERAKHIR)
$grafik_hari = [];
$grafik_pendapatan = [];
for($i = 6; $i >= 0; $i--) {
    $tanggal = date('Y-m-d', strtotime("-$i days"));
    $grafik_hari[] = date('d/m', strtotime($tanggal));
    $pendapatan = $pdo->query("SELECT COALESCE(SUM(total),0) FROM transaksi WHERE DATE(tanggal)='$tanggal'")->fetchColumn();
    $grafik_pendapatan[] = (int)$pendapatan;
}

// DATA GRAFIK - TOP 5 MENU TERJUAL
$top_menu = $pdo->query("
    SELECT m.nama_menu, SUM(dt.qty) as total_terjual 
    FROM detail_transaksi dt 
    JOIN menu m ON dt.id_menu = m.id_menu 
    GROUP BY dt.id_menu 
    ORDER BY total_terjual DESC 
    LIMIT 5
")->fetchAll();

// TRANSAKSI TERBARU
$transaksi_terbaru = $pdo->query("
    SELECT t.*, p.nama as nama_pelanggan, k.nama as nama_karyawan
    FROM transaksi t
    LEFT JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    LEFT JOIN karyawan k ON t.id_karyawan = k.id_karyawan
    ORDER BY t.tanggal DESC
    LIMIT 10
")->fetchAll();

// MENU STOK RENDAH
$menu_rendah = $pdo->query("SELECT * FROM menu WHERE stok <= 10 ORDER BY stok ASC LIMIT 5")->fetchAll();

// KARYAWAN TOP PENJUAL (BERDASARKAN JUMLAH TRANSAKSI)
$karyawan_top = $pdo->query("
    SELECT k.nama, COUNT(t.id_transaksi) as jumlah_transaksi, COALESCE(SUM(t.total),0) as total_penjualan
    FROM karyawan k
    LEFT JOIN transaksi t ON k.id_karyawan = t.id_karyawan
    GROUP BY k.id_karyawan
    ORDER BY total_penjualan DESC
    LIMIT 5
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1>📊 Dashboard Kedai Kopi</h1>
        <small style="color: #666;">Update: <?= date('d/m/Y H:i') ?></small>
    </div>

    <!-- STATISTIK UTAMA ROW 1 -->
    <div class="stats-grid">
        <div class="stat-card stat-blue">
            <div class="stat-icon">☕</div>
            <div class="stat-content">
                <div class="stat-label">Menu Kopi</div>
                <div class="stat-number"><?= $total_menu ?></div>
                <div class="stat-desc">Total tersedia</div>
            </div>
        </div>

        <div class="stat-card stat-green">
            <div class="stat-icon">👥</div>
            <div class="stat-content">
                <div class="stat-label">Pelanggan</div>
                <div class="stat-number"><?= $total_pelanggan ?></div>
                <div class="stat-desc">Terdaftar</div>
            </div>
        </div>

        <div class="stat-card stat-purple">
            <div class="stat-icon">👨‍💼</div>
            <div class="stat-content">
                <div class="stat-label">Karyawan</div>
                <div class="stat-number"><?= $total_karyawan ?></div>
                <div class="stat-desc">Aktif</div>
            </div>
        </div>

        <div class="stat-card stat-red">
            <div class="stat-icon">⚠️</div>
            <div class="stat-content">
                <div class="stat-label">Stok Rendah</div>
                <div class="stat-number"><?= $menu_stok_rendah ?></div>
                <div class="stat-desc">Perlu restock</div>
            </div>
        </div>
    </div>

    <!-- STATISTIK PENDAPATAN ROW 2 -->
    <div class="stats-grid">
        <div class="stat-card stat-orange">
            <div class="stat-icon">💵</div>
            <div class="stat-content">
                <div class="stat-label">Pendapatan Hari Ini</div>
                <div class="stat-number">Rp <?= number_format($pendapatan_hari_ini, 0) ?></div>
                <div class="stat-desc"><?= $total_transaksi_hari ?> transaksi</div>
            </div>
        </div>

        <div class="stat-card stat-cyan">
            <div class="stat-icon">📅</div>
            <div class="stat-content">
                <div class="stat-label">Pendapatan Bulan Ini</div>
                <div class="stat-number">Rp <?= number_format($pendapatan_bulan_ini, 0) ?></div>
                <div class="stat-desc"><?= $total_transaksi_bulan ?> transaksi</div>
            </div>
        </div>

        <div class="stat-card stat-gold">
            <div class="stat-icon">💎</div>
            <div class="stat-content">
                <div class="stat-label">Total Pendapatan</div>
                <div class="stat-number">Rp <?= number_format($total_pendapatan, 0) ?></div>
                <div class="stat-desc">Sepanjang masa</div>
            </div>
        </div>
    </div>

    <!-- GRAFIK -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
        <!-- GRAFIK PENDAPATAN 7 HARI -->
        <div class="card">
            <h3>📈 Pendapatan 7 Hari Terakhir</h3>
            <canvas id="chartPendapatan"></canvas>
        </div>

        <!-- GRAFIK TOP MENU -->
        <div class="card">
            <h3>🏆 Top 5 Menu Terjual</h3>
            <canvas id="chartTopMenu"></canvas>
        </div>
    </div>

    <!-- TABEL SECTION -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
        <!-- MENU STOK RENDAH -->
        <div class="card">
            <h3 style="color: #dc3545;">⚠️ Menu Stok Rendah (≤10 unit)</h3>
            <table style="width: 100%; font-size: 13px;">
                <thead>
                    <tr>
                        <th>Nama Menu</th>
                        <th>Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($menu_rendah) > 0): ?>
                        <?php foreach($menu_rendah as $m): ?>
                        <tr>
                            <td><?= $m['nama_menu'] ?></td>
                            <td><strong><?= $m['stok'] ?></strong></td>
                            <td>
                                <?php if($m['stok'] <= 5): ?>
                                    <span class="badge badge-danger">URGENT</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">LOW STOCK</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" style="text-align: center; color: #999;">Semua stok normal</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- KARYAWAN TOP PENJUAL -->
        <div class="card">
            <h3 style="color: #28a745;">🌟 Karyawan Top Penjual</h3>
            <table style="width: 100%; font-size: 13px;">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Transaksi</th>
                        <th>Penjualan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($karyawan_top) > 0): ?>
                        <?php foreach($karyawan_top as $k): ?>
                        <tr>
                            <td><?= $k['nama'] ?></td>
                            <td><?= $k['jumlah_transaksi'] ?></td>
                            <td>Rp <?= number_format($k['total_penjualan'], 0) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" style="text-align: center; color: #999;">Belum ada data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- TRANSAKSI TERBARU -->
    <div class="card" style="margin-top: 20px;">
        <h3>📋 Transaksi Terbaru</h3>
        <table style="width: 100%; font-size: 13px;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Karyawan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($transaksi_terbaru) > 0): ?>
                    <?php foreach($transaksi_terbaru as $t): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td><strong>#<?= $t['id_transaksi'] ?></strong></td>
                        <td><?= $t['nama_pelanggan'] ?? 'Walk-in' ?></td>
                        <td><?= $t['nama_karyawan'] ?? '-' ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($t['tanggal'])) ?></td>
                        <td style="color: #28a745; font-weight: bold;">Rp <?= number_format($t['total'], 0) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align: center; color: #999;">Belum ada transaksi</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<script>
// GRAFIK PENDAPATAN 7 HARI
const ctxPendapatan = document.getElementById('chartPendapatan').getContext('2d');
new Chart(ctxPendapatan, {
    type: 'line',
    data: {
        labels: <?= json_encode($grafik_hari) ?>,
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: <?= json_encode($grafik_pendapatan) ?>,
            borderColor: '#ff9800',
            backgroundColor: 'rgba(255, 152, 0, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#ff9800',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: true }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});

// GRAFIK TOP MENU
const ctxTopMenu = document.getElementById('chartTopMenu').getContext('2d');
new Chart(ctxTopMenu, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($top_menu, 'nama_menu')) ?>,
        datasets: [{
            label: 'Jumlah Terjual',
            data: <?= json_encode(array_column($top_menu, 'total_terjual')) ?>,
            backgroundColor: [
                '#3498db',
                '#2ecc71',
                '#f39c12',
                '#e74c3c',
                '#9b59b6'
            ],
            borderRadius: 5
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            x: {
                beginAtZero: true
            }
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>