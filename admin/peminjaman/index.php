<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../../auth/login.php");
    exit;
}

include "../../config/database.php";

$data=mysqli_query($conn,"

SELECT

peminjaman.*,

barang.nama_barang

FROM peminjaman

JOIN barang

ON peminjaman.barang_id=barang.id

ORDER BY id DESC

");

?>

<!DOCTYPE html>

<html>

<head>

<title>Peminjaman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../../assets/css/dashboard.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="wrapper">

    <?php include "../../layout/sidebar.php"; ?>

    <div class="content">

        <div class="container-fluid mt-5">

<h2>Data Peminjaman</h2>

<a href="tambah.php" class="btn btn-primary mb-3">

Tambah Peminjaman

</a>

<table class="table table-bordered">

<tr>

<th>No</th>

<th>Barang</th>

<th>Peminjam</th>

<th>NIM</th>

<th>No HP</th>

<th>Tgl Pinjam</th>

<th>Tgl Kembali</th>

<th>Status</th>

<th>Aksi</th>

</tr>

<?php

$no=1;

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['nama_barang'] ?></td>

<td><?= $d['nama_peminjam'] ?></td>

<td><?= $d['nim'] ?></td>

<td><?= $d['no_hp'] ?></td>

<td><?= $d['tanggal_pinjam'] ?></td>

<td><?= $d['tanggal_kembali'] ?></td>

<td>

<?php

if($d['status']=="Dipinjam"){

echo "<span class='badge bg-warning'>Dipinjam</span>";

}else{

echo "<span class='badge bg-success'>Dikembalikan</span>";

}

?>

</td>

<td>

<?php

if($d['status']=="Dipinjam"){

?>

<a
href="kembali.php?id=<?= $d['id']; ?>"
class="btn btn-success btn-sm"
onclick="return confirm('Apakah barang ini sudah benar-benar dikembalikan?')">

Kembalikan

</a>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>
        </div> <!-- container-fluid -->

    </div> <!-- content -->

</div> <!-- wrapper -->

</body>

</html>