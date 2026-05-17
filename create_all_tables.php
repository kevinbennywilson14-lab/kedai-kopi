<?php
include 'config.php';

try {
    echo "<h2>🔄 Membuat Tabel Database...</h2>";
    
    // 1. Tabel admin
    $pdo->exec("DROP TABLE IF EXISTS admin");
    $pdo->exec("CREATE TABLE admin (
        id_admin INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        nama VARCHAR(100),
        foto VARCHAR(255)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Tabel admin dibuat<br>";
    
    // 2. Tabel kategori_menu
    $pdo->exec("DROP TABLE IF EXISTS kategori_menu");
    $pdo->exec("CREATE TABLE kategori_menu (
        id_kategori INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        nama_kategori VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Tabel kategori_menu dibuat<br>";
    
    // Insert kategori default
    $pdo->exec("INSERT INTO kategori_menu (nama_kategori) VALUES ('Kopi'), ('Teh'), ('Minuman Lainnya')");
    
    // 3. Tabel menu
    $pdo->exec("DROP TABLE IF EXISTS menu");
    $pdo->exec("CREATE TABLE menu (
        id_menu INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        nama_menu VARCHAR(100) NOT NULL,
        harga INT(11) NOT NULL,
        stok INT(11) NOT NULL DEFAULT 0,
        id_kategori INT(11),
        deskripsi TEXT,
        FOREIGN KEY (id_kategori) REFERENCES kategori_menu(id_kategori)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Tabel menu dibuat<br>";
    
    // Insert menu sample
    $pdo->exec("INSERT INTO menu (nama_menu, harga, stok, id_kategori, deskripsi) VALUES 
        ('Kopi Hitam', 15000, 50, 1, 'Kopi hitam tanpa gula'),
        ('Kopi Latte', 20000, 40, 1, 'Kopi dengan susu'),
        ('Teh Manis', 8000, 60, 2, 'Teh panas dengan gula')");
    
    // 4. Tabel pelanggan
    $pdo->exec("DROP TABLE IF EXISTS pelanggan");
    $pdo->exec("CREATE TABLE pelanggan (
        id_pelanggan INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        no_hp VARCHAR(15),
        alamat TEXT
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Tabel pelanggan dibuat<br>";
    
    // 5. Tabel karyawan
    $pdo->exec("DROP TABLE IF EXISTS karyawan");
    $pdo->exec("CREATE TABLE karyawan (
        id_karyawan INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        no_hp VARCHAR(15),
        alamat TEXT,
        jabatan VARCHAR(50)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Tabel karyawan dibuat<br>";
    
    // 6. Tabel transaksi
    $pdo->exec("DROP TABLE IF EXISTS transaksi");
    $pdo->exec("CREATE TABLE transaksi (
        id_transaksi INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        id_pelanggan INT(11),
        id_karyawan INT(11),
        tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
        total INT(11),
        FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
        FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Tabel transaksi dibuat<br>";
    
    // 7. Tabel detail_transaksi
    $pdo->exec("DROP TABLE IF EXISTS detail_transaksi");
    $pdo->exec("CREATE TABLE detail_transaksi (
        id_detail INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        id_transaksi INT(11),
        id_menu INT(11),
        qty INT(11),
        harga_satuan INT(11),
        subtotal INT(11),
        FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi),
        FOREIGN KEY (id_menu) REFERENCES menu(id_menu)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    echo "✅ Tabel detail_transaksi dibuat<br>";
    
    // 8. Insert admin user
    $username = 'admin';
    $password = 'admin123';
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare("INSERT INTO admin (username, password_hash, nama) VALUES (?, ?, ?)");
    $stmt->execute([$username, $password_hash, 'Administrator']);
    echo "✅ User admin dibuat<br>";
    
    echo "<br><h3 style='color: green;'>✅ Semua tabel berhasil dibuat!</h3>";
    echo "<strong>Kredensi Login:</strong><br>";
    echo "Username: <strong>admin</strong><br>";
    echo "Password: <strong>admin123</strong><br><br>";
    echo "<a href='login.php' style='font-size: 16px; color: blue; text-decoration: underline;'>➜ Ke Login Page</a><br>";
    echo "<a href='admin/dashboard.php' style='font-size: 16px; color: blue; text-decoration: underline;'>➜ Ke Dashboard</a>";
    
} catch(Exception $e) {
    echo "<h3 style='color: red;'>❌ Error: " . $e->getMessage() . "</h3>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>
