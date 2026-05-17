<?php 
// ================== INCLUDE PATH YANG BENAR ==================
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../config.php';

// Cek koneksi database
if (!isset($pdo)) {
    die("❌ Error: Koneksi database tidak ditemukan!<br>
         Pastikan file config.php ada di folder utama dan sudah benar.");
}
?>
?>
// Proses Transaksi
if(isset($_POST['simpan_transaksi'])) {
    $id_pelanggan = !empty($_POST['id_pelanggan']) ? $_POST['id_pelanggan'] : null;
    // Prioritaskan pilihan karyawan dari form jika ada, jika tidak gunakan admin dari session
    $id_karyawan = isset($_POST['id_karyawan']) && $_POST['id_karyawan'] !== '' ? $_POST['id_karyawan'] : ($_SESSION['admin']['id'] ?? null);
    // Pastikan id_karyawan ada di tabel karyawan. Jika tidak ada, buat entri karyawan baru (fallback)
    try {
        $chk = $pdo->prepare("SELECT id_karyawan FROM karyawan WHERE id_karyawan = ?");
        $chk->execute([$id_karyawan]);
        $exists = $chk->fetch(PDO::FETCH_ASSOC);
        if(!$exists) {
            $nama = $_SESSION['admin']['nama'] ?? $_SESSION['admin']['username'] ?? 'Admin';
            $ins = $pdo->prepare("INSERT INTO karyawan (nama) VALUES (?)");
            $ins->execute([$nama]);
            $id_karyawan = $pdo->lastInsertId();
        }
    } catch (PDOException $e) {
        // Jika terjadi error, set id_karyawan ke NULL agar tidak memecah alur (akan ter-handle oleh FK jika diperbolehkan)
        $id_karyawan = null;
    }
    $bayar = $_POST['bayar'];
    
    // Hitung total
    $total = 0;
    if(!empty($_POST['id_menu'])) {
        foreach($_POST['id_menu'] as $key => $id_menu) {
            $qty = $_POST['qty'][$key];
            $harga = $_POST['harga'][$key];
            $total += $qty * $harga;
        }
    }
    
    $kembalian = $bayar - $total;
    
    // Simpan Transaksi
    $no_transaksi = "TRX" . date("YmdHis");
    // Normalisasi input: ubah empty string menjadi NULL
    $id_pelanggan = ($id_pelanggan === '' ? null : $id_pelanggan);
    $id_karyawan = ($id_karyawan === '' ? null : $id_karyawan);

    $stmt = $pdo->prepare("INSERT INTO transaksi (no_transaksi, id_pelanggan, id_karyawan, total, bayar, kembalian) VALUES (?, ?, ?, ?, ?, ?)");
    try {
        $stmt->execute([$no_transaksi, $id_pelanggan, $id_karyawan, $total, $bayar, $kembalian]);
    } catch (PDOException $e) {
        // Tampilkan debug singkat dan hentikan eksekusi agar kita tahu nilai yang menyebabkan error
        echo "<div style='padding:10px;background:#fee;border:1px solid #f00;margin:10px;'>";
        echo "<strong>DB Error:</strong> " . htmlspecialchars($e->getMessage()) . "<br>";
        echo "<strong>Values:</strong> ";
        echo "no_transaksi={$no_transaksi}, id_pelanggan=" . var_export($id_pelanggan, true) . ", id_karyawan=" . var_export($id_karyawan, true) . ", total={$total}, bayar={$bayar}, kembalian={$kembalian}";
        echo "</div>";
        exit;
    }
    $id_transaksi = $pdo->lastInsertId();
    
    // Simpan Detail Transaksi
    if(!empty($_POST['id_menu'])) {
        foreach($_POST['id_menu'] as $key => $id_menu) {
            $qty = $_POST['qty'][$key];
            $harga = $_POST['harga'][$key];
            $subtotal = $qty * $harga;
            
            $stmt2 = $pdo->prepare("INSERT INTO detail_transaksi (id_transaksi, id_menu, qty, harga, subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmt2->execute([$id_transaksi, $id_menu, $qty, $harga, $subtotal]);
            
            // Kurangi stok
            $pdo->prepare("UPDATE menu SET stok = stok - ? WHERE id_menu = ?")->execute([$qty, $id_menu]);
        }
    }
    
    echo "<script>alert('Transaksi berhasil! No: $no_transaksi'); window.location='transaksi.php';</script>";
}
?>

<div class="content">
    <h1>Transaksi Penjualan</h1>
    
    <div class="card">
        <h3>Form Penjualan</h3>
        <form method="POST">
            <label>Petugas (Karyawan)</label>
            <select name="id_karyawan" class="form-control" style="margin-bottom:10px">
                <option value="">-- Pilih Petugas (default: Anda) --</option>
                <?php
                $kary = $pdo->query("SELECT * FROM karyawan");
                while($k = $kary->fetch()) {
                    $sel = (isset($_SESSION['admin']['id']) && $k['id_karyawan'] == $_SESSION['admin']['id']) ? 'selected' : '';
                    echo "<option value='{$k['id_karyawan']}' $sel>{$k['nama']}</option>";
                }
                ?>
            </select>

            <label>Pelanggan</label>
            <select name="id_pelanggan" class="form-control">
                <option value="">Pelanggan Umum (Walk-in)</option>
                <?php
                $pel = $pdo->query("SELECT * FROM pelanggan");
                while($p = $pel->fetch()) {
                    echo "<option value='{$p['id_pelanggan']}'>{$p['nama']} - {$p['no_hp']}</option>";
                }
                ?>
            </select>
            
            <div id="items">
                <!-- Item akan ditambah lewat JavaScript -->
            </div>
            
            <button type="button" onclick="tambahItem()" class="btn btn-primary">+ Tambah Item</button>
            
            <hr>
            <h3>Total: Rp <span id="total_harga">0</span></h3>
            <input type="number" name="bayar" id="bayar" class="form-control" placeholder="Jumlah Bayar" required onkeyup="hitungKembalian()">
            <h3>Kembalian: Rp <span id="kembalian">0</span></h3>
            
            <button type="submit" name="simpan_transaksi" class="btn btn-success" style="padding:12px 30px; font-size:18px;">SIMPAN TRANSAKSI</button>
        </form>
    </div>
</div>

<script>
function tambahItem() {
    let items = document.getElementById('items');
    let div = document.createElement('div');
    div.innerHTML = `
        <select name="id_menu[]" class="form-control" onchange="updateHarga(this)" style="margin:5px 0">
            <option value="">Pilih Menu</option>
            <?php
            $menu = $pdo->query("SELECT * FROM menu WHERE stok > 0");
            while($m = $menu->fetch()) {
                echo "<option value='{$m['id_menu']}' data-harga='{$m['harga']}'>{$m['nama_menu']} - Rp " . number_format($m['harga']) . " (Stok: {$m['stok']})</option>";
            }
            ?>
        </select>
        <input type='number' name='qty[]' class='form-control' value='1' min='1' style='width:100px; display:inline' onchange='hitungTotal()'>
        <input type='hidden' name='harga[]'>
        <button type='button' onclick='this.parentElement.remove(); hitungTotal()' class='btn btn-danger'>Hapus</button>
    `;
    items.appendChild(div);
}

function updateHarga(select) {
    let harga = select.options[select.selectedIndex].getAttribute('data-harga');
    let hidden = select.parentElement.querySelector('input[type=hidden]');
    hidden.value = harga;
    hitungTotal();
}

function hitungTotal() {
    let total = 0;
    document.querySelectorAll('#items > div').forEach(div => {
        let qty = parseFloat(div.querySelector('input[type=number]').value) || 0;
        let harga = parseFloat(div.querySelector('input[type=hidden]').value) || 0;
        total += qty * harga;
    });
    document.getElementById('total_harga').innerText = total.toLocaleString('id-ID');
}

function hitungKembalian() {
    let total = parseFloat(document.getElementById('total_harga').innerText.replace(/\./g,'')) || 0;
    let bayar = parseFloat(document.getElementById('bayar').value) || 0;
    document.getElementById('kembalian').innerText = (bayar - total).toLocaleString('id-ID');
}
</script>

<?php include 'includes/footer.php'; ?>