<?php
require 'config.php';

function column_exists($pdo, $table, $column) {
    $stmt = $pdo->prepare("SHOW COLUMNS FROM `$table` LIKE ?");
    $stmt->execute([$column]);
    return (bool) $stmt->fetch();
}

$result = [];
try {
    // Cek koneksi
    $result['db'] = 'connected';

    // Cek apakah tabel admin punya kolom password_hash
    $has_hash = column_exists($pdo, 'admin', 'password_hash');
    $result['has_password_hash'] = $has_hash ? 'yes' : 'no';

    // Siapkan data admin default
    $username = 'admin';
    $plain = 'admin123';
    $hash = password_hash($plain, PASSWORD_DEFAULT);

    // Jika kolom password_hash belum ada, coba tambahkan
    if(!$has_hash) {
        try {
            $pdo->exec("ALTER TABLE admin ADD COLUMN password_hash VARCHAR(255) DEFAULT NULL");
            $has_hash = true;
            $result['alter'] = 'added_password_hash_column';
            $result['has_password_hash'] = 'yes';
        } catch (PDOException $e) {
            $result['alter_error'] = $e->getMessage();
            // lanjutkan — masih bisa fallback ke kolom password
        }
    }

    // Lihat apakah sudah ada admin
    $stmt = $pdo->query("SELECT COUNT(*) AS c FROM admin");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $count = intval($row['c'] ?? 0);

    if($count === 0) {
        if($has_hash) {
            $stmt = $pdo->prepare("INSERT INTO admin (username, password_hash, nama) VALUES (?, ?, ?)");
            $stmt->execute([$username, $hash, 'Administrator']);
            $result['action'] = 'inserted_password_hash';
        } else {
            $stmt = $pdo->prepare("INSERT INTO admin (username, password, nama) VALUES (?, ?, ?)");
            $stmt->execute([$username, $plain, 'Administrator']);
            $result['action'] = 'inserted_plain_password';
        }
    } else {
        // Jika kolom hash tersedia, migrasikan semua password plaintext yang ada
        if($has_hash) {
            $migrated = 0;
            $rows = $pdo->query("SELECT id_admin, password FROM admin WHERE password IS NOT NULL AND (password_hash IS NULL OR password_hash='')")->fetchAll(PDO::FETCH_ASSOC);
            $upd = $pdo->prepare("UPDATE admin SET password_hash = ? WHERE id_admin = ?");
            foreach($rows as $r) {
                if(!empty($r['password'])) {
                    $h = password_hash($r['password'], PASSWORD_DEFAULT);
                    $upd->execute([$h, $r['id_admin']]);
                    $migrated++;
                }
            }
            $result['migrated_plain_count'] = $migrated;

            // Reset first admin's password to known credential for recovery
            $stmt = $pdo->prepare("UPDATE admin SET password_hash = ? WHERE id_admin = (
                SELECT id_admin FROM (SELECT id_admin FROM admin LIMIT 1) AS t
            )");
            $stmt->execute([$hash]);
            $result['action'] = 'updated_password_hash_and_migrated';
        } else {
            // Jika tidak ada kolom hash, set ulang password plaintext untuk baris pertama
            $stmt = $pdo->prepare("UPDATE admin SET password = ? WHERE id_admin = (
                SELECT id_admin FROM (SELECT id_admin FROM admin LIMIT 1) AS t
            )");
            $stmt->execute([$plain]);
            $result['action'] = 'updated_plain_password';
        }
    }

    $result['username'] = $username;
    $result['password_plain'] = $plain;
    $result['password_hash_sample'] = $hash;

} catch (PDOException $e) {
    $result['error'] = $e->getMessage();
}

// Tampilkan hasil sederhana
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Debug Fix - Kedai Kopi</title>
    <style>body{font-family:Arial,Helvetica,sans-serif;padding:20px}</style>
<head>
<body>
<h1>Debug Fix</h1>
<ul>
<?php foreach($result as $k=>$v): ?>
    <li><strong><?php echo htmlspecialchars($k); ?>:</strong> <?php echo htmlspecialchars((string)$v); ?></li>
<?php endforeach; ?>
</ul>
<p>Gunakan halaman ini untuk mereset password admin aman. Setelah berhasil, coba login dengan username: <strong>admin</strong> dan password: <strong>admin123</strong>.</p>
</body>
</html>
