<?php
include 'config.php';

try {
    // Hapus semua admin
    $pdo->exec("DELETE FROM admin");
    
    // Insert admin dengan password terenkripsi
    $username = 'admin';
    $password = 'admin123';
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    
    $sql = "INSERT INTO admin (username, password_hash, nama) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username, $password_hash, 'Administrator']);
    
    echo "✅ Berhasil! Admin user dibuat.<br><br>";
    echo "<strong>Gunakan untuk login:</strong><br>";
    echo "Username: <strong>admin</strong><br>";
    echo "Password: <strong>admin123</strong><br><br>";
    echo "<a href='login.php'>Ke Login Page</a>";
    
} catch(Exception $e) {
    die("Error: " . $e->getMessage());
}
?>
