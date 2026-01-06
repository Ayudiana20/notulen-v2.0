<?php
$host = getenv('DB_HOST') ?: "127.0.0.1";
$user = getenv('DB_USER') ?: "root";
$pass = getenv('DB_PASS') ?: "";
$db   = getenv('DB_NAME') ?: "notulen";

#Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

#Cek koneksi (jika error)
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>
