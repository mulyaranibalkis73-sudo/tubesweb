<?php
session_start();
$username_cookie = "";

if(isset($_COOKIE['username'])){

    $username_cookie = $_COOKIE['username'];

}

include "../config/database.php";

if(!isset($_SESSION['id']) && isset($_COOKIE['remember_token'])){

    $token = $_COOKIE['remember_token'];

    $cek = mysqli_query($conn,"
        SELECT * FROM users
        WHERE remember_token='$token'
    ");

if(mysqli_num_rows($cek)>0){

$data=mysqli_fetch_assoc($cek);

$_SESSION['id']=$data['id'];
$_SESSION['nama']=$data['nama'];
$_SESSION['role']=$data['role'];

if(isset($_POST['remember'])){

setcookie(
    "username",
    $username,
    time()+(60*60*24*7),
    "/"
);

}else{

    setcookie(
    "username",
    "",
    time()-3600,
    "/"
);

}

header("Location: ../admin/dashboard.php");
exit;
}

}


if(isset($_POST['login'])){

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

$query = mysqli_query($conn,"
SELECT * FROM users
WHERE username='$username'");

if(mysqli_num_rows($query)>0){

    $data = mysqli_fetch_assoc($query);

    if(password_verify($password, $data['password'])){

        $_SESSION['id']   = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        if(isset($_POST['remember'])){

            $token = md5($data['username'].time());

            mysqli_query($conn,"
                UPDATE users
                SET remember_token='$token'
                WHERE id=".$data['id']);

            setcookie(
                "remember_token",
                $token,
                time()+(86400*30),
                "/"
            );

            setcookie(
                "username",
                $data['username'],
                time()+(86400*30),
                "/"
            );

        }else{

            setcookie("username","",time()-3600,"/");
            setcookie("remember_token","",time()-3600,"/");

        }

        header("Location: ../admin/dashboard.php");
        exit;

    }else{

        echo "<script>alert('Password salah');</script>";

    }

}else{

    echo "<script>alert('Username tidak ditemukan');</script>";

}

}

?>
<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | SI-Inventory</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="login-page">

<div class="login-box">

<img src="../assets/css/img/logo.png" class="logo">

<h2>SI-Inventory</h2>

<p>Inventory Management System</p>

<form method="POST">

<div class="mb-3">

<input
type="text"
name="username"
class="form-control"
placeholder="Username"
value="<?= $username_cookie ?>"
required>

</div>

<div class="mb-4">

<input
type="password"
name="password"
class="form-control"
placeholder="Password"
required>

</div>

<div class="form-check mb-3">
<input
class="form-check-input"
type="checkbox"
name="remember"
id="remember"

<?= isset($_COOKIE['email']) ? "checked" : "" ?>>

    <label class="form-check-label" for="remember">
        Remember Me
    </label>
</div>

<button
class="btn btn-login w-100"
name="login">

Login

</button>

</form>

</div>

</div>

</body>

</html>