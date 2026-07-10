<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

include "../config/database.php";
// Total Barang
$total_barang = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM barang")
);

// Barang Dipinjam
$barang_dipinjam = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM barang WHERE status='Dipinjam'")
);

// Barang Rusak
$barang_rusak = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM barang WHERE kondisi!='Baik'")
);

// Barang Hilang
$barang_hilang = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) AS total FROM barang WHERE status='Hilang'")
);

$total = $total_barang['total'];
$pinjam = $barang_dipinjam['total'];
$rusak = $barang_rusak['total'];
$hilang = $barang_hilang['total'];

$aktivitas = mysqli_query($conn,"
SELECT
barang.nama_barang,
peminjaman.nama_peminjam,
peminjaman.status
FROM peminjaman
JOIN barang
ON barang.id=peminjaman.barang_id
ORDER BY peminjaman.created_at DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard | SI-Inventory</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/dashboard.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="wrapper">

<!-- Sidebar -->

<?php include "../layout/sidebar.php"; ?>
<!-- Content -->

<div class="content">

<div class="topbar">

<h3>Dashboard</h3>

<div class="user">

<div id="clock"></div>

<i class="fa-solid fa-user-circle"></i>

<?= $_SESSION['nama']; ?>

</div>

</div>


<div class="cards">

<div class="card-box">

<i class="fa-solid fa-box"></i>

<h5>Total Barang</h5>

<h2><?= $total_barang['total']; ?></h2>

</div>

<div class="card-box">

<i class="fa-solid fa-handshake"></i>

<h5>Dipinjam</h5>

<h2><?= $barang_dipinjam['total']; ?></h2>

</div>

<div class="card-box">

<i class="fa-solid fa-triangle-exclamation"></i>

<h5>Rusak</h5>

<h2><?= $barang_rusak['total']; ?></h2>

</div>

<div class="card-box">

<i class="fa-solid fa-xmark"></i>

<h5>Barang Hilang</h5>

<h2><?= $barang_hilang['total']; ?></h2>

</div>

</div>

<div class="row mt-4">

<div class="col-md-8">

<div class="panel">

<h4>Grafik Inventaris</h4>

<div class="graph">

<canvas id="grafikBarang"></canvas>

</div>

</div>

</div>

</div>

<div class="col-md-4">

<div class="panel">

<h4>Aktivitas Terbaru</h4>

<ul>

<?php while($a=mysqli_fetch_assoc($aktivitas)){ ?>

<li>

<i class="fa-solid fa-circle-check text-success"></i>

<?= $a['nama_barang']; ?>

dipinjam oleh

<b><?= $a['nama_peminjam']; ?></b>

(<span><?= $a['status']; ?></span>)

</li>

<?php } ?>

</ul>

</div>

</div>

</div>

</div>

</div>
<script>

function jam(){

const now=new Date();

document.getElementById("clock").innerHTML=
now.toLocaleString();

}

setInterval(jam,1000);

jam();

</script>

<script>

const ctx=document.getElementById('grafikBarang');

new Chart(ctx,{

type:'bar',

data:{

labels:[

'Total',

'Dipinjam',

'Rusak',

'Hilang'

],

datasets:[{

label:'Jumlah Barang',

data:[

<?= $total ?>,

<?= $pinjam ?>,

<?= $rusak ?>,

<?= $hilang ?>

],

backgroundColor:[

'#0d6efd',

'#ffc107',

'#dc3545',

'#198754'

],

borderRadius:10

}]

},

options:{

responsive:true,

plugins:{

legend:{

display:false

}

},

scales:{

y:{

beginAtZero:true

}

}

}

});

</script>

</body>

</html>