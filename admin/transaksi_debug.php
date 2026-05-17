<?php 
include 'includes/header.php'; 

// DEBUG: Lihat apa yang dikirim form dan apa yang di session
echo "<div style='background:#ffe;padding:10px;margin:10px;border:1px solid #ff0'>";
echo "<strong>SESSION admin:</strong><br>";
var_dump($_SESSION['admin'] ?? 'kosong');
echo "<hr>";
echo "<strong>POST data (sebelum proses):</strong><br>";
var_dump($_POST);
echo "<hr>";

// Lihat isi tabel karyawan
echo "<strong>Isi tabel karyawan:</strong><br>";
$rows = $pdo->query("SELECT * FROM karyawan")->fetchAll();
if(empty($rows)) {
    echo "Tabel karyawan KOSONG!<br>";
} else {
    foreach($rows as $r) {
        echo "ID: {$r['id_karyawan']}, Nama: {$r['nama']}<br>";
    }
}
echo "</div>";

// Proses Transaksi
if(isset($_POST['simpan_transaksi'])) {
    echo "<div style='background:#eef;padding:10px;margin:10px;border:1px solid #00f'>";
    echo "<strong>PROSES INSERT:</strong><br>";
    
    $id_pelanggan = !empty($_POST['id_pelanggan']) ? $_POST['id_pelanggan'] : null;
    $id_karyawan = isset($_POST['id_karyawan']) && $_POST['id_karyawan'] !== '' ? $_POST['id_karyawan'] : ($_SESSION['admin']['id'] ?? null);
    
    echo "id_karyawan dari form/session: " . var_export($id_karyawan, true) . "<br>";
    
    // Pastikan id_karyawan ada di tabel karyawan. Jika tidak ada, buat entri karyawan baru (fallback)
    try {
        $chk = $pdo->prepare("SELECT id_karyawan FROM karyawan WHERE id_karyawan = ?");
        $chk->execute([$id_karyawan]);
        $exists = $chk->fetch(PDO::FETCH_ASSOC);
        
        echo "Cek karyawan dengan ID $id_karyawan: " . ($exists ? "ADA" : "TIDAK ADA") . "<br>";
        
        if(!$exists && $id_karyawan !== null) {
            echo "Membuat karyawan baru...<br>";
            $nama = $_SESSION['admin']['nama'] ?? $_SESSION['admin']['username'] ?? 'Admin';
            echo "Nama yang digunakan: $nama<br>";
            $ins = $pdo->prepare("INSERT INTO karyawan (nama) VALUES (?)");
            $ins->execute([$nama]);
            $id_karyawan = $pdo->lastInsertId();
            echo "Karyawan baru dibuat dengan ID: $id_karyawan<br>";
        }
    } catch (PDOException $e) {
        echo "Error saat cek/insert karyawan: " . $e->getMessage() . "<br>";
        $id_karyawan = null;
    }
    
    echo "id_karyawan final: " . var_export($id_karyawan, true) . "<br>";
    echo "</div>";
    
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
        
        echo "<div style='background:#efe;padding:10px;margin:10px;border:1px solid #0f0'>";
        echo "<strong>INSERT TRANSAKSI BERHASIL!</strong><br>";
        echo "No Transaksi: $no_transaksi<br>";
        echo "</div>";
        
    } catch (PDOException $e) {
        // Tampilkan debug singkat dan hentikan eksekusi agar kita tahu nilai yang menyebabkan error
        echo "<div style='padding:10px;background:#fee;border:1px solid #f00;margin:10px;'>";
        echo "<strong>DB Error:</strong> " . htmlspecialchars($e->getMessage()) . "<br>";
        echo "<strong>Values:</strong> ";
        echo "no_transaksi={$no_transaksi}, id_pelanggan=" . var_export($id_pelanggan, true) . ", id_karyawan=" . var_export($id_karyawan, true) . ", total={$total}, bayar={$bayar}, kembalian={$kembalian}";
        echo "</div>";
        exit;
    }
}
?>

<div class="content">
    <h1>Transaksi Penjualan (DEBUG)</h1>
    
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
                    echo "<option value='{$p['id_pelanggan']}'>{$p['nama_pelanggan']} - {$p['no_telepon']}</option>";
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