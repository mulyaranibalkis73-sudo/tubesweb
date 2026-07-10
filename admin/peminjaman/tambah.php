<?php

include "../../config/database.php";

$barang=mysqli_query($conn,"
SELECT *
FROM barang
WHERE status='Tersedia'
AND stok>0
");

if(isset($_POST['simpan'])){

$barang_id=$_POST['barang'];
$nama=trim($_POST['nama']);
$nim=trim($_POST['nim']);
$hp=trim($_POST['hp']);
$pinjam=$_POST['pinjam'];
$kembali=$_POST['kembali'];


// =======================
// VALIDASI INPUT
// =======================

if(
$barang_id=="" ||
$nama=="" ||
$nim=="" ||
$hp=="" ||
$pinjam=="" ||
$kembali==""
){

echo "<script>
alert('Semua data wajib diisi');
history.back();
</script>";
exit;

}


// =======================
// VALIDASI NIM
// =======================

if(!ctype_digit($nim)){

echo "<script>
alert('NIM hanya boleh angka');
history.back();
</script>";
exit;

}


// =======================
// VALIDASI HP
// =======================

if(!ctype_digit($hp)){

echo "<script>
alert('Nomor HP hanya boleh angka');
history.back();
</script>";
exit;

}


// =======================
// VALIDASI TANGGAL
// =======================

if($kembali<$pinjam){

echo "<script>
alert('Tanggal kembali tidak boleh sebelum tanggal pinjam');
history.back();
</script>";
exit;

}


// =======================
// CEK BARANG
// =======================

$cek=mysqli_query($conn,"
SELECT *
FROM barang
WHERE id='$barang_id'
");

$b=mysqli_fetch_assoc($cek);

if(!$b){

echo "<script>
alert('Barang tidak ditemukan');
history.back();
</script>";
exit;

}

if($b['status']!="Tersedia"){

echo "<script>
alert('Barang sedang dipinjam');
history.back();
</script>";
exit;

}


// =======================
// SIMPAN
// =======================

$query=mysqli_query($conn,"
INSERT INTO peminjaman(

barang_id,
nama_peminjam,
nim,
no_hp,
tanggal_pinjam,
tanggal_kembali

)

VALUES(

'$barang_id',
'$nama',
'$nim',
'$hp',
'$pinjam',
'$kembali'

)
");


// =======================
// UPDATE STOK
// =======================

mysqli_query($conn,"
UPDATE barang
SET stok=stok-1
WHERE id='$barang_id'
");


// =======================
// CEK STOK TERBARU
// =======================

$cekstok=mysqli_query($conn,"
SELECT stok
FROM barang
WHERE id='$barang_id'
");

$s=mysqli_fetch_assoc($cekstok);

if($s['stok']<=0){

mysqli_query($conn,"
UPDATE barang
SET status='Dipinjam'
WHERE id='$barang_id'
");

}


// =======================
// HASIL
// =======================

if($query){

echo "<script>
alert('Peminjaman berhasil');
window.location='index.php';
</script>";

}else{

echo "<script>
alert('Peminjaman gagal');
history.back();
</script>";

}

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Tambah Peminjaman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Peminjaman Barang</h2>

<form method="POST">

<select class="form-control mb-3" name="barang">

<?php

while($b=mysqli_fetch_array($barang)){

?>

<option value="<?= $b['id']; ?>">

<?= $b['nama_barang']; ?>

</option>

<?php } ?>

</select>

<input
class="form-control mb-3"
name="nama"
placeholder="Nama Peminjam"required>

<input
type="number"
class="form-control mb-3"
name="nim"
placeholder="NIM"
required>

<input
type="number"
class="form-control mb-3"
name="hp"
placeholder="08xxxxxxxxxx"
required>

<label>Tanggal Pinjam</label>

<input
type="date"
class="form-control mb-3"
name="pinjam"required>

<label>Tanggal Kembali</label>

<input
type="date"
class="form-control mb-3"
name="kembali"required>

<button
class="btn btn-primary"
name="simpan">

Simpan

</button>

</form>

</div>

</body>

</html>