<?php
include "../middleware/auth.php";
include "../config/database.php";

$data = mysqli_query($conn, "SELECT * FROM buku");
?>

<h2>Data Buku</h2>

<a href="?tambah=1">Tambah Buku</a>

<?php if(isset($_GET['tambah'])) { ?>
<form method="POST" action="../proses/buku_proses.php">
    <input type="text" name="judul" placeholder="Judul">
    <input type="text" name="penulis" placeholder="Penulis">
    <input type="text" name="penerbit" placeholder="Penerbit">
    <input type="number" name="tahun" placeholder="Tahun">
    <input type="number" name="stok" placeholder="Stok">
    <button type="submit" name="tambah">Simpan</button>
</form>
<?php } ?>

<table border="1">
<tr>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Stok</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['judul'] ?></td>
    <td><?= $row['penulis'] ?></td>
    <td><?= $row['stok'] ?></td>
</tr>
<?php } ?>
</table>