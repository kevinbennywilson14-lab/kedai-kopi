<?php
include 'config.php';

// Cek struktur tabel admin
try {
    $stmt = $pdo->query("DESCRIBE admin");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Struktur Tabel Admin:</h2>";
    echo "<pre>";
    print_r($columns);
    echo "</pre>";
    
    // Cek data
    echo "<h2>Data Admin:</h2>";
    $stmt = $pdo->query("SELECT * FROM admin");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($data);
    echo "</pre>";
} catch(Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
