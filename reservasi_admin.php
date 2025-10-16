<?php
include 'Reservasi.php';
$reservasi = new Reservasi();

// Handle ubah status
if (isset($_POST['update_status'])) {
    $reservasi->updateStatus($_POST['id'], $_POST['status']);
    header("Location: reservasi_admin.php");
    exit;
}

// Handle edit data
if (isset($_POST['edit'])) {
    $reservasi->edit($_POST['id'], $_POST['pengguna_id'], $_POST['kamar_id'], $_POST['check_in'], $_POST['check_out'], $_POST['status']);
    header("Location: reservasi_admin.php");
    exit;
}

// Handle hapus data
if (isset($_GET['hapus'])) {
    $reservasi->hapus($_GET['hapus']);
    header("Location: reservasi_admin.php");
    exit;
}

// Ambil semua data
$data_reservasi = $reservasi->getAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Panel Admin - Reservasi Hotel</title>
</head>
<body>
    <h2>Panel Admin - Kelola Reservasi</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>ID Pengguna</th>
            <th>ID Kamar</th>
            <th>Check In</th>
            <th>Check Out</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = $data_reservasi->fetch_assoc()) { ?>
        <tr>
            <form method="POST">
                <td><?= $row['id']; ?><input type="hidden" name="id" value="<?= $row['id']; ?>"></td>
                <td><input type="text" name="pengguna_id" value="<?= $row['pengguna_id']; ?>"></td>
                <td><input type="text" name="kamar_id" value="<?= $row['kamar_id']; ?>"></td>
                <td><input type="date" name="check_in" value="<?= $row['check_in']; ?>"></td>
                <td><input type="date" name="check_out" value="<?= $row['check_out']; ?>"></td>
                <td>
                    <select name="status">
                        <option value="pending" <?= ($row['status'] == 'pending' ? 'selected' : ''); ?>>Pending</option>
                        <option value="accept" <?= ($row['status'] == 'accept' ? 'selected' : ''); ?>>Accept</option>
                        <option value="reject" <?= ($row['status'] == 'reject' ? 'selected' : ''); ?>>Reject</option>
                    </select>
                </td>
                <td>
                    <button type="submit" name="edit">Simpan</button>
                    <button type="submit" name="update_status">Update Status</button>
                    <a href="?hapus=<?= $row['id']; ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
                </td>
            </form>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
