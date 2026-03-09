<?php
include "../middleware/auth.php";
include "../config/database.php";

$id_user = $_SESSION['user']['id'];

$data = mysqli_query($conn, "
    SELECT transaksi.*, buku.judul 
    FROM transaksi
    JOIN buku ON transaksi.buku_id = buku.id
    WHERE transaksi.user_id='$id_user'
    ORDER BY transaksi.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Peminjaman</title>
</head>
<body>

<h2>Riwayat Peminjaman</h2>
<a href="index.php">← Kembali ke Dashboard</a>
<hr>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Judul Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php 
$no = 1;
while($row = mysqli_fetch_assoc($data)) { 
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['judul']; ?></td>
    <td><?= $row['tanggal_pinjam']; ?></td>
    <td><?= $row['tanggal_kembali'] ? $row['tanggal_kembali'] : '-'; ?></td>
    <td>
        <?php if($row['status'] == 'dipinjam') { ?>
            <span style="color:red;">Dipinjam</span>
        <?php } else { ?>
            <span style="color:green;">Dikembalikan</span>
        <?php } ?>
    </td>
    <td>
        <?php if($row['status'] == 'dipinjam') { ?>
            <a href="kembali.php?id=<?= $row['id']; ?>" 
               onclick="return confirm('Yakin ingin mengembalikan buku?')">
               Kembalikan
            </a>
        <?php } else { ?>
            -
        <?php } ?>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>