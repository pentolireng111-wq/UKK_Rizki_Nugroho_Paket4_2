<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Perpustakaan</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
            background-color: #f4f4f4;
            padding-top: 100px;
        }
        .container {
            background: white;
            width: 400px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #ccc;
        }
        a {
            display: inline-block;
            margin: 10px;
            padding: 10px 20px;
            text-decoration: none;
            background: #007bff;
            color: white;
            border-radius: 5px;
        }
        a:hover {
            background: #0056b3;
        }
        .logout {
            background: red;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>📚 Sistem Informasi Perpustakaan</h2>
    <hr>

    <?php if(isset($_SESSION['user'])): ?>
        <p>Selamat datang, <b><?= $_SESSION['user']['nama']; ?></b></p>

        <?php if($_SESSION['user']['role'] == 'admin'): ?>
            <a href="admin/index.php">Masuk ke Dashboard Admin</a>
        <?php else: ?>
            <a href="user/index.php">Masuk ke Dashboard Siswa</a>
        <?php endif; ?>

        <br>
        <a href="logout.php" class="logout">Logout</a>

    <?php else: ?>
        <p>Silakan login atau daftar terlebih dahulu</p>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php endif; ?>

</div>

</body>
</html>