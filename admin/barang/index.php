<?php
session_start();

include "../../config/database.php";

$cari="";

$limit = 5;

$halaman = isset($_GET['halaman']) ? $_GET['halaman'] : 1;

$mulai = ($halaman-1) * $limit;

$cari="";

if(isset($_GET['cari'])){

$cari=$_GET['cari'];

$total=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as total
FROM barang
WHERE nama_barang LIKE '%$cari%'
OR kategori LIKE '%$cari%'
"));

$data=mysqli_query($conn,"
SELECT *
FROM barang
WHERE nama_barang LIKE '%$cari%'
OR kategori LIKE '%$cari%'
LIMIT $mulai,$limit
");

}else{

$total=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as total
FROM barang
"));

$data=mysqli_query($conn,"
SELECT *
FROM barang
LIMIT $mulai,$limit
");

}

$totalHalaman=ceil($total['total']/$limit);
?>

<!DOCTYPE html>
<html>

<head>

<title>Inventaris</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../../assets/css/dashboard.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="wrapper">

<?php include "../../layout/sidebar.php"; ?>
<div class="content">

<div class="topbar">

<h3>Data Inventaris</h3>

<div class="user">

<i class="fa-solid fa-user-circle"></i>

<?= $_SESSION['nama']; ?>

</div>

</div>

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>Data Inventaris</h4>

</div>

<div class="card-body">

<form method="GET" class="mb-3">

<div class="row">

<div class="col-md-8">

<input
type="text"
name="cari"
class="form-control"
placeholder="🔍 Cari nama barang atau kategori..."
value="<?= $cari; ?>">

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100">

<i class="fa-solid fa-magnifying-glass"></i>

Cari

</button>

</div>

<div class="col-md-2">

<a
href="index.php"
class="btn btn-secondary w-100">

<i class="fa-solid fa-rotate"></i>

Refresh

</a>

</div>

</div>

</form>
<a href="tambah.php" class="btn btn-success mb-3">

<i class="fa-solid fa-plus"></i>

Tambah Barang

</a>
<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<tr>

<th>No</th>

<th>Foto</th>

<th>Kode</th>

<th>Nama</th>

<th>Kategori</th>

<th>Kondisi</th>

<th>Status</th>

<th>Stok</th>

<th>Aksi</th>

</tr>

<?php

$no=$mulai+1;

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td>
<?php

if($d['gambar']==""){

?>

<img
src="../../assets/img/no-image.png"
width="70"
class="rounded">

<?php

}else{

?>

<img
src="../../uploads/<?= $d['gambar']; ?>"
width="70"
class="rounded">

<?php } ?>

</td>

<td><?= $d['kode_barang'] ?></td>

<td><?= $d['nama_barang'] ?></td>

<td><?= $d['kategori'] ?></td>

<td>

<?php

if($d['kondisi']=="Baik"){

echo "<span class='badge bg-success'>Baik</span>";

}elseif($d['kondisi']=="Rusak Ringan"){

echo "<span class='badge bg-warning text-dark'>Rusak Ringan</span>";

}else{

echo "<span class='badge bg-danger'>Rusak Berat</span>";

}

?>

</td>

<td>

<?php

if($d['status']=="Tersedia"){

echo "<span class='badge bg-success'>Tersedia</span>";

}elseif($d['status']=="Dipinjam"){

echo "<span class='badge bg-warning text-dark'>Dipinjam</span>";

}else{

echo "<span class='badge bg-danger'>Hilang</span>";

}

?>

</td>

<td><?= $d['stok'] ?></td>

<td>

<a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">

<i class="fa-solid fa-pen"></i>

Edit

</a>

<a href="hapus.php?id=<?= $d['id'] ?>"

class="btn btn-danger btn-sm"

onclick="return confirm('Hapus Data?')">

<i class="fa-solid fa-trash"></i>

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

<nav class="mt-3">
<ul class="pagination justify-content-center">

<?php
for($i=1;$i<=$totalHalaman;$i++){
?>

<li class="page-item <?=($i==$halaman)?'active':'';?>">

<a class="page-link"

href="?halaman=<?=$i?>&cari=<?=$cari?>">
<?=$i?>

</a>

</li>

<?php } ?>

</ul>
</nav>

</div>

</div>

</div>

</div>

<footer class="text-center mt-4 text-muted">

© 2026 SI-Inventory - HMJ Sistem Informasi

</footer>

</div>

</body>

</html>