<?php include '../includes/header.php'; ?>
<div class="content">
    <h1>Laporan Stok Menu</h1>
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