<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../../auth/login.php");
    exit;
}

include "../../config/database.php";
$id = $_SESSION['id'];

$query = mysqli_query($conn,"
SELECT * FROM users
WHERE id='$id'
");

$user = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Profil Admin</title>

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
        <i class="fa-solid fa-user"></i>
        Profil Saya
    </h2>

    <div class="card shadow border-0 rounded-4">

        <div class="card-body p-5">

            <div class="text-center">

                <?php

if(!empty($user['foto']) && file_exists("../../uploads/profile/".$user['foto'])){

?>

<img
src="../../uploads/profile/<?= $user['foto']; ?>"
class="rounded-circle shadow"
width="140"
height="140"
style="object-fit:cover;object-position:center;">

<?php }else{ ?>

<img
src="../../assets/css/img/profile.png"
class="rounded-circle shadow"
width="140"
height="140">

<?php } ?>

                <h3 class="mt-3 mb-1">
                    <?= htmlspecialchars($user['nama']); ?>
                </h3>

                <span class="badge bg-primary fs-6 px-3 py-2">
                    <?= ucfirst($user['role']); ?>
                </span>

            </div>

            <hr class="my-4">

            <div class="row">

    <div class="col-md-6 mb-4">

        <label class="fw-bold text-secondary mb-2">
            Nama Lengkap
        </label>

        <input
        type="text"
        class="form-control"
        value="<?= htmlspecialchars($user['nama']); ?>"
        readonly>

    </div>

    <div class="col-md-6 mb-4">

        <label class="fw-bold text-secondary mb-2">
            Username
        </label>

        <input
        type="text"
        class="form-control"
        value="<?= htmlspecialchars($user['username']); ?>"
        readonly>

    </div>

    <div class="col-md-6 mb-4">

        <label class="fw-bold text-secondary mb-2">
            Role
        </label>

        <input
        type="text"
        class="form-control"
        value="<?= ucfirst($user['role']); ?>"
        readonly>

    </div>

    <div class="col-md-6 mb-4">

        <label class="fw-bold text-secondary mb-2">
            Status
        </label>

        <input
        type="text"
        class="form-control text-success fw-bold"
        value="Aktif"
        readonly>

    </div>

    <div class="col-md-6 mb-4">

        <label class="fw-bold text-secondary mb-2">
            ID User
        </label>

        <input
        type="text"
        class="form-control"
        value="<?= $user['id']; ?>"
        readonly>

    </div>

    <div class="col-md-6 mb-4">

        <label class="fw-bold text-secondary mb-2">
            Tanggal Dibuat
        </label>

        <input
        type="text"
        class="form-control"
        value="<?= date('d F Y', strtotime($user['created_at'])); ?>"
        readonly>

    </div>

</div>

            <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">

                <a href="edit.php" class="btn btn-primary rounded-pill px-4">
    <i class="fa-solid fa-user-pen"></i>
    Edit Profil
</a>

<a href="edit.php" class="btn btn-outline-primary rounded-pill px-4">
    <i class="fa-solid fa-camera"></i>
    Ubah Foto
</a>

<a href="password.php" class="btn btn-outline-dark rounded-pill px-4">
    <i class="fa-solid fa-key"></i>
    Ganti Password
</a>

            </div>

        </div>

    </div>

</div> <!-- container-fluid -->

</div> <!-- content -->

</div> <!-- wrapper -->

</body>

</html>