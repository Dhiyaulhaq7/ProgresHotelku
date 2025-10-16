<!-- <?php
// register_admin.php
// Single-file: setup admin pertama (jika belum ada) AND buat admin baru (hanya admin yg bisa akses setelah ada admin)

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require_once 'config.php';
$db = new Database();

// Cek apakah sudah ada admin di DB
$existsAdmin = $db->existsAnyAdmin();

// Jika sudah ada admin, hanya izinkan akses untuk admin yang sudah login
if ($existsAdmin) {
    if (!isset($_SESSION['pengguna_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        // Tidak diizinkan: redirect ke login atau tampil pesan
        header("Location: index.php");
        exit;
    }
}

// Inisialisasi pesan
$error = '';
$success = '';

// Proses form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil input
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm  = isset($_POST['confirm']) ? $_POST['confirm'] : '';

    // Validasi dasar
    if ($username === '' || $email === '' || $password === '') {
        $error = "Harap isi semua field.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email tidak valid.";
    } elseif ($password !== $confirm) {
        $error = "Password dan konfirmasi tidak sama.";
    } else {
        // Buat admin menggunakan registerUser() — fungsi ini sudah otomatis hash password
        $created = $db->registerUser($username, $email, $password, 'admin');

        if ($created) {
            $success = "Admin berhasil dibuat.";
            // Jika ini adalah setup awal (belum ada admin sebelumnya), setelah membuat admin
            // redirect ke login supaya admin bisa masuk. Jika akses lewat admin, tetap di halaman.
            if (!$existsAdmin) {
                header("Location: index.php");
                exit;
            }
        } else {
            $error = "Gagal membuat admin. Username atau email mungkin sudah digunakan.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?= $existsAdmin ? "Buat Admin Baru" : "Setup Admin Pertama"; ?></title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <style>
        body{font-family:Arial;padding:20px;max-width:600px;margin:auto;}
        .error{color:#b00020;margin-bottom:12px;}
        .success{color:green;margin-bottom:12px;}
        label{display:block;margin-top:8px;font-weight:bold;}
        input{width:100%;padding:8px;margin-top:4px;box-sizing:border-box;}
        button{margin-top:12px;padding:10px 14px;}
        .note{margin-top:10px;color:#555;font-size:0.9em;}
        .hint{font-size:0.85em;color:#666;}
    </style>
</head>
<body>
    <h2><?= $existsAdmin ? "Buat Akun Admin Baru" : "Setup Admin Pertama"; ?></h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success"><?= htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Username</label>
        <input type="text" name="username" required autocomplete="off">

        <label>Email</label>
        <input type="email" name="email" required autocomplete="off">

        <label>Password</label>
        <input type="password" name="password" required autocomplete="new-password">

        <label>Konfirmasi Password</label>
        <input type="password" name="confirm" required autocomplete="new-password">

        <button type="submit"><?= $existsAdmin ? "Buat Admin Baru" : "Buat Admin Pertama"; ?></button>
    </form>

    <p class="note">
        <?= $existsAdmin
            ? "Hanya admin yang bisa membuat admin baru. Kembali ke <a href='dashboard_admin.php'>Dashboard Admin</a>."
            : "Ini adalah halaman setup awal. Setelah membuat admin pertama, silakan login di <a href='index.php'>halaman login</a> dan hapus atau amankan file ini jika sudah tidak diperlukan."
        ?>
    </p>

    <p class="hint">Tip: Pastikan kolom <code>password</code> di tabel <code>pengguna</code> berjenis <code>VARCHAR(255)</code>.</p>
</body>
</html> -->
