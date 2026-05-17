<?php include '../includes/header.php'; 

// Tambah Pengeluaran
if(isset($_POST['tambah_pengeluaran'])) {
    $keterangan = $_POST['keterangan'];
    $jumlah = $_POST['jumlah'];
    $id_karyawan = $_SESSION['admin']['id_admin'];
    
    $stmt = $pdo->prepare("INSERT INTO pengeluaran (keterangan, jumlah, id_karyawan) VALUES (?, ?, ?)");
    $stmt->execute([$keterangan, $jumlah, $id_karyawan]);
    echo "<script>alert('Pengeluaran berhasil ditambahkan!'); window.location='pengeluaran.php';</script>";
}
?>

<div class="content">
    <h1>Laporan Pengeluaran</h1>
    
    <div class="card">
        <h3>Tambah Pengeluaran</h3>
        <form method="POST">
            <input type="text" name="keterangan" class="form-control" placeholder="Keterangan (contoh: Beli Biji Kopi)" required>
            <input type="number" name="jumlah" class="form-control" placeholder="Jumlah Rupiah" required>
            <button type="submit" name="tambah_pengeluaran" class="btn btn-success">Tambah Pengeluaran</button>
        </form>
    </div>

    <div class="card">
        <h3>Daftar Pengeluaran</h3>
        <table>
            <tr><th>Tanggal</th><th>Keterangan</th><th>Jumlah</th></tr>
            <?php
            $stmt = $pdo->query("SELECT * FROM pengeluaran ORDER BY id_pengeluaran DESC");
            while($row = $stmt->fetch()) {
                echo "<tr>
                    <td>{$row['tanggal']}</td>
                    <td>{$row['keterangan']}</td>
                    <td>Rp ".number_format($row['jumlah'])."</td>
                </tr>";
            }
            ?>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>