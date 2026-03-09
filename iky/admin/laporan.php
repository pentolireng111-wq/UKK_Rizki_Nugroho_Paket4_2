<?php
include "../middleware/auth.php";
include "../config/database.php";

if($_SESSION['user']['role'] != 'admin'){
    header("Location: ../index.php");
    exit;
}

$where = "";
if(isset($_GET['dari']) && isset($_GET['sampai'])){
    $dari = $_GET['dari'];
    $sampai = $_GET['sampai'];
    $where = "WHERE tanggal_pinjam BETWEEN '$dari' AND '$sampai'";
}

$data = mysqli_query($conn,"
    SELECT transaksi.*, users.nama, buku.judul
    FROM transaksi
    JOIN users ON transaksi.user_id = users.id
    JOIN buku ON transaksi.buku_id = buku.id
    $where
    ORDER BY transaksi.id DESC
");
?>

<h2>Laporan Transaksi</h2>
<a href="index.php">Kembali</a>
<hr>

<form method="GET">
    Dari: <input type="date" name="dari" required>
    Sampai: <input type="date" name="sampai" required>
    <button type="submit">Filter</button>
</form>

<br>

<table border="1" cellpadding="8">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Judul Buku</th>
    <th>Tgl Pinjam</th>
    <th>Status</th>
</tr>

<?php $no=1; while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['judul']; ?></td>
    <td><?= $row['tanggal_pinjam']; ?></td>
    <td><?= $row['status']; ?></td>
</tr>
<?php } ?>
</table>