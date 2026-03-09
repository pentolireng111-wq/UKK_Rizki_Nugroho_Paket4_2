<?php
session_start();
include "../config/database.php";

// Cek login
if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['user']['id'];
$id_buku = $_GET['id'] ?? null;

if(!$id_buku){
    header("Location: ../user/buku.php");
    exit;
}

// Cek stok buku
$buku = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM buku WHERE id='$id_buku'"
));

if(!$buku){
    die("Buku tidak ditemukan.");
}

if($buku['stok'] <= 0){
    die("Stok buku habis.");
}

// Cek apakah user masih punya pinjaman buku yang sama
$cek = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM transaksi 
     WHERE user_id='$id_user' 
     AND buku_id='$id_buku' 
     AND status='dipinjam'"
));

if($cek){
    die("Anda masih meminjam buku ini.");
}

// Simpan transaksi
mysqli_query($conn,
    "INSERT INTO transaksi (user_id, buku_id, tanggal_pinjam, status)
     VALUES ('$id_user','$id_buku',CURDATE(),'dipinjam')"
);

// Kurangi stok
mysqli_query($conn,
    "UPDATE buku SET stok = stok - 1 WHERE id='$id_buku'"
);

header("Location: ../user/riwayat.php");
exit;
?>