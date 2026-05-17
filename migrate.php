<?php
include 'config.php';

try {
    // Tambah kolom password_hash jika belum ada
    try {
        $pdo->exec("ALTER TABLE admin ADD COLUMN password_hash VARCHAR(255)");
        echo "✅ Kolom password_hash ditambahkan<br>";
    } catch(Exception $e) {
        echo "ℹ️ Kolom password_hash sudah ada<br>";
    }
    
    // Hapus semua data admin lama
    $pdo->exec("TRUNCATE TABLE admin");
    
    // Insert admin baru dengan password yang di-hash
    $username = 'admin';
    $password = 'admin123';
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    $nama = 'Administrator';
    
    $stmt = $pdo->prepare("INSERT INTO admin (username, password_hash, nama) VALUES (?, ?, ?)");
    $stmt->execute([$username, $password_hash, $nama]);
    
    echo "✅ Admin user berhasil dibuat!<br><br>";
    echo "<strong>Kredensi Login:</strong><br>";
    echo "Username: <strong>admin</strong><br>";
    echo "Password: <strong>admin123</strong><br><br>";
    echo "Silakan login di <a href='login.php' style='color: blue; text-decoration: underline;'>login.php</a>";
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
