<?php
include "../middleware/auth.php";
include "../config/database.php";

if($_SESSION['user']['role'] != 'siswa'){
    header("Location: ../index.php");
    exit;
}

$id_user = $_SESSION['user']['id'];

// Hitung buku dipinjam & total riwayat
$dipinjam = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM transaksi WHERE user_id='$id_user' AND status='dipinjam'"));
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM transaksi WHERE user_id='$id_user'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ecf0f1;
            margin: 0;
        }
        .header {
            background: #3498db;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .container {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
        }
        .card {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            display: inline-block;
            width: 45%;
            margin-right: 5%;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .card h3 {
            color: #34495e;
        }
        .card p {
            font-size: 24px;
            font-weight: bold;
            color: #e67e22;
        }
        .menu a {
            display: inline-block;
            text-decoration: none;
            background: #1abc9c;
            color: white;
            padding: 12px 20px;
            border-radius: 5px;
            margin: 10px 5px 0 0;
            transition: 0.3s;
        }
        .menu a:hover {
            background: #16a085;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>Selamat Datang, <?= $_SESSION['user']['nama']; ?>!</h1>
</div>

<div class="container">

    <div class="card">
        <h3>Buku Dipinjam Saat Ini</h3>
        <p><?= $dipinjam['total']; ?></p>
    </div>
    <div class="card">
        <h3>Total Riwayat Peminjaman</h3>
        <p><?= $total['total']; ?></p>
    </div>

    <div class="menu">
        <a href="buku.php">📚 Lihat Buku</a>
        <a href="riwayat.php">📖 Riwayat Peminjaman</a>
        <a href="../logout.php">🚪 Logout</a>
    </div>

</div>

</body>
</html>