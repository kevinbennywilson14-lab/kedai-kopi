<?php 
include '../config.php';
include 'includes/header.php'; 

// Tambah Menu
if(isset($_POST['tambah'])) {
    $nama = $_POST['nama_menu'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $kategori = $_POST['id_kategori'];
    $deskripsi = $_POST['deskripsi'];
    
    $stmt = $pdo->prepare("INSERT INTO menu (nama_menu, harga, stok, id_kategori, deskripsi) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nama, $harga, $stok, $kategori, $deskripsi]);
    $_SESSION['swal_success'] = 'Menu berhasil ditambahkan!';
    header("Location: menu.php");
    exit;
}

// Hapus Menu
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $pdo->prepare("DELETE FROM menu WHERE id_menu = ?")->execute([$id]);
    $_SESSION['swal_success'] = 'Menu berhasil dihapus!';
    header("Location: menu.php");
    exit;
}
?>

<div class="content">
    <h1>Manajemen Menu Kopi</h1>
    
    <!-- Form Tambah Menu -->
    <div class="card">
        <h3>Tambah Menu Baru</h3>
        <form method="POST">
            <select name="id_kategori" class="form-control" required>
                <option value="">Pilih Kategori</option>
                <?php
                $kat = $pdo->query("SELECT * FROM kategori_menu");
                while($k = $kat->fetch()) {
                    echo "<option value='{$k['id_kategori']}'>{$k['nama_kategori']}</option>";
                }
                ?>
            </select>
            <input type="text" name="nama_menu" class="form-control" placeholder="Nama Menu (contoh: Cappuccino)" required>
            <input type="number" name="harga" class="form-control" placeholder="Harga" required>
            <input type="number" name="stok" class="form-control" placeholder="Stok" value="100">
            <textarea name="deskripsi" class="form-control" placeholder="Deskripsi singkat"></textarea>
            <button type="submit" name="tambah" class="btn btn-success">Tambah Menu</button>
        </form>
    </div>

    <!-- Daftar Menu -->
    <div class="card">
        <h3>Daftar Menu</h3>
        <table>
            <tr>
                <th>No</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
            <?php
            $stmt = $pdo->query("SELECT m.*, k.nama_kategori FROM menu m JOIN kategori_menu k ON m.id_kategori = k.id_kategori ORDER BY m.id_menu DESC");
            $no = 1;
            while($row = $stmt->fetch()) {
                echo "<tr>
                    <td>{$no}</td>
                    <td>{$row['nama_menu']}</td>
                    <td>{$row['nama_kategori']}</td>
                    <td>Rp " . number_format($row['harga']) . "</td>
                    <td>{$row['stok']}</td>
                    <td>
                        <a href='?hapus={$row['id_menu']}' class='btn btn-danger' onclick=\"return confirm('Yakin hapus?')\">Hapus</a>
                    </td>
                </tr>";
                $no++;
            }
            ?>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>