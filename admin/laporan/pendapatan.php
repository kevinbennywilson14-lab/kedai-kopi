<?php include '../includes/header.php'; ?>
<div class="content">
    <h1>Laporan Pendapatan</h1>
    
    <div class="card">
        <h3>Ringkasan Pendapatan</h3>
        <p><strong>Hari Ini:</strong> Rp <?= number_format($pdo->query("SELECT COALESCE(SUM(total),0) FROM transaksi WHERE DATE(tanggal)=CURDATE()")->fetchColumn()) ?></p>
        <p><strong>Bulan Ini:</strong> Rp <?= number_format($pdo->query("SELECT COALESCE(SUM(total),0) FROM transaksi WHERE MONTH(tanggal)=MONTH(CURDATE())")->fetchColumn()) ?></p>
        <p><strong>Total Semua:</strong> Rp <?= number_format($pdo->query("SELECT COALESCE(SUM(total),0) FROM transaksi")->fetchColumn()) ?></p>
    </div>

    <div class="card">
        <h3>Detail Pendapatan per Tanggal</h3>
        <table>
            <tr><th>Tanggal</th><th>Total Transaksi</th><th>Jumlah Transaksi</th></tr>
            <?php
            $stmt = $pdo->query("SELECT DATE(tanggal) as tanggal, SUM(total) as total, COUNT(*) as jumlah 
                                FROM transaksi 
                                GROUP BY DATE(tanggal) 
                                ORDER BY tanggal DESC LIMIT 30");
            while($row = $stmt->fetch()) {
                echo "<tr>
                    <td>{$row['tanggal']}</td>
                    <td>Rp ".number_format($row['total'])."</td>
                    <td>{$row['jumlah']}</td>
                </tr>";
            }
            ?>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>