<?php
include "../middleware/auth.php";
include "../config/database.php";

if($_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

// Hapus
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    mysqli_query($conn,"DELETE FROM users WHERE id='$id' AND role='siswa'");
    header("Location: anggota.php");
}

$data = mysqli_query($conn,"SELECT * FROM users WHERE role='siswa'");
?>

<h2>Data Anggota</h2>
<a href="index.php">Kembali</a>
<hr>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['email']; ?></td>
    <td>
        <a href="?hapus=<?= $row['id']; ?>" 
           onclick="return confirm('Yakin hapus anggota?')">
           Hapus
        </a>
    </td>
</tr>
<?php } ?>
</table>