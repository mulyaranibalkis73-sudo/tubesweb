<?php

session_start();

include "../../config/database.php";

$total=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM barang"));

$dipinjam=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM barang WHERE status='Dipinjam'"));

$tersedia=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM barang WHERE status='Tersedia'"));

$hilang=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM barang WHERE status='Hilang'"));

?>
<!DOCTYPE html>

<html>

<head>

<title>Monitoring</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../../assets/css/dashboard.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="wrapper">

<?php include "../../layout/sidebar.php"; ?>

<div class="content">

<div class="container-fluid mt-5">

<h2 class="mb-4">

Monitoring Inventaris

</h2>

<div class="row">

<div class="col-md-3">

<div class="card text-center shadow">

<div class="card-body">

<i class="fa-solid fa-box fa-2x text-primary"></i>

<h5 class="mt-3">Total Barang</h5>

<h2><?= $total['total']; ?></h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card text-center shadow">

<div class="card-body">

<i class="fa-solid fa-handshake fa-2x text-warning"></i>

<h5 class="mt-3">Dipinjam</h5>

<h2><?= $dipinjam['total']; ?></h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card text-center shadow">

<div class="card-body">

<i class="fa-solid fa-check fa-2x text-success"></i>

<h5 class="mt-3">Tersedia</h5>

<h2><?= $tersedia['total']; ?></h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card text-center shadow">

<div class="card-body">

<i class="fa-solid fa-circle-xmark fa-2x text-danger"></i>

<h5 class="mt-3">Hilang</h5>

<h2><?= $hilang['total']; ?></h2>

</div>

</div>

</div>

</div>
<?php

$telat=mysqli_query($conn,"

SELECT

barang.nama_barang,

peminjaman.nama_peminjam,

tanggal_kembali

FROM peminjaman

JOIN barang

ON barang.id=peminjaman.barang_id

WHERE

peminjaman.status='Dipinjam'

AND

peminjaman.tanggal_kembali<CURDATE()

");

?>

<div class="card shadow mt-4">

<div class="card-header bg-danger text-white">

Barang Terlambat Dikembalikan

</div>

<div class="card-body">

<table class="table">

<tr>

<th>Barang</th>

<th>Peminjam</th>

<th>Batas Pengembalian</th>

</tr>

<?php while($d=mysqli_fetch_array($telat)){ ?>

<tr>

<td><?= $d['nama_barang']; ?></td>

<td><?= $d['nama_peminjam']; ?></td>

<td><?= $d['tanggal_kembali']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</div>
<?php

$aktivitas=mysqli_query($conn,"

SELECT

barang.nama_barang,

peminjaman.*

FROM peminjaman

JOIN barang

ON barang.id=peminjaman.barang_id

ORDER BY peminjaman.created_at DESC

LIMIT 10

");

?>
<div class="card mt-4 shadow">

<div class="card-header">

Riwayat Aktivitas

</div>

<div class="card-body">

<table class="table">

<tr>

<th>Barang</th>

<th>Peminjam</th>

<th>Status</th>

</tr>

<?php

while($a=mysqli_fetch_array($aktivitas)){

?>

<tr>

<td><?= $a['nama_barang']; ?></td>

<td><?= $a['nama_peminjam']; ?></td>

<td>

<?php

if($a['status']=="Dipinjam"){

echo "<span class='badge bg-warning'>Dipinjam</span>";

}else{

echo "<span class='badge bg-success'>Sudah Kembali</span>";

}

?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>
<div class="card mt-4 shadow">

<div class="card-header">

Grafik Monitoring

</div>

<div class="card-body">

<div style="height:300px;background:#f2f2f2;border-radius:15px;display:flex;align-items:center;justify-content:center;">

Grafik akan ditampilkan di sini

</div>

</div>

</div>

</body>

</html>