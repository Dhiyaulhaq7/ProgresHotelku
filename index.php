<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once "config.php";

// buat koneksi lewat class Database
$db = new Database();

// kalau sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['pengguna_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: dashboard_admin.php");
        exit;
    } else {
        header("Location: dashboard.php");
        exit;
    }
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // ambil data pengguna dari database
    $stmt = $db->conn->prepare("SELECT id, username, password, role FROM pengguna WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        $hash = $user['password'];

        // --- 1️⃣ cek hash normal (user biasa)
        if (password_verify($password, $hash)) {
            $_SESSION['pengguna_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: dashboard_admin.php");
            } else {
                header("Location: dashboard.php");
            }
            exit;
        }

        // --- 2️⃣ fallback: admin belum di-hash ---
        if ($password === $hash && $user['role'] === 'admin') {
            // hash password admin & update ke DB biar aman
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            $update = $db->conn->prepare("UPDATE pengguna SET password = ? WHERE id = ?");
            $update->bind_param("si", $new_hash, $user['id']);
            $update->execute();
            $update->close();

            // login sukses
            $_SESSION['pengguna_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard_admin.php");
            exit;
        }

        // --- 3️⃣ kalau semua gagal
        $error = "❌ Password salah!";
    } else {
        $error = "❌ Username tidak ditemukan!";
    }

    $stmt->close();
}

$db->conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Reservasi Hotel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 6px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            background: #4CAF50;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background: #45a049;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
        .register {
            text-align: center;
            margin-top: 10px;
        }
        .register a {
            text-decoration: none;
            color: #007bff;
        }
        .register a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Masuk</button>
    </form>
    <div class="register">
        <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</div>
</body>
</html>
