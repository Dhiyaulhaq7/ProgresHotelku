<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once "config.php";

// Cek login admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$conn = $db->conn;
$reservasi = $conn->query("SELECT r.*, u.username, k.tipe 
                           FROM reservasi r 
                           JOIN pengguna u ON r.id_user = u.id 
                           JOIN kamar k ON r.id_kamar = k.id
                           ORDER BY r.id_reservasi DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Reservasi - Admin</title>
</head>
<body>
    <h1>Data Reservasi</h1>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nama User</th>
            <th>Tipe Kamar</th>
            <th>Tanggal</th>
            <th>QR Code</th>
        </tr>
        <?php if ($reservasi->num_rows > 0): ?>
            <?php while($row = $reservasi->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id_reservasi']; ?></td>
                <td><?= htmlspecialchars($row['username']); ?></td>
                <td><?= htmlspecialchars($row['tipe']); ?></td>
                <td><?= htmlspecialchars($row['tanggal_reservasi']); ?></td>
                <td>
                    <?php if (!empty($row['qr_code'])): ?>
                        <img src="<?= $row['qr_code']; ?>" width="100">
                    <?php else: ?>
                        (Belum dibuat)
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">Belum ada data reservasi.</td></tr>
        <?php endif; ?>
    </table>

    <br>
    <a href="dashboard.php">Kembali ke Dashboard</a>
</body>
</html>
