<?php
include 'config.php';

// Step 1: Buat ulang tabel admin dengan struktur yang benar
try {
    $pdo->exec("DROP TABLE IF EXISTS admin");
    
    $create_table = "CREATE TABLE admin (
        id_admin INT(11) NOT NULL AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        nama VARCHAR(100),
        foto VARCHAR(255),
        PRIMARY KEY (id_admin)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($create_table);
    echo "✅ Tabel admin dibuat ulang<br>";
} catch(Exception $e) {
    echo "❌ Error membuat tabel: " . $e->getMessage() . "<br>";
    exit;
}

// Step 2: Insert admin user
try {
    $username = 'admin';
    $password = 'admin123';
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare("INSERT INTO admin (username, password_hash, nama) VALUES (?, ?, ?)");
    $stmt->execute([$username, $password_hash, 'Administrator']);
    
    echo "✅ User admin berhasil dibuat<br><br>";
    echo "<strong>LOGIN CREDENTIALS:</strong><br>";
    echo "Username: <strong style='color: green;'>admin</strong><br>";
    echo "Password: <strong style='color: green;'>admin123</strong><br><br>";
    
    // Verifikasi
    echo "<strong>Verifikasi Password:</strong><br>";
    echo "Password dalam database di-hash sebagai: " . substr($password_hash, 0, 50) . "...<br>";
    echo "Verifikasi dengan password_verify(): " . (password_verify($password, $password_hash) ? "✅ COCOK" : "❌ TIDAK COCOK") . "<br><br>";
    
    echo "<a href='login.php' style='font-size: 16px; color: blue; text-decoration: underline;'>➜ Ke Login Page</a>";
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
