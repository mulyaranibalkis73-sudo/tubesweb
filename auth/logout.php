<?php

session_start();

include "../config/database.php";

// Hapus token di database
if(isset($_SESSION['id'])){

    mysqli_query($conn,"
        UPDATE users
        SET remember_token=NULL
        WHERE id='".$_SESSION['id']."'
    );

}

// Hapus cookie
setcookie(
    "remember_token",
    "",
    time()-3600,
    "/"
);

// Hapus session
session_unset();
session_destroy();

// Kembali ke login
header("Location: login.php");
exit;

?>