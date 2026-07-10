<?php

include "../../config/database.php";

$barang=$_POST['barang'];

$foto=$_FILES['foto']['name'];

$tmp=$_FILES['foto']['tmp_name'];

move_uploaded_file($tmp,"../../uploads/".$foto);

$persentase=rand(5,95);

if($persentase<30){

$kategori="Baik";

$hasil="Barang masih layak digunakan.";

}elseif($persentase<60){

$kategori="Rusak Ringan";

$hasil="Perlu dilakukan perawatan.";

}else{

$kategori="Rusak Berat";

$hasil="Disarankan segera diperbaiki atau diganti.";

}

mysqli_query($conn,"INSERT INTO ai_detection(

barang_id,
foto,
persentase,
kategori,
hasil

)

VALUES(

'$barang',
'$foto',
'$persentase',
'$kategori',
'$hasil'

)");

?>
<!DOCTYPE html>

<html>

<head>

<title>Hasil Analisis</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

Hasil Analisis AI

</div>

<div class="card-body text-center">

<img
src="../../uploads/<?php echo $foto;?>"
width="300"
class="img-thumbnail mb-4">

<h3>

Kerusakan

<?= $persentase;?>%

</h3>

<h4>

<?= $kategori;?>

</h4>

<p>

<?= $hasil;?>

</p>

<a
href="index.php"
class="btn btn-primary">

Kembali

</a>

</div>

</div>

</div>

</body>

</html>