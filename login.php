<?php
include 'config.php';

if(isset($_SESSION['admin'])) {
    header("Location: admin/dashboard.php");
    exit;
}

$error = '';

if(isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if(empty($username) || empty($password)) {
        $error = "Username dan password salah!";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if($admin) {
                // Cek dengan password_hash jika ada
                if(isset($admin['password_hash']) && password_verify($password, $admin['password_hash'])) {
                    $_SESSION['admin'] = $admin;
                    header("Location: admin/dashboard.php");
                    exit;
                } 
                // Fallback ke plaintext password lama jika ada
                else if(isset($admin['password']) && $admin['password'] === $password) {
                    $_SESSION['admin'] = $admin;
                    header("Location: admin/dashboard.php");
                    exit;
                }
            }
            
            $error = "Username atau password salah!";
        } catch(PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Kedai Kopi</title>
    <style>
        body {
            background: linear-gradient(135deg, #6B4E31, #3C2F2F);
            font-family: Arial, sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            width: 350px;
            text-align: center;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #6B4E31;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
        }
        .error { color: red; margin: 10px 0; }
    </style>
</head>
<body>
<div class="login-box">
    <h2>☕ Kedai Kopi Mantap</h2>
    <h3>Login Admin</h3>
    
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">LOGIN</button>
    </form>
</div>
</body>
</html>