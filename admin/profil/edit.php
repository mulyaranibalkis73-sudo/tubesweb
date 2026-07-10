<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../../auth/login.php");
    exit;
}

include "../../config/database.php";

$id = $_SESSION['id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($query);

if (isset($_POST['simpan'])) {

    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);

    $foto = $user['foto'];

    if (!empty($_FILES['foto']['name'])) {

        $folder = "../../uploads/profile/";

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $namaFile = time() . "_" . basename($_FILES['foto']['name']);
        $tujuan = $folder . $namaFile;

        move_uploaded_file($_FILES['foto']['tmp_name'], $tujuan);

        $foto = $namaFile;
    }

    mysqli_query($conn, "
        UPDATE users
        SET
        nama='$nama',
        username='$username',
        foto='$foto'
        WHERE id='$id'
    ");

    $_SESSION['nama'] = $nama;
    $_SESSION['username'] = $username;

    echo "<script>
            alert('Profil berhasil diperbarui');
            window.location='index.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Edit Profil</title>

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
<i class="fa-solid fa-user-pen"></i>
Edit Profil
</h2>

<div class="card shadow border-0 rounded-4">

<div class="card-body p-5">

<form method="POST" enctype="multipart/form-data">

<div class="text-center mb-4">

<?php
if (!empty($user['foto']) && file_exists("../../uploads/profile/" . $user['foto'])) {
?>

<img
src="../../uploads/profile/<?= $user['foto']; ?>"
class="rounded-circle shadow"
width="150"
height="150"
style="object-fit:cover;">

<?php } else { ?>

<i class="fa-solid fa-circle-user"
style="font-size:140px;color:#4D5BFF;"></i>

<?php } ?>

</div>

<div class="mb-3">

<label class="form-label fw-bold">
Nama Lengkap
</label>

<input
type="text"
name="nama"
class="form-control"
value="<?= htmlspecialchars($user['nama']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label fw-bold">
Username
</label>

<input
type="text"
name="username"
class="form-control"
value="<?= htmlspecialchars($user['username']); ?>"
required>

</div>

<div class="mb-4">

<label class="form-label fw-bold">
Foto Profil
</label>

<input
type="file"
name="foto"
class="form-control"
accept=".jpg,.jpeg,.png">

<small class="text-muted">
Format: JPG, JPEG, PNG
</small>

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
Simpan Perubahan

</button>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>