<?php
include "../middleware/auth.php";
include "../config/database.php";

$data = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0");
?>

<h2>Daftar Buku</h2>

<table border="1">
<tr>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['judul'] ?></td>
    <td><?= $row['penulis'] ?></td>
    <td>
        <a href="pinjam.php?id=<?= $row['id'] ?>">Pinjam</a>
    </td>
</tr>
<?php } ?>
</table>