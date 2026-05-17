<?php 
include 'includes/header.php'; 

// Statistik
$total_menu = $pdo->query("SELECT COUNT(*) FROM menu")->fetchColumn();
$total_pelanggan = $pdo->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn();
$total_transaksi = $pdo->query("SELECT COUNT(*) FROM transaksi")->fetchColumn();
$pendapatan_hari_ini = $pdo->query("SELECT COALESCE(SUM(total),0) FROM transaksi WHERE DATE(tanggal)=CURDATE()")->fetchColumn();
?>

<div class="content">
    <h1>Dashboard</h1>
    
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px,1fr)); gap:20px;">
        <div class="card">
            <h3>Menu Kopi</h3>
            <h2><?= $total_menu ?></h2>
        </div>
        <div class="card">
            <h3>Pelanggan</h3>
            <h2><?= $total_pelanggan ?></h2>
        </div>
        <div class="card">
            <h3>Transaksi Hari Ini</h3>
            <h2><?= $total_transaksi ?></h2>
        </div>
        <div class="card">
            <h3>Pendapatan Hari Ini</h3>
            <h2>Rp <?= number_format($pendapatan_hari_ini,0) ?></h2>
        </div>
    </div>

    <div class="card">
        <h3>Menu Terbaru</h3>
        <table>
            <tr><th>Nama Menu</th><th>Harga</th><th>Stok</th></tr>
            <?php
            $stmt = $pdo->query("SELECT * FROM menu ORDER BY id_menu DESC LIMIT 5");
            while($row = $stmt->fetch()) {
                echo "<tr><td>{$row['nama_menu']}</td><td>Rp ".number_format($row['harga'])."</td><td>{$row['stok']}</td></tr>";
            }
            ?>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>