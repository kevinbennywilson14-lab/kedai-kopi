<?php 
include '../../config.php';
include '../includes/header.php'; 

// Pastikan tabel pengeluaran ada
$pdo->exec("CREATE TABLE IF NOT EXISTS pengeluaran (
    id_pengeluaran INT(11) AUTO_INCREMENT PRIMARY KEY,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    keterangan VARCHAR(255),
    jumlah INT(11),
    id_karyawan INT(11)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");


// Tambah Pengeluaran
if(isset($_POST['tambah_pengeluaran'])) {
    $keterangan = $_POST['keterangan'];
    $jumlah = $_POST['jumlah'];
    $id_karyawan = $_SESSION['admin']['id_admin'];
    
    $stmt = $pdo->prepare("INSERT INTO pengeluaran (keterangan, jumlah, id_karyawan) VALUES (?, ?, ?)");
    $stmt->execute([$keterangan, $jumlah, $id_karyawan]);
    $_SESSION['swal_success'] = 'Pengeluaran berhasil ditambahkan!';
    header("Location: pengeluaran.php");
    exit;
}
?>

<div class="content">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h1 style="margin-bottom: 0;">Laporan Pengeluaran</h1>
        <a href="laporan.php" class="btn" style="background: #e2e8f0; color: #4a5568; text-decoration: none;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    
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