<?php
include "../config/database.php";

if(isset($_POST['tambah'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "INSERT INTO buku 
    (judul,penulis,penerbit,tahun,stok) 
    VALUES ('$judul','$penulis','$penerbit','$tahun','$stok')");
}

header("Location: ../admin/buku.php");
?>