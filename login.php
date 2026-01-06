<?php 
session_start();
include './koneksi.php';

# cek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    # ambil nilai
    $username = $_POST['nama_pengguna'] ?? '';
    $kata_sandi = $_POST['kata_sandi'] ?? '';

    #cari user di database
    $cek = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE nama_pengguna='$username'");
    $data = mysqli_fetch_assoc($cek);

    #verifikasi kata_sandi
    if ($data && password_verify($kata_sandi, $data['kata_sandi'])) {
        $_SESSION['login'] = true;
        $_SESSION['id_pengguna'] = $data['id_pengguna'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['nama_pengguna'] = $data['nama_pengguna'];
        $_SESSION['role'] = $data['role'];
        
        #Redirect berdasarkan role
        if ($data['role'] === 'admin' || $data['role'] === 'notulis') {
            header("Location: admin.php");
        } else {
            header("Location: peserta2.php");
        }
        exit;
    } else {
        $error = "Username atau kata_sandi salah!";
    }
}
?>



<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notulen - </title>
  <link rel="stylesheet" href="styles1.css">
</head>

<body>
  <div class="login-wrapper">
    <div class="login-box">
      <h1 class="app-title">Notulen</h1>
      <p class="app-desc">Disinilah Anda dapat dengan mudah<br>melacak jadwal dan catatan rapat Anda</p>

      <form id="loginForm" method="POST">
        
        <?php if (!empty($error)) : ?>
          <p style="color: red; margin-bottom: 10px;"><?= $error ?></p>
        <?php endif; ?>

        <input type="text" id="username" name="nama_pengguna" placeholder="Nama pengguna" class="form-control" required>
        <input type="Password" id="kata_sandi" name="kata_sandi" placeholder="Kata sandi pengguna" class="form-control" required>

        <button type="submit" class="btn-login">Masuk</button>
      </form>

      <p id="warning" style="color: red; display: none; margin-top: 10px;"></p>


      <p style="margin-top: 10px;">
        Belum punya akun? <a href="register.php">Daftar di sini</a>
      </p>
    </div>
  </div>

  <!-- <script src="script1.js"></script> -->
</body>

</html>