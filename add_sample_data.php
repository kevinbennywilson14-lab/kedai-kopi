<?php
include 'config.php';

try {
    echo "<h2>📊 Menambahkan Data Sample...</h2>";
    
    // 1. Tambah Pelanggan Sample
    $pdo->exec("TRUNCATE TABLE pelanggan");
    $pdo->exec("INSERT INTO pelanggan (nama, no_hp, alamat) VALUES 
        ('Budi Santoso', '08123456789', 'Jalan Merdeka No. 10'),
        ('Siti Nurhaliza', '08234567890', 'Jalan Ahmad Yani No. 25'),
        ('Ahmad Wijaya', '08345678901', 'Jalan Diponegoro No. 5'),
        ('Ratna Dewi', '08456789012', 'Jalan Sudirman No. 100'),
        ('Eko Prasetyo', '08567890123', 'Jalan Gatot Subroto No. 50')");
    echo "✅ 5 Pelanggan ditambahkan<br>";
    
    // 2. Tambah Karyawan Sample
    $pdo->exec("TRUNCATE TABLE karyawan");
    $pdo->exec("INSERT INTO karyawan (nama, no_hp, alamat, jabatan) VALUES 
        ('Hendra Gunawan', '08111111111', 'Jalan A No. 1', 'Barista'),
        ('Dwi Astuti', '08222222222', 'Jalan B No. 2', 'Kasir'),
        ('Rinto Harahap', '08333333333', 'Jalan C No. 3', 'Barista'),
        ('Maya Putra', '08444444444', 'Jalan D No. 4', 'Manager')");
    echo "✅ 4 Karyawan ditambahkan<br>";
    
    // 3. Tambah Transaksi Sample (7 hari terakhir)
    $pdo->exec("TRUNCATE TABLE transaksi");
    $pdo->exec("TRUNCATE TABLE detail_transaksi");
    
    // Get menu dan karyawan ID
    $menus = $pdo->query("SELECT * FROM menu")->fetchAll();
    $karyawans = $pdo->query("SELECT * FROM karyawan WHERE jabatan='Barista' OR jabatan='Kasir'")->fetchAll();
    $pelanggans = $pdo->query("SELECT * FROM pelanggan")->fetchAll();
    
    // Buat transaksi sample untuk 7 hari terakhir
    for($i = 6; $i >= 0; $i--) {
        $tanggal = date('Y-m-d', strtotime("-$i days"));
        
        // 2-5 transaksi per hari
        $jumlah_transaksi = rand(2, 5);
        
        for($j = 0; $j < $jumlah_transaksi; $j++) {
            $jam = rand(8, 18);
            $menit = rand(0, 59);
            $detik = rand(0, 59);
            
            $tanggal_lengkap = $tanggal . " " . sprintf("%02d:%02d:%02d", $jam, $menit, $detik);
            
            $id_pelanggan = $pelanggans[rand(0, count($pelanggans)-1)]['id_pelanggan'] ?? null;
            $id_karyawan = $karyawans[rand(0, count($karyawans)-1)]['id_karyawan'];
            
            // Total akan dihitung dari detail transaksi
            $stmt = $pdo->prepare("INSERT INTO transaksi (id_pelanggan, id_karyawan, tanggal, total) VALUES (?, ?, ?, 0)");
            $stmt->execute([$id_pelanggan, $id_karyawan, $tanggal_lengkap]);
            $id_transaksi = $pdo->lastInsertId();
            
            // Tambah detail transaksi (1-3 item per transaksi)
            $jumlah_item = rand(1, 3);
            $total = 0;
            
            for($k = 0; $k < $jumlah_item; $k++) {
                $menu = $menus[rand(0, count($menus)-1)];
                $qty = rand(1, 3);
                $harga_satuan = $menu['harga'];
                $subtotal = $qty * $harga_satuan;
                $total += $subtotal;
                
                $stmt = $pdo->prepare("INSERT INTO detail_transaksi (id_transaksi, id_menu, qty, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$id_transaksi, $menu['id_menu'], $qty, $harga_satuan, $subtotal]);
            }
            
            // Update total transaksi
            $stmt = $pdo->prepare("UPDATE transaksi SET total = ? WHERE id_transaksi = ?");
            $stmt->execute([$total, $id_transaksi]);
        }
    }
    
    echo "✅ Transaksi sample ditambahkan<br>";
    
    echo "<br><h3 style='color: green;'>✅ Semua data sample berhasil ditambahkan!</h3>";
    echo "<p style='color: #666;'>Dashboard sekarang menampilkan data yang lebih informatif:</p>";
    echo "<ul>";
    echo "<li>✓ Grafik pendapatan 7 hari terakhir</li>";
    echo "<li>✓ Top 5 menu terjual</li>";
    echo "<li>✓ Karyawan top penjual</li>";
    echo "<li>✓ Transaksi terbaru</li>";
    echo "<li>✓ Status stok menu</li>";
    echo "</ul>";
    echo "<br><a href='admin/dashboard.php' style='font-size: 16px; color: blue; text-decoration: underline;'>➜ Lihat Dashboard</a>";
    
} catch(Exception $e) {
    echo "<h3 style='color: red;'>❌ Error: " . $e->getMessage() . "</h3>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>
