<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require_once "config.php";
require_once "phpqrcode/qrlib.php"; // Library QR code

$db = new Database();
$conn = $db->conn;

// Cek login
if (!isset($_SESSION['pengguna_id'])) {
    header("Location: index.php");
    exit;
}

$pengguna_id = $_SESSION['pengguna_id'];

// === TAMBAH RESERVASI ===
if (isset($_POST['tambah'])) {
    $kamar_id = $_POST['kamar_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];

    $cek = $conn->query("SELECT status FROM kamar WHERE id = '$kamar_id' LIMIT 1");
    $data = $cek->fetch_assoc();

    if ($data && strtolower($data['status']) == 'tersedia') {
        $sql = "INSERT INTO reservasi (pengguna_id, kamar_id, check_in, check_out)
                VALUES ('$pengguna_id', '$kamar_id', '$check_in', '$check_out')";
        if ($conn->query($sql)) {
            $reservasi_id = $conn->insert_id;
            $conn->query("UPDATE kamar SET status = 'tidak_tersedia' WHERE id = '$kamar_id'");

            if (!file_exists('qr')) mkdir('qr', 0777, true);

            $qr_text = "Reservasi ID: $reservasi_id | Pengguna ID: $pengguna_id | Kamar ID: $kamar_id | Check-in: $check_in | Check-out: $check_out";
            $qr_file = "qr/reservasi_" . $reservasi_id . ".png";
            QRcode::png($qr_text, $qr_file, QR_ECLEVEL_L, 4);

            $conn->query("UPDATE reservasi SET qr_image = '$qr_file' WHERE id = '$reservasi_id'");

            echo "<script>alert('Reservasi berhasil! QR code telah dibuat.'); window.location='reservasi.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Kamar tidak tersedia!'); window.location='reservasi.php';</script>";
        exit;
    }
}

// === HAPUS RESERVASI ===
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $result = $conn->query("SELECT kamar_id, qr_image FROM reservasi WHERE id = '$id'");
    $data = $result->fetch_assoc();

    if ($data) {
        $kamar_id = $data['kamar_id'];
        $qr_file = $data['qr_image'];

        if (!empty($qr_file) && file_exists($qr_file)) unlink($qr_file);
        $conn->query("DELETE FROM reservasi WHERE id = '$id'");
        $conn->query("UPDATE kamar SET status = 'tersedia' WHERE id = '$kamar_id'");
    }

    echo "<script>alert('Reservasi berhasil dihapus.'); window.location='reservasi.php';</script>";
    exit;
}

// === AMBIL SEMUA DATA RESERVASI ===
$query = "
SELECT r.*, p.username, k.tipe AS tipe_kamar
FROM reservasi r
JOIN pengguna p ON r.pengguna_id = p.id
JOIN kamar k ON r.kamar_id = k.id
";
$data_reservasi = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reservasi Hotel</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            margin: 0;
            background-color: #f4f6f8;
        }

        /* Navbar */
        .navbar {
            background-color: #1e88e5;
            padding: 15px 30px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar .left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar img {
            height: 35px;
            width: auto;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: 500;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            color: #333;
            border-bottom: 2px solid #1e88e5;
            padding-bottom: 5px;
        }

        form {
            margin-top: 15px;
        }

        select, input[type="date"] {
            width: 100%;
            padding: 10px;
            margin: 6px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            background-color: #1e88e5;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background-color: #1565c0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #1e88e5;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .btn-danger {
            background-color: #e53935;
            color: white;
            border: none;
            padding: 6px 10px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-danger:hover {
            background-color: #c62828;
        }

        .btn-back {
            display: inline-block;
            margin-top: 15px;
            background-color: #4caf50;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
        }

        .btn-back:hover {
            background-color: #388e3c;
        }

        /* BONUS: QR tampil lebih rapi */
        table img {
            border: 2px solid #1e88e5;
            border-radius: 10px;
            padding: 4px;
            background: #fff;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }

        /* Responsif */
        @media (max-width: 768px) {
            .container {
                width: 92%;
                padding: 20px;
            }
            .navbar {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="left">
            <img src="sigma.png" alt="Logo">
            <strong>Hotel Kita</strong>
        </div>
        <div class="right">
            <a href="dashboard.php">Home</a>
            <a href="reservasi.php">Reservasi</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>Tambah Reservasi</h2>
        <form method="POST">
            <select name="kamar_id" required>
                <option value="">Pilih Kamar</option>
                <?php
                $kamar = $conn->query("SELECT * FROM kamar WHERE status='tersedia'");
                while ($row = $kamar->fetch_assoc()) {
                    echo "<option value='{$row['id']}'>{$row['tipe']} - Rp " . number_format($row['harga'], 0, ',', '.') . "</option>";
                }
                ?>
            </select>
            <input type="date" name="check_in" required>
            <input type="date" name="check_out" required>
            <button type="submit" name="tambah">Tambah Reservasi</button>
        </form>

        <a href="dashboard.php" class="btn-back">← Kembali ke Home</a>

        <h2>Daftar Reservasi</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Tipe Kamar</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>QR Code</th>
                <th>Aksi</th>
            </tr>
            <?php if ($data_reservasi && $data_reservasi->num_rows > 0) { ?>
                <?php while ($row = $data_reservasi->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= htmlspecialchars($row['username']); ?></td>
                        <td><?= htmlspecialchars($row['tipe_kamar']); ?></td>
                        <td><?= $row['check_in']; ?></td>
                        <td><?= $row['check_out']; ?></td>
                        <td>
                            <?php 
                            if (!empty($row['qr_image']) && file_exists($row['qr_image'])) {
                                echo "<img src='{$row['qr_image']}' width='80' alt='QR Code'>";
                            } else {
                                echo "-";
                            }
                            ?>
                        </td>
                        <td>
                            <a href="?hapus=<?= $row['id']; ?>" class="btn-danger" onclick="return confirm('Membatalkan reservasi ini?')">Batal</a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr><td colspan="7">Belum ada reservasi.</td></tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
