<?php
include "../../config/database.php";

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM barang WHERE id='$id'");
$d=mysqli_fetch_array($data);

if(isset($_POST['update'])){

$kode=trim($_POST['kode']);
$nama=trim($_POST['nama']);
$kategori=trim($_POST['kategori']);
$kondisi=$_POST['kondisi'];
$status=$_POST['status'];
$stok=$_POST['stok'];
$lokasi=trim($_POST['lokasi']);


// =======================
// VALIDASI INPUT
// =======================

if(
$kode=="" ||
$nama=="" ||
$kategori=="" ||
$stok=="" ||
$lokasi==""
){

echo "<script>
alert('Semua data wajib diisi');
history.back();
</script>";
exit;

}


// =======================
// VALIDASI STOK
// =======================

if($stok<=0){

echo "<script>
alert('Stok harus lebih dari 0');
history.back();
</script>";
exit;

}


// =======================
// CEK DUPLIKAT KODE
// =======================

$cek=mysqli_query($conn,"
SELECT *
FROM barang
WHERE kode_barang='$kode'
AND id!='$id'
");

if(mysqli_num_rows($cek)>0){

echo "<script>
alert('Kode barang sudah digunakan');
history.back();
</script>";
exit;

}



// =======================
// JIKA UPLOAD GAMBAR BARU
// =======================

if($_FILES['gambar']['name']!=""){

$gambar=$_FILES['gambar']['name'];
$tmp=$_FILES['gambar']['tmp_name'];
$size=$_FILES['gambar']['size'];

$ext=strtolower(pathinfo($gambar,PATHINFO_EXTENSION));

$boleh=array("jpg","jpeg","png");

if(!in_array($ext,$boleh)){

echo "<script>
alert('Format gambar harus JPG, JPEG atau PNG');
history.back();
</script>";
exit;

}

if($size>2097152){

echo "<script>
alert('Ukuran gambar maksimal 2 MB');
history.back();
</script>";
exit;

}

move_uploaded_file(
$tmp,
"../../uploads/".$gambar
);

$query=mysqli_query($conn,"
UPDATE barang SET

kode_barang='$kode',
nama_barang='$nama',
kategori='$kategori',
kondisi='$kondisi',
status='$status',
stok='$stok',
lokasi='$lokasi',
gambar='$gambar'

WHERE id='$id'
");

}else{

$query=mysqli_query($conn,"
UPDATE barang SET

kode_barang='$kode',
nama_barang='$nama',
kategori='$kategori',
kondisi='$kondisi',
status='$status',
stok='$stok',
lokasi='$lokasi'

WHERE id='$id'
");

}


// =======================
// HASIL
// =======================

if($query){

echo "<script>

alert('Data berhasil diperbarui');

window.location='index.php';

</script>";

}else{

echo "<script>

alert('Data gagal diperbarui');

history.back();

</script>";

}

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Edit Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Barang</h2>

<form method="POST" enctype="multipart/form-data">

<input class="form-control mb-3" name="kode" value="<?= $d['kode_barang']; ?>"required>

<input class="form-control mb-3" name="nama" value="<?= $d['nama_barang']; ?>"required>

<input class="form-control mb-3" name="kategori" value="<?= $d['kategori']; ?>"required>

<select class="form-control mb-3" name="kondisi">

<option <?=($d['kondisi']=="Baik")?"selected":"";?>>
Baik
</option>

<option <?=($d['kondisi']=="Rusak Ringan")?"selected":"";?>>
Rusak Ringan
</option>

<option <?=($d['kondisi']=="Rusak Berat")?"selected":"";?>>
Rusak Berat
</option>

</select>

<select class="form-control mb-3" name="status">

<option <?=($d['status']=="Tersedia")?"selected":"";?>>
Tersedia
</option>

<option <?=($d['status']=="Dipinjam")?"selected":"";?>>
Dipinjam
</option>

<option <?=($d['status']=="Hilang")?"selected":"";?>>
Hilang
</option>

</select>

<input
type="number"
class="form-control mb-3"
name="stok"
value="<?= $d['stok']; ?>"
min="1"
required>

<input class="form-control mb-3" name="lokasi" value="<?= $d['lokasi']; ?>"required>

<label class="form-label fw-bold">
Foto Saat Ini
</label>

<br>

<img
src="../../uploads/<?= $d['gambar']; ?>"
width="170"
class="img-thumbnail mb-3">

<input class="form-control mb-3" type="file" name="gambar"required>

<button class="btn btn-success" name="update">

Update

</button>

<a href="index.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</body>

</html>