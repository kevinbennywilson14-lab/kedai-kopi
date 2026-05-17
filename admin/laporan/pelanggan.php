<?php include '../includes/header.php'; ?>
<div class="content">
    <h1>Laporan Pelanggan</h1>
    <div class="card">
        <table>
            <tr><th>Nama</th><th>No HP</th><th>Alamat</th><th>Tanggal Daftar</th></tr>
            <?php
            $stmt = $pdo->query("SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
            while($row = $stmt->fetch()) {
                echo "<tr><td>{$row['nama']}</td><td>{$row['no_hp']}</td><td>{$row['alamat']}</td><td>{$row['tanggal_daftar']}</td></tr>";
            }
            ?>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>