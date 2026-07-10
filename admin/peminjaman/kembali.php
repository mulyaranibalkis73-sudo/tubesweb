<?php

include "../../config/database.php";

// =======================
// CEK ID
// =======================

if(!isset($_GET['id'])){

    echo "<script>
    alert('Data tidak ditemukan');
    window.location='index.php';
    </script>";
    exit;

}

$id = $_GET['id'];


// =======================
// AMBIL DATA PEMINJAMAN
// =======================

$data = mysqli_query($conn,"
SELECT *
FROM peminjaman
WHERE id='$id'
");

if(mysqli_num_rows($data)==0){

    echo "<script>
    alert('Data peminjaman tidak ditemukan');
    window.location='index.php';
    </script>";
    exit;

}

$d = mysqli_fetch_assoc($data);


// =======================
// CEK STATUS
// =======================

if($d['status']=="Dikembalikan"){

    echo "<script>
    alert('Barang sudah dikembalikan');
    window.location='index.php';
    </script>";
    exit;

}


// =======================
// UPDATE PEMINJAMAN
// =======================

$q1 = mysqli_query($conn,"
UPDATE peminjaman
SET status='Dikembalikan'
WHERE id='$id'
");


// =======================
// UPDATE STOK BARANG
// =======================

$q2 = mysqli_query($conn,"
UPDATE barang
SET
stok = stok + 1,
status = 'Tersedia'
WHERE id='".$d['barang_id']."'
");


// =======================
// HASIL
// =======================

if($q1 && $q2){

    echo "<script>
    alert('Barang berhasil dikembalikan');
    window.location='index.php';
    </script>";

}else{

    echo "<script>
    alert('Gagal mengembalikan barang');
    window.location='index.php';
    </script>";

}

?>