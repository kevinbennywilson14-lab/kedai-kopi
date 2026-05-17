<?php
include 'config.php';

echo "<h1>🔧 DEBUG LOGIN SYSTEM</h1>";

// 1. Test Database Connection
echo "<h2>1. Koneksi Database</h2>";
try {
    $test = $pdo->query("SELECT 1");
    echo "✅ Database terhubung<br>";
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
    exit;
}

// 2. Check Admin Table Structure
echo "<h2>2. Struktur Tabel Admin</h2>";
try {
    $stmt = $pdo->query("DESCRIBE admin");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    foreach($columns as $col) {
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . $col['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// 3. Check Current Admin Data
echo "<h2>3. Data Admin Saat Ini</h2>";
try {
    $stmt = $pdo->query("SELECT id_admin, username, nama FROM admin");
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if(empty($admins)) {
        echo "❌ Tidak ada data admin di database!<br>";
    } else {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Username</th><th>Nama</th></tr>";
        foreach($admins as $admin) {
            echo "<tr>";
            echo "<td>" . $admin['id_admin'] . "</td>";
            echo "<td>" . $admin['username'] . "</td>";
            echo "<td>" . $admin['nama'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// 4. Test Password
echo "<h2>4. Test Password</h2>";
try {
    $test_password = 'admin123';
    $test_hash = password_hash($test_password, PASSWORD_BCRYPT);
    echo "Password: <strong>" . $test_password . "</strong><br>";
    echo "Hash: " . substr($test_hash, 0, 30) . "...<br>";
    echo "Verify: " . (password_verify($test_password, $test_hash) ? "✅ OK" : "❌ FAIL") . "<br>";
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// 5. Create/Reset Admin
echo "<h2>5. Reset Admin User</h2>";
try {
    // Delete existing
    $pdo->exec("DELETE FROM admin");
    
    // Insert new
    $username = 'admin';
    $password = 'admin123';
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare("INSERT INTO admin (username, password_hash, nama) VALUES (?, ?, ?)");
    $stmt->execute([$username, $password_hash, 'Administrator']);
    
    echo "✅ Admin user berhasil dibuat<br>";
    echo "Username: <strong style='color: green; font-size: 14px;'>admin</strong><br>";
    echo "Password: <strong style='color: green; font-size: 14px;'>admin123</strong><br>";
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<br><br>";
echo "<a href='login.php' style='font-size: 16px; padding: 10px 20px; background: #6B4E31; color: white; text-decoration: none; border-radius: 5px;'>➜ Coba Login</a>";
?>
