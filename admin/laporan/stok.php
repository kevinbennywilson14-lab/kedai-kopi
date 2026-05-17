<?php 
include '../../config.php';
include '../includes/header.php'; 
?>
<div class="content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h1 style="margin-bottom: 0;">Laporan Stok Menu</h1>
        <a href="laporan.php" class="btn" style="background: #e2e8f0; color: #4a5568; text-decoration: none;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card">
        <table>
            <tr><th>Menu</th><th>Harga</th><th>Stok Saat Ini</th></tr>
            <?php
            $stmt = $pdo->query("SELECT * FROM menu ORDER BY stok ASC");
            while($row = $stmt->fetch()) {
                echo "<tr><td>{$row['nama_menu']}</td><td>Rp ".number_format($row['harga'])."</td><td>{$row['stok']}</td></tr>";
            }
            ?>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>