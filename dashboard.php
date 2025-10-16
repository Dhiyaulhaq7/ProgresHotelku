<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Cek login
if (!isset($_SESSION['pengguna_id'])) {
    header("Location: index.php");
    exit;
}

require_once "config.php";
$db = new Database();
$conn = $db->conn;

// --- Langkah 1: Update status otomatis setiap tipe kamar ---
$tipe_kamar = ['Single', 'Double', 'Suite'];
foreach ($tipe_kamar as $tipe) {
    $result = $conn->query("SELECT COUNT(*) AS tersedia FROM kamar WHERE tipe='$tipe' AND status='Tersedia'");
    $data = $result->fetch_assoc();

    if ($data['tersedia'] == 0) {
        $conn->query("UPDATE kamar SET status='Tidak Tersedia' WHERE tipe='$tipe'");
    } else {
        $conn->query("UPDATE kamar SET status='Tersedia' WHERE tipe='$tipe'");
    }
}

// --- Langkah 2: Ambil hanya 3 tipe kamar (masing-masing 1 baris) ---
$sql = "
    SELECT k1.*
    FROM kamar k1
    INNER JOIN (
        SELECT tipe, MIN(id) AS min_id
        FROM kamar
        WHERE tipe IN ('Single', 'Double', 'Suite')
        GROUP BY tipe
    ) k2 ON k1.id = k2.min_id
    ORDER BY FIELD(k1.tipe, 'Single', 'Double', 'Suite')
";
$kamar = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        nav {
            background: #4CAF50;
            color: white;
            padding: 12px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-left img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            background: white;
        }

        .nav-left h1 {
            font-size: 18px;
            margin: 0;
            color: white;
        }

        .nav-right a {
            text-decoration: none;
            color: white;
            margin-left: 18px;
            padding: 6px 12px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .nav-right a:hover {
            background: white;
            color: #4CAF50;
        }

        main {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: #4CAF50;
            color: white;
            padding: 10px;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .status {
            font-weight: bold;
            padding: 6px 10px;
            border-radius: 6px;
        }

        .tersedia {
            color: #2e7d32;
            background: #c8e6c9;
        }

        .tidak-tersedia {
            color: #b71c1c;
            background: #ffcdd2;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 10px;
            }
            .nav-left h1 {
                font-size: 16px;
            }
            main {
                width: 92%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <nav>
        <div class="nav-left">
            <img src="sigma.png" alt="Logo">
            <h1>HotelKu</h1>
        </div>
        <div class="nav-right">
            <a href="dashboard.php">Home</a>
            <a href="reservasi.php">Reservasi</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <main>
        <h2>Daftar Kamar</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Tipe Kamar</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
            <?php 
            if ($kamar && $kamar->num_rows > 0): 
                $no = 1;
                while($row = $kamar->fetch_assoc()):
            ?>
                <tr>
                    <td><?= $no; ?></td>
                    <td><?= htmlspecialchars($row['tipe']); ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td>
                        <span class="status <?= strtolower(str_replace(' ', '-', $row['status'])); ?>">
                            <?= htmlspecialchars($row['status']); ?>
                        </span>
                    </td>
                </tr>
            <?php 
                $no++;
                endwhile; 
            else: ?>
                <tr><td colspan="4">Belum ada data kamar.</td></tr>
            <?php endif; ?>
        </table>
    </main>
</body>
</html>
