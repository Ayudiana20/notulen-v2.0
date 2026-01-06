<?php
session_start();
include 'koneksi.php';

#cek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = $_POST['nama'] ?? '';
    $nama_pengguna = $_POST['nama_pengguna'] ?? '';
    $kata_sandi    = $_POST['kata_sandi'] ?? '';
    $role          = $_POST['role'] ?? '';

    #hash password
    $hashed = password_hash($kata_sandi, PASSWORD_DEFAULT);

    #cek apakah username sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE nama_pengguna='$nama_pengguna'");

    if (mysqli_num_rows($cek) > 0) {
        $error = "Nama pengguna sudah digunakan!";
    } else {
        # simpan user baru
        $query = mysqli_query($koneksi, 
        "INSERT INTO pengguna (nama, nama_pengguna, kata_sandi, role) 
         VALUES ('$nama', '$nama_pengguna', '$hashed', '$role')");

        if ($query) {
            $sukses = "Pendaftaran berhasil! Silakan login.";
        } else {
            $error = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notulen - Daftar Akun</title>
  <link rel="stylesheet" href="styles1.css">
</head>

<body>
  <div class="login-wrapper">
    <div class="login-box">
      <h1 class="app-title">Daftar Akun</h1>

      <!-- tampilkan pesan -->
      <?php if (!empty($error)) : ?>
        <p style="color: red;"><?= $error ?></p>
      <?php endif; ?>

      <?php if (!empty($sukses)) : ?>
        <p style="color: green;"><?= $sukses ?></p>
      <?php endif; ?>

      <form method="POST">

        <input type="text" name="nama" placeholder="Nama Kamu" class="form-control" required>

        <input type="text" name="nama_pengguna" placeholder="Nama pengguna" class="form-control" required>

        <input type="password" name="kata_sandi" placeholder="Kata Sandi" class="form-control" required>

        <!-- SELECT ROLE -->
        <select name="role" class="form-control" required>
          <option disabled selected value="">Pilih role</option>
          <option value="peserta">Peserta</option>
          <option value="notulis">Notulis</option>
        </select>

        <button type="submit" class="btn-login">Daftar</button>

      </form>

      <p style="margin-top: 10px;">
        Sudah punya akun? <a href="login.php">Masuk di sini</a>
      </p>

    </div>
  </div>
</body>

</html>
