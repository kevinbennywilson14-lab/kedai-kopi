<?php
include 'config.php';

try {
    // Check transaksi columns
    $stmt = $pdo->query("DESCRIBE transaksi");
    $transaksi_cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Transaksi columns: " . implode(", ", $transaksi_cols) . "\n";

    if (!in_array('no_transaksi', $transaksi_cols)) {
        $pdo->exec("ALTER TABLE transaksi ADD COLUMN no_transaksi VARCHAR(50) AFTER id_transaksi");
        echo "Added no_transaksi to transaksi\n";
    }

    // Check pelanggan columns
    $stmt = $pdo->query("DESCRIBE pelanggan");
    $pelanggan_cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Pelanggan columns: " . implode(", ", $pelanggan_cols) . "\n";

    if (!in_array('tanggal_daftar', $pelanggan_cols) && !in_array('created_at', $pelanggan_cols)) {
        $pdo->exec("ALTER TABLE pelanggan ADD COLUMN tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
        echo "Added tanggal_daftar to pelanggan\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
