<?php 
include 'includes/header.php'; 

if(isset($_POST['tambah_pelanggan'])) {
    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    
    $stmt = $pdo->prepare("INSERT INTO pelanggan (nama, no_hp, alamat) VALUES (?, ?, ?)");
    $stmt->execute([$nama, $no_hp, $alamat]);
    echo "<script>alert('Pelanggan berhasil ditambahkan!'); window.location='pelanggan.php';</script>";
}
?>

<div class="content">
    <h1>Data Pelanggan</h1>
    
    <div class="card">
        <h3>Tambah Pelanggan</h3>
        <form method="POST">
            <input type="text" name="nama" class="form-control" placeholder="Nama Pelanggan" required>
            <input type="text" name="no_hp" class="form-control" placeholder="No HP" required>
            <textarea name="alamat" class="form-control" placeholder="Alamat"></textarea>
            <button type="submit" name="tambah_pelanggan" class="btn btn-success">Tambah Pelanggan</button>
        </form>
    </div>

    <div class="card">
        <h3>Daftar Pelanggan</h3>
        <table>
            <tr><th>No</th><th>Nama</th><th>No HP</th><th>Alamat</th><th>Tanggal Daftar</th></tr>
            <?php
            $stmt = $pdo->query("SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
            $no = 1;
            while($row = $stmt->fetch()) {
                echo "<tr>
                    <td>{$no}</td>
                    <td>{$row['nama']}</td>
                    <td>{$row['no_hp']}</td>
                    <td>{$row['alamat']}</td>
                    <td>{$row['tanggal_daftar']}</td>
                </tr>";
                $no++;
            }
            ?>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>