<?php
include 'config.php';

// Hapus admin lama jika ada
$pdo->exec("TRUNCATE TABLE admin");

// Buat admin baru
$username = 'admin';
$password = 'password';
$password_hash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $pdo->prepare("INSERT INTO admin (username, password_hash, role) VALUES (?, ?, ?)");
$stmt->execute([$username, $password_hash, 'admin']);

echo "✅ Setup berhasil!<br>";
echo "Username: <strong>admin</strong><br>";
echo "Password: <strong>password</strong><br>";
echo "<br>Silakan login di <a href='login.php'>login.php</a>";
echo "<br><br><em>Hapus file setup.php setelah selesai untuk keamanan.</em>";
?>
