<?php
include "../../config/database.php";

if(isset($_POST['simpan'])){

$kode=trim($_POST['kode']);
$nama=trim($_POST['nama']);
$kategori=trim($_POST['kategori']);
$kondisi=$_POST['kondisi'];
$status=$_POST['status'];
$stok=$_POST['stok'];
$lokasi=trim($_POST['lokasi']);


// ======================
// VALIDASI INPUT
// ======================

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


// ======================
// VALIDASI STOK
// ======================

if($stok<=0){

echo "<script>
alert('Stok harus lebih dari 0');
history.back();
</script>";
exit;

}


// ======================
// CEK KODE BARANG
// ======================

$cek=mysqli_query($conn,"
SELECT *
FROM barang
WHERE kode_barang='$kode'
");

if(mysqli_num_rows($cek)>0){

echo "<script>
alert('Kode barang sudah digunakan');
history.back();
</script>";
exit;

}


// ======================
// VALIDASI GAMBAR
// ======================

if($_FILES['gambar']['name']==""){

echo "<script>
alert('Silakan upload gambar');
history.back();
</script>";
exit;

}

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


// ======================
// UPLOAD
// ======================

move_uploaded_file(
$tmp,
"../../uploads/".$gambar
);


// ======================
// SIMPAN
// ======================

$simpan=mysqli_query($conn,"

INSERT INTO barang(

kode_barang,
nama_barang,
kategori,
kondisi,
status,
stok,
lokasi,
gambar

)

VALUES(

'$kode',
'$nama',
'$kategori',
'$kondisi',
'$status',
'$stok',
'$lokasi',
'$gambar'

)

");


if($simpan){

echo "<script>

alert('Data berhasil ditambahkan');

window.location='index.php';

</script>";

}else{

echo "<script>

alert('Data gagal disimpan');

history.back();

</script>";

}

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Tambah Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h3>Tambah Barang</h3>

<form method="POST" enctype="multipart/form-data">

<input class="form-control mb-3" name="kode" placeholder="Kode Barang"required>

<input class="form-control mb-3" name="nama" placeholder="Nama Barang"required>

<input class="form-control mb-3" name="kategori" placeholder="Kategori"required>

<select class="form-control mb-3" name="kondisi">

<option>Baik</option>

<option>Rusak Ringan</option>

<option>Rusak Berat</option>

</select>

<select class="form-control mb-3" name="status">

<option>Tersedia</option>

<option>Dipinjam</option>

<option>Hilang</option>

</select>

<input
type="number"
class="form-control mb-3"
name="stok"
min="1"
required>

<input class="form-control mb-3" name="lokasi" placeholder="Lokasi"required>

<input class="form-control mb-3" type="file" name="gambar"required>

<button class="btn btn-success" name="simpan"required>

Simpan

</button>

</form>

</div>

</body>

</html>