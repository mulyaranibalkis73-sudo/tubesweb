<?php

$host="localhost";
$user="root";
$pass="";
$db="si_inventory";

$conn=mysqli_connect($host,$user,$pass,$db);

if(!$conn){
    die("Koneksi Gagal");
}

?>