<?php
include "../config/database.php";

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

mysqli_query($conn, "INSERT INTO users (nama,email,password,role) 
VALUES ('$nama','$email','$password','siswa')");

header("Location: ../login.php");
?>