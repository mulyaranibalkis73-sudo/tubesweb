<?php
include "../../config/database.php";

$data=mysqli_query($conn,"
SELECT
ai_detection.*,
barang.nama_barang
FROM ai_detection
JOIN barang
ON barang.id=ai_detection.barang_id
ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Riwayat AI</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>Riwayat AI Detection</h2>

<table class="table table-bordered">

<tr>

<th>No</th>

<th>Barang</th>

<th>Foto</th>

<th>Kerusakan</th>

<th>Kategori</th>

<th>Tanggal</th>

</tr>

<?php
$no=1;
while($d=mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama_barang']; ?></td>

<td>

<img src="../../uploads/<?= $d['foto']; ?>" width="90">

</td>

<td><?= $d['persentase']; ?>%</td>

<td><?= $d['kategori']; ?></td>

<td><?= $d['created_at']; ?>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>