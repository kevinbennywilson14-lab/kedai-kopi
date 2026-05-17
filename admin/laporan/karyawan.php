<?php include '../includes/header.php'; ?>
<div class="content">
    <h1>Laporan Karyawan</h1>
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