<?php 
include '../../config.php';
include '../includes/header.php'; 
?>
<div class="content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h1 style="margin-bottom: 0;">Laporan Karyawan</h1>
        <a href="laporan.php" class="btn" style="background: #e2e8f0; color: #4a5568; text-decoration: none;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card">
        <table>
            <tr><th>Nama</th><th>Jabatan</th><th>No HP</th><th>Alamat</th></tr>
            <?php
            $stmt = $pdo->query("SELECT * FROM karyawan ORDER BY id_karyawan DESC");
            while($row = $stmt->fetch()) {
                echo "<tr><td>{$row['nama']}</td><td>{$row['jabatan']}</td><td>{$row['no_hp']}</td><td>{$row['alamat']}</td></tr>";
            }
            ?>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>