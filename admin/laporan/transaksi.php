<?php include '../includes/header.php'; ?>
<div class="content">
    <h1>Laporan Transaksi</h1>
    <div class="card">
        <table>
            <tr>
                <th>No Transaksi</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Total</th>
                <th>Bayar</th>
                <th>Kembalian</th>
            </tr>
            <?php
            $stmt = $pdo->query("SELECT t.*, p.nama as nama_pelanggan 
                                FROM transaksi t 
                                LEFT JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan 
                                ORDER BY t.id_transaksi DESC");
            while($row = $stmt->fetch()) {
                echo "<tr>
                    <td>{$row['no_transaksi']}</td>
                    <td>{$row['tanggal']}</td>
                    <td>".($row['nama_pelanggan'] ?? 'Umum')."</td>
                    <td>Rp ".number_format($row['total'])."</td>
                    <td>Rp ".number_format($row['bayar'])."</td>
                    <td>Rp ".number_format($row['kembalian'])."</td>
                </tr>";
            }
            ?>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>