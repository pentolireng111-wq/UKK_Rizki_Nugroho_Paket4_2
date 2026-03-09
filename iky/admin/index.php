<?php
include "../middleware/auth.php";
include "../config/database.php";

if($_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

// Ambil data statistik
$totalBuku = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM buku"));
$totalUser = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM users WHERE role='siswa'"));
$totalPinjam = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM transaksi WHERE status='dipinjam'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Admin dashboard khusus */
        body {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 220px;
            background: #2c3e50;
            color: white;
            padding: 20px;
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            margin: 5px 0;
            border-radius: 5px;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background: #1abc9c;
        }
        .main-content {
            flex: 1;
            padding: 30px;
            background: #ecf0f1;
        }
        .card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            display: inline-block;
            width: 28%;
            margin-right: 1.5%;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .card h3 {
            margin-bottom: 10px;
            color: #34495e;
        }
        .card p {
            font-size: 24px;
            font-weight: bold;
            color: #1abc9c;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin</h2>
    <a href="index.php">🏠 Dashboard</a>
    <a href="buku.php">📚 Kelola Buku</a>
    <a href="anggota.php">👥 Kelola Anggota</a>
    <a href="transaksi.php">🔄 Transaksi</a>
    <a href="laporan.php">📊 Laporan</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<div class="main-content">
    <h1>Selamat Datang, <?= $_SESSION['user']['nama']; ?>!</h1>
    <hr>

    <div class="card">
        <h3>Total Buku</h3>
        <p><?= $totalBuku['total']; ?></p>
    </div>
    <div class="card">
        <h3>Total Anggota</h3>
        <p><?= $totalUser['total']; ?></p>
    </div>
    <div class="card">
        <h3>Sedang Dipinjam</h3>
        <p><?= $totalPinjam['total']; ?></p>
    </div>
</div>

</body>
</html>