<?php 
include '../../config.php';
include '../includes/header.php'; 
?>
<div class="content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h1 style="margin-bottom: 0;">Laporan Transaksi</h1>
        <a href="laporan.php" class="btn" style="background: #e2e8f0; color: #4a5568; text-decoration: none;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card">
        <table>
            <tr>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Total</th>
            </tr>
            <?php
            $stmt = $pdo->query("SELECT t.*, p.nama as nama_pelanggan 
                                FROM transaksi t 
                                LEFT JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan 
                                ORDER BY t.id_transaksi DESC");
            while($row = $stmt->fetch()) {
                echo "<tr>
                    <td>{$row['tanggal']}</td>
                    <td>".($row['nama_pelanggan'] ?? 'Umum')."</td>
                    <td>Rp ".number_format($row['total'])."</td>
                </tr>";
            }
            ?>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>