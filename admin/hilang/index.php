<?php

include "../../config/database.php";

$data=mysqli_query($conn,"
SELECT
barang_hilang.*,
barang.nama_barang
FROM barang_hilang
JOIN barang
ON barang.id=barang_hilang.barang_id
ORDER BY created_at DESC
");

?>

<!DOCTYPE html>

<html>

<head>

<title>Barang Hilang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="/si_inventory/assets/css/dashboard.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="wrapper">

<?php include "../../layout/sidebar.php"; ?>

<div class="content">

<div class="container-fluid mt-4">

<h2>Barang Hilang</h2>

<a href="tambah.php"
class="btn btn-primary mb-3">

Tambah Laporan

</a>

<table class="table table-bordered">

<tr>

<th>No</th>

<th>Barang</th>

<th>Lokasi Terakhir</th>

<th>Tanggal</th>

<th>Status</th>

<th>Aksi</th>

</tr>

<?php

$no=1;

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama_barang']; ?></td>

<td><?= $d['lokasi_terakhir']; ?></td>

<td><?= $d['tanggal_hilang']; ?></td>

<td>

<?php

if($d['status']=="Dalam Pencarian"){

echo "<span class='badge bg-warning'>Dalam Pencarian</span>";

}elseif($d['status']=="Ditemukan"){

echo "<span class='badge bg-success'>Ditemukan</span>";

}else{

echo "<span class='badge bg-danger'>Belum Ditemukan</span>";

}

?>

</td>

<td>

<a
href="edit.php?id=<?= $d['id'];?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="hapus.php?id=<?= $d['id'];?>"
class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>
</div>

</div>

</div>

</body>

</html>