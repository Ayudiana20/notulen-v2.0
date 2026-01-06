<?php
session_start();
include 'koneksi.php';

#Cek login dan role
if (!isset($_SESSION['login']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'notulis')) {
    header("Location: login.php");
    exit;
}

#Ambil statistik
$query_total_rapat = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM rapat");
$total_rapat = mysqli_fetch_assoc($query_total_rapat)['total'];

$query_rapat_hari_ini = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM rapat WHERE tanggal_rapat = CURDATE()");
$rapat_hari_ini = mysqli_fetch_assoc($query_rapat_hari_ini)['total'];

$query_rapat_mendatang = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM rapat WHERE tanggal_rapat > CURDATE() AND status_rapat = 'menunggu'");
$rapat_mendatang = mysqli_fetch_assoc($query_rapat_mendatang)['total'];

$query_total_peserta = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengguna WHERE role = 'peserta'");
$total_peserta = mysqli_fetch_assoc($query_total_peserta)['total'];

#Ambil rapat terbaru
$query_rapat_terbaru = mysqli_query($koneksi, "
    SELECT r.*, p.nama as nama_notulis 
    FROM rapat r 
    LEFT JOIN pengguna p ON r.id_notulis = p.id_pengguna 
    ORDER BY r.dibuat_pada DESC 
    LIMIT 5
");
?>


<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="styles2.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">AdminNotulenQy</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="d-flex ms-auto">
        <button class="btn btn-outline-light btn-sm" onclick="logout()">Keluar</button>
      </div>
    </div>
  </nav>

  <!-- Layout -->
  <div class="container-fluid">
    <div class="row">

      <!-- Sidebar -->
      <nav class="col-md-3 col-lg-2 bg-sidebar sidebar d-md-block collapse show" id="sidebarMenu">
        <div class="position-sticky pt-3">
          <ul class="nav flex-column">
            <li class="admin_dashboard nav-item  nav-link">
              <img src="./assets/icon/beranda.png" class="w" />
              <a class="" href="admin.php">Beranda</a>
            </li>
            <li class="admin_dashboard nav-item  nav-link">
              <img src="./assets/icon/beranda 2.png" class="w" />
              <a class="" href="tambah-rapat.php">Tambah Notulen</a>
            </li>
            <li class="admin_dashboard nav-item  nav-link">
              <img src="./assets/icon/beranda3.png" class="w" />
              <a class="" href="notulens.php">NotulenQy</a>
            </li>
          </ul>
        </div>
      </nav>

      <!-- Main Content (UPDATED) -->
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4 content-area">
        <h1 class="h2 mb-4 fw-bold text-primary">Selamat Datang, <?= htmlspecialchars($_SESSION['nama']) ?>! 🎯</h1>
        <p class="text-secondary mb-4">
          Halo, <strong><?= ucfirst($_SESSION['role']) ?>!</strong> — di sini Anda dapat memantau aktivitas rapat, mengelola notulen, dan mengatur jadwal dengan mudah.
        </p>

        <!-- Statistik Card -->
        <div class="row mb-4">
          <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 bg-primary text-white">
              <div class="card-body">
                <h5 class="card-title">Total Rapat</h5>
                <h2 class="fw-bold"><?= $total_rapat ?></h2>
                <small>Semua rapat dalam sistem</small>
              </div>
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 bg-success text-white">
              <div class="card-body">
                <h5 class="card-title">Rapat Hari Ini</h5>
                <h2 class="fw-bold"><?= $rapat_hari_ini ?></h2>
                <small>Dijadwalkan hari ini</small>
              </div>
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 bg-warning text-white">
              <div class="card-body">
                <h5 class="card-title">Rapat Mendatang</h5>
                <h2 class="fw-bold"><?= $rapat_mendatang ?></h2>
                <small>Menunggu pelaksanaan</small>
              </div>
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 bg-info text-white">
              <div class="card-body">
                <h5 class="card-title">Total Peserta</h5>
                <h2 class="fw-bold"><?= $total_peserta ?></h2>
                <small>Peserta terdaftar</small>
              </div>
            </div>
          </div>
        </div>

        <!-- Rapat Terbaru -->
        <div class="card shadow-sm border-0">
          <div class="card-header bg-white">
            <h5 class="mb-0 fw-bold text-primary">📋 NotulenQy Terbaru</h5>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Unit</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($rapat = mysqli_fetch_assoc($query_rapat_terbaru)) : 
                    $badge_class = [
                      'menunggu' => 'warning',
                      'berlangsung' => 'info',
                      'selesai' => 'success',
                      'dibatalkan' => 'danger'
                    ];
                    $status_class = $badge_class[$rapat['status_rapat']] ?? 'secondary';
                  ?>
                  <tr>
                    <td><?= htmlspecialchars($rapat['kode_rapat']) ?></td>
                    <td><?= htmlspecialchars($rapat['judul_rapat']) ?></td>
                    <td><?= date('d-m-Y', strtotime($rapat['tanggal_rapat'])) ?></td>
                    <td><?= date('H:i', strtotime($rapat['jam_mulai'])) ?></td>
                    <td><?= htmlspecialchars($rapat['unit']) ?></td>
                    <td><span class="badge bg-<?= $status_class ?>"><?= ucfirst($rapat['status_rapat']) ?></span></td>
                  </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function logout() {
      if (confirm('Yakin ingin logout?')) {
        window.location.href = "logout.php";
      }
    }
  </script>
</body>
</html>
