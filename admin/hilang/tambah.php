<?php

include "../../config/database.php";

$barang=mysqli_query($conn,"SELECT * FROM barang");

if(isset($_POST['simpan'])){

$barang_id=$_POST['barang'];

$lokasi=$_POST['lokasi'];

$tanggal=$_POST['tanggal'];

$status=$_POST['status'];

$ket=$_POST['keterangan'];

mysqli_query($conn,"
INSERT INTO barang_hilang(

barang_id,
lokasi_terakhir,
tanggal_hilang,
status,
keterangan

)

VALUES(

'$barang_id',
'$lokasi',
'$tanggal',
'$status',
'$ket'

)");

mysqli_query($conn,"
UPDATE barang
SET status='Hilang'
WHERE id='$barang_id'
");

header("Location:index.php");

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Tambah Barang Hilang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Tambah Laporan Barang Hilang</h2>

<form method="POST">

<select
name="barang"
class="form-control mb-3">

<?php

while($b=mysqli_fetch_array($barang)){

?>

<option value="<?= $b['id'];?>">

<?= $b['nama_barang'];?>

</option>

<?php } ?>

</select>

<input
class="form-control mb-3"
name="lokasi"
placeholder="Lokasi Terakhir">

<input
type="date"
class="form-control mb-3"
name="tanggal">

<select
class="form-control mb-3"
name="status">

<option>Dalam Pencarian</option>

<option>Belum Ditemukan</option>

<option>Ditemukan</option>

</select>

<textarea
class="form-control mb-3"
name="keterangan"
placeholder="Keterangan"></textarea>

<button
class="btn btn-primary"
name="simpan">

Simpan

</button>

</form>

</div>

</body>

</html>