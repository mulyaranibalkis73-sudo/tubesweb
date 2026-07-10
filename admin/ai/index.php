<?php

include "../../config/database.php";

$barang=mysqli_query($conn,"SELECT * FROM barang");

?>
<!DOCTYPE html>

<html>

<head>

<title>AI Damage Detection</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../../assets/css/dashboard.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<body>

<div class="wrapper">

<?php include "../../layout/sidebar.php"; ?>

<div class="content">

<div class="container-fluid mt-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">
<i class="fa-solid fa-robot"></i>
AI Damage Detection
</h4>

</div>

<div class="card-body">

<h2>AI Damage Detection</h2>

<form
action="hasil.php"
method="POST"
enctype="multipart/form-data">

<label>Pilih Barang</label>

<select
class="form-select mb-3"
name="barang"
required>

<?php

while($b=mysqli_fetch_array($barang)){

?>

<option value="<?= $b['id']; ?>">

<?= $b['nama_barang']; ?>

</option>

<?php } ?>

</select>

<label>Upload Foto Barang</label>

<input
type="file"
name="foto"
class="form-control mb-3"
accept=".jpg,.jpeg,.png"
id="previewImage"
required>

<div class="text-center mb-4">

<img
id="preview"
src="../../assets/img/no-image.png"
width="250"
class="img-thumbnail">

</div>

<button
class="btn btn-primary">

Analisis

</button>

</form>

</div>

</div>

</div>

</div>

<script>

document
.getElementById("previewImage")
.onchange=function(e){

const reader=new FileReader();

reader.onload=function(){

document
.getElementById("preview")
.src=reader.result;

}

reader.readAsDataURL(
e.target.files[0]
);

}

</script>

<div class="alert alert-info">

<b>AI Detection</b>

<br>

Upload foto barang untuk mengetahui tingkat kerusakan secara otomatis.

</div>

</body>

</html>