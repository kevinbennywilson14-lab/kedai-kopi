<?php 
include '../config.php';
include 'includes/header.php'; 

// Tambah Karyawan
if(isset($_POST['tambah_karyawan'])) {
    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    $jabatan = $_POST['jabatan'];
    
    $stmt = $pdo->prepare("INSERT INTO karyawan (nama, no_hp, alamat, jabatan) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nama, $no_hp, $alamat, $jabatan]);
    $_SESSION['swal_success'] = 'Karyawan berhasil ditambahkan!';
    header("Location: karyawan.php");
    exit;
}
?>

<div class="content">
    <h1>Data Karyawan</h1>
    
    <div class="card">
        <h3>Tambah Karyawan</h3>
        <form method="POST">
            <input type="text" name="nama" class="form-control" placeholder="Nama Karyawan" required>
            <input type="text" name="no_hp" class="form-control" placeholder="No HP" required>
            <input type="text" name="jabatan" class="form-control" placeholder="Jabatan (Barista / Kasir / dll)" required>
            <textarea name="alamat" class="form-control" placeholder="Alamat"></textarea>
            <button type="submit" name="tambah_karyawan" class="btn btn-success">Tambah Karyawan</button>
        </form>
    </div>

    <div class="card">
        <h3>Daftar Karyawan</h3>
        <table>
            <tr><th>No</th><th>Nama</th><th>Jabatan</th><th>No HP</th><th>Alamat</th></tr>
            <?php
            $stmt = $pdo->query("SELECT * FROM karyawan ORDER BY id_karyawan DESC");
            $no = 1;
            while($row = $stmt->fetch()) {
                echo "<tr>
                    <td>{$no}</td>
                    <td>{$row['nama']}</td>
                    <td>{$row['jabatan']}</td>
                    <td>{$row['no_hp']}</td>
                    <td>{$row['alamat']}</td>
                </tr>";
                $no++;
            }
            ?>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>