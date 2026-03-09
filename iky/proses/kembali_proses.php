<?php
session_start();
include "../config/database.php";

// Cek login
if(!isset($_SESSION['user'])){
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['user']['id'];
$id_transaksi = $_GET['id'] ?? null;

if(!$id_transaksi){
    header("Location: ../user/riwayat.php");
    exit;
}

// Ambil data transaksi
$transaksi = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM transaksi 
     WHERE id='$id_transaksi' 
     AND user_id='$id_user' 
     AND status='dipinjam'"
));

if(!$transaksi){
    die("Transaksi tidak ditemukan atau sudah dikembalikan.");
}

// Update transaksi
mysqli_query($conn,
    "UPDATE transaksi 
     SET status='dikembalikan', tanggal_kembali=CURDATE() 
     WHERE id='$id_transaksi'"
);

// Tambah stok buku
mysqli_query($conn,
    "UPDATE buku 
     SET stok = stok + 1 
     WHERE id='".$transaksi['buku_id']."'"
);

header("Location: ../user/riwayat.php");
exit;
?>