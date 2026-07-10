<?php
session_start();
include "../../config/database.php";
$barang = $_POST['barang'];

if(empty($barang)){
    echo "<script>
    alert('Pilih barang terlebih dahulu!');
    window.location='index.php';
    </script>";
    exit;
}

if($_FILES['foto']['name']==""){
    echo "<script>
    alert('Silakan upload foto barang!');
    window.location='index.php';
    </script>";
    exit;
}

$foto = $_FILES['foto']['name'];
$tmp  = $_FILES['foto']['tmp_name'];
$size = $_FILES['foto']['size'];

$ekstensi = strtolower(pathinfo($foto, PATHINFO_EXTENSION));

$allowed = ['jpg','jpeg','png'];

if(!in_array($ekstensi,$allowed)){
    echo "<script>
    alert('Format gambar harus JPG, JPEG atau PNG!');
    window.location='index.php';
    </script>";
    exit;
}

if($size > 2*1024*1024){
    echo "<script>
    alert('Ukuran gambar maksimal 2 MB!');
    window.location='index.php';
    </script>";
    exit;
}

$fotoBaru = time()."_".$foto;

if(!move_uploaded_file($tmp,"../../uploads/".$fotoBaru)){
    echo "<script>
    alert('Upload gambar gagal!');
    window.location='index.php';
    </script>";
    exit;
}
/*
SIMULASI AI
*/

$persentase = rand(10,95);

if($persentase<=30){

    $kategori="Baik";
    $kondisi="Baik";

}elseif($persentase<=70){

    $kategori="Rusak Ringan";
    $kondisi="Rusak Ringan";

}else{

    $kategori="Rusak Berat";
    $kondisi="Rusak Berat";

}

/*
Update kondisi barang
*/

$update = mysqli_query($conn,"
UPDATE barang
SET kondisi='$kondisi'
WHERE id='$barang'
");

if(!$update){
    die("Update barang gagal : ".mysqli_error($conn));
}

/*
Simpan riwayat AI
*/

/*
Simpan riwayat AI
*/

$simpan = mysqli_query($conn,"
INSERT INTO ai_detection
(
    barang_id,
    foto,
    persentase,
    kategori
)
VALUES
(
    '$barang',
    '$fotoBaru',
    '$persentase',
    '$kategori'
)
");

if(!$simpan){
    die("Penyimpanan riwayat gagal : ".mysqli_error($conn));
}

$data=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT nama_barang
FROM barang
WHERE id='$barang'
"));

?>

<!DOCTYPE html>
<html>

<head>

<title>Hasil AI</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../../assets/css/dashboard.css">

</head>

<body>

<div class="wrapper">

<?php include "../../layout/sidebar.php"; ?>

<div class="content">

<div class="topbar">

    <h3>Data Peminjaman</h3>

    <div class="user">

        <i class="fa-solid fa-user-circle"></i>

        <?= $_SESSION['nama']; ?>

    </div>

</div>

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>Hasil AI Detection</h3>

</div>

<div class="card-body">

<h4><?= $data['nama_barang']; ?></h4>

<br>

<img
src="../../uploads/<?= $fotoBaru; ?>"
width="300"
class="img-thumbnail">

<br><br>

<h5>

Kerusakan :

<b><?= $persentase; ?>%</b>

</h5>

<div class="progress">

<div
class="progress-bar bg-danger"
style="width:<?= $persentase; ?>%">

<?= $persentase; ?>%

</div>

</div>

<br>

<h4>

Status :

<span class="badge bg-warning">

<?= $kategori; ?>

</span>

</h4>

<br>

<a
href="index.php"
class="btn btn-primary">

Deteksi Lagi

</a>

<a
href="riwayat.php"
class="btn btn-success">

Riwayat AI

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>