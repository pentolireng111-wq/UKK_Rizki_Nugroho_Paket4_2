<?php
include "../middleware/auth.php";
include "../config/database.php";

$id = $_GET['id'];

mysqli_query($conn, "UPDATE transaksi 
SET status='dikembalikan', tanggal_kembali=CURDATE()
WHERE id='$id'");

$buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT buku_id FROM transaksi WHERE id='$id'"));

mysqli_query($conn, "UPDATE buku SET stok = stok + 1 WHERE id='".$buku['buku_id']."'");

header("Location: riwayat.php");
?>