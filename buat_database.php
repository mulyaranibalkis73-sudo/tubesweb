<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "si_inventory";

// Koneksi tanpa memilih database
$conn = mysqli_connect($host, $user, $pass);

if(!$conn){
    die("Koneksi gagal : ".mysqli_connect_error());
}

// Membuat database
$sql = "CREATE DATABASE IF NOT EXISTS $db
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci";

if(mysqli_query($conn,$sql)){
    echo "<h3>Database berhasil dibuat / sudah ada.</h3>";
}else{
    die(mysqli_error($conn));
}

// Memilih database
mysqli_select_db($conn,$db);

/*==========================
=         USERS            =
==========================*/

mysqli_query($conn,"
CREATE TABLE IF NOT EXISTS users(
id INT AUTO_INCREMENT PRIMARY KEY,
nama VARCHAR(100) NOT NULL,
username VARCHAR(50) UNIQUE NOT NULL,
password VARCHAR(255) NOT NULL,
role ENUM('admin','petugas') DEFAULT 'admin',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

echo "Tabel users OK<br>";

/*==========================
=        BARANG            =
==========================*/

mysqli_query($conn,"
CREATE TABLE IF NOT EXISTS barang(
id INT AUTO_INCREMENT PRIMARY KEY,
kode_barang VARCHAR(30) UNIQUE,
nama_barang VARCHAR(150) NOT NULL,
kategori VARCHAR(100),
kondisi ENUM('Baik','Rusak Ringan','Rusak Berat') DEFAULT 'Baik',
status ENUM('Tersedia','Dipinjam','Hilang') DEFAULT 'Tersedia',
stok INT DEFAULT 0,
lokasi VARCHAR(150),
gambar VARCHAR(255),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

echo "Tabel barang OK<br>";

/*==========================
=      PEMINJAMAN          =
==========================*/

mysqli_query($conn,"
CREATE TABLE IF NOT EXISTS peminjaman(
id INT AUTO_INCREMENT PRIMARY KEY,
barang_id INT NOT NULL,
nama_peminjam VARCHAR(100),
nim VARCHAR(30),
no_hp VARCHAR(30),
tanggal_pinjam DATE,
tanggal_kembali DATE,
status ENUM('Dipinjam','Kembali') DEFAULT 'Dipinjam',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY(barang_id) REFERENCES barang(id)
ON DELETE CASCADE
)");

echo "Tabel peminjaman OK<br>";

/*==========================
=      BARANG HILANG       =
==========================*/

mysqli_query($conn,"
CREATE TABLE IF NOT EXISTS barang_hilang(
id INT AUTO_INCREMENT PRIMARY KEY,
barang_id INT NOT NULL,
lokasi_terakhir VARCHAR(255),
tanggal_hilang DATE,
status VARCHAR(50),
keterangan TEXT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY(barang_id) REFERENCES barang(id)
ON DELETE CASCADE
)");

echo "Tabel barang_hilang OK<br>";

/*==========================
=      AI DETECTION        =
==========================*/

mysqli_query($conn,"
CREATE TABLE IF NOT EXISTS ai_detection(
id INT AUTO_INCREMENT PRIMARY KEY,
barang_id INT,
foto VARCHAR(255),
persentase DECIMAL(5,2),
kategori VARCHAR(100),
hasil TEXT,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY(barang_id) REFERENCES barang(id)
ON DELETE SET NULL
)");

echo "Tabel ai_detection OK<br>";

/*==========================
=     ADMIN DEFAULT        =
==========================*/

$cek = mysqli_query($conn,"SELECT * FROM users WHERE username='admin'");

if(mysqli_num_rows($cek)==0){

    $password = password_hash("admin123", PASSWORD_DEFAULT);

    mysqli_query($conn,"
    INSERT INTO users(
    nama,
    username,
    password,
    role
    ) VALUES(
    'Administrator',
    'admin',
    '$password',
    'admin'
    )");

    echo "Admin berhasil dibuat.<br>";

}else{

    echo "Admin sudah ada.<br>";

}

echo "<hr>";
echo "<h2>SELESAI</h2>";
echo "Silakan login menggunakan:<br><br>";
echo "Username : <b>admin</b><br>";
echo "Password : <b>admin123</b>";
?>