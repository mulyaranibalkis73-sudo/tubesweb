<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../../auth/login.php");
    exit;
}

include "../../config/database.php";

$id = $_SESSION['id'];

$query = mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($query);

$pesan = "";
$status = "";

if(isset($_POST['simpan'])){

    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi    = $_POST['konfirmasi'];

    if(!password_verify($password_lama,$user['password'])){

        $status = "danger";
        $pesan  = "Password lama tidak sesuai.";

    }elseif($password_baru != $konfirmasi){

        $status = "warning";
        $pesan  = "Konfirmasi password tidak sama.";

    }elseif(strlen($password_baru) < 6){

        $status = "warning";
        $pesan  = "Password minimal 6 karakter.";

    }else{

        $password_hash = password_hash($password_baru,PASSWORD_DEFAULT);

        mysqli_query($conn,"
            UPDATE users
            SET password='$password_hash'
            WHERE id='$id'
        ");

        $status = "success";
        $pesan  = "Password berhasil diubah.";

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Ganti Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../../assets/css/dashboard.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="wrapper">

<?php include "../../layout/sidebar.php"; ?>

<div class="content">

<div class="container-fluid mt-4">

<h2 class="mb-4">

<i class="fa-solid fa-key"></i>

Ganti Password

</h2>

<div class="card shadow border-0 rounded-4">

<div class="card-body p-5">

<?php if($pesan!=""){ ?>

<div class="alert alert-<?= $status; ?>">

<?= $pesan; ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label fw-bold">

Password Lama

</label>

<input
type="password"
name="password_lama"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label fw-bold">

Password Baru

</label>

<input
type="password"
name="password_baru"
class="form-control"
required>

</div>

<div class="mb-4">

<label class="form-label fw-bold">

Konfirmasi Password

</label>

<input
type="password"
name="konfirmasi"
class="form-control"
required>

</div>

<div class="d-flex justify-content-end">

<a href="index.php" class="btn btn-secondary me-2">

<i class="fa-solid fa-arrow-left"></i>

Kembali

</a>

<button
type="submit"
name="simpan"
class="btn btn-primary">

<i class="fa-solid fa-floppy-disk"></i>

Simpan Password

</button>

</div>

</form>

</div>

</div>

</div>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if($status=="success"){ ?>

<script>

Swal.fire({
    icon:'success',
    title:'Berhasil',
    text:'Password berhasil diubah',
    timer:1800,
    showConfirmButton:false
}).then(()=>{
    window.location='index.php';
});

</script>

<?php } ?>

</body>

</html>