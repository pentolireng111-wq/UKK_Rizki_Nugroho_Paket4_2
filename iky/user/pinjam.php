<?php
include "../middleware/auth.php";
include "../config/database.php";

$id_buku = $_GET['id'];
$id_user = $_SESSION['user']['id'];

mysqli_query($conn, "INSERT INTO transaksi 
(user_id,buku_id,tanggal_pinjam) 
VALUES ('$id_user','$id_buku',CURDATE())");

mysqli_query($conn, "UPDATE buku SET stok = stok - 1 WHERE id='$id_buku'");

header("Location: riwayat.php");
?>