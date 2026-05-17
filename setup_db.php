<?php
// Setup Database Script
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$user = 'root';
$pass = '';

// Connect to MySQL without database
try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS kedai_kopi CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    echo "✓ Database created/verified<br>";
    
    // Select database
    $pdo->exec("USE kedai_kopi");
    
    // Create admin table if not exists
    $sql_admin = "
    CREATE TABLE IF NOT EXISTS admin (
        id INT(11) NOT NULL AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        nama VARCHAR(100),
        role VARCHAR(50) DEFAULT 'admin',
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    $pdo->exec($sql_admin);
    echo "✓ Admin table created<br>";
    
    // Check if admin user exists
    $stmt = $pdo->query("SELECT COUNT(*) FROM admin");
    $count = $stmt->fetchColumn();
    
    if($count == 0) {
        // Create default admin user
        $username = 'admin';
        $password = 'password';
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        $nama = 'Administrator';
        
        $stmt = $pdo->prepare("INSERT INTO admin (username, password_hash, nama, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $password_hash, $nama, 'admin']);
        echo "✓ Default admin user created (username: $username, password: $password)<br>";
    } else {
        echo "✓ Admin user already exists<br>";
    }
    
    echo "<br><strong>Database setup complete!</strong><br>";
    echo "You can now login with:<br>";
    echo "Username: admin<br>";
    echo "Password: password<br>";
    echo "<br><a href='login.php'>Go to Login</a>";
    
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>