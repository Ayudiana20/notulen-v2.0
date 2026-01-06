<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

#Cek role - hanya admin dan notulis yang bisa akses
if ($_SESSION['role'] === 'peserta') {
    header("Location: peserta2.php");
    exit;
}

// Ambil semua rapat
$query_rapat = mysqli_query($koneksi, "
    SELECT r.*, p.nama as nama_notulis 
    FROM rapat r 
    LEFT JOIN pengguna p ON r.id_notulis = p.id_pengguna 
    ORDER BY r.tanggal_rapat DESC, r.jam_mulai DESC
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
  <script src="https://kit.fontawesome.com/a2e0f1f1df.js" crossorigin="anonymous"></script>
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

  <!-- Main Layout -->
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

      <!-- Main Content -->
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
        <div class="card shadow-sm border-0 rounded-3">
          <div class="card-body">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
              <h2 class="fw-bold text-primary mb-0">NotulenQy</h2>
            </div>

            <!-- Filter & Search -->
            <div class="row mb-3 g-2">
              <div class="col-md-6">
                <input type="text" id="searchInput" class="form-control" placeholder="🔍 Cari judul atau ruangan...">
              </div>
              <div class="col-md-3">
                <select id="filterUnit" class="form-select">
                  <option value="">Semua Unit</option>
                  <option value="KUAS">KUAS</option>
                  <option value="TI">TI</option>
                  <option value="MI">MI</option>
                  <option value="TE">TE</option>
                </select>
              </div>
              <div class="col-md-3 text-end">
                <button id="ResetFilter" class="btn btn-secondary"><i class="bi bi-arrow-counterclockwise"></i>
                  Atur Ulang</button>
              </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
              <table class="table table-bordered table-striped align-middle" id="rapatTable">
                <thead class="table-primary text-center">
                  <tr>
                    <th style="width: 5%;">ID</th>
                    <th style="width: 20%;">Judul Rapat</th>
                    <th style="width: 15%;">Tanggal Rapat</th>
                    <th style="width: 10%;">Jam Rapat</th>
                    <th style="width: 10%;">Unit</th>
                    <th style="width: 15%;">Ruangan</th>
                    <th style="width: 15%;">Aksi</th>
                    <th style="width: 10%;">Ekspor PDF</th>
                  </tr>
                </thead>

                <tbody>
                  <?php while ($rapat = mysqli_fetch_assoc($query_rapat)) : ?>
                  <tr>
                    <td class="text-center"><?= htmlspecialchars($rapat['kode_rapat']) ?></td>
                    <td><?= htmlspecialchars($rapat['judul_rapat']) ?></td>
                    <td><?= date('d-m-Y', strtotime($rapat['tanggal_rapat'])) ?></td>
                    <td><?= date('H:i', strtotime($rapat['jam_mulai'])) ?> WIB</td>
                    <td><?= htmlspecialchars($rapat['unit']) ?></td>
                    <td><?= htmlspecialchars($rapat['ruangan']) ?></td>
                    <td class="text-center">
                      <a href="detail-notulen.php?id=<?= $rapat['id_rapat'] ?>" class="btn btn-info btn-sm"><i class="fa-solid fa-eye"></i> Lihat</a>
                    </td>
                    <td class="text-center">
                      <a href="export-pdf.php?id=<?= $rapat['id_rapat'] ?>" class="btn btn-success btn-sm" target="_blank"><i class="fa-solid fa-download"></i> Unduh</a>
                    </td>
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

  <!-- Script -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Logout
    function logout() {
      if (confirm('Yakin ingin logout?')) {
        window.location.href = "logout.php";
      }
    }

    // Filter dan Pencarian
    const searchInput = document.getElementById("searchInput");
    const filterUnit = document.getElementById("filterUnit");
    const resetFilter = document.getElementById("resetFilter");
    const table = document.getElementById("rapatTable").getElementsByTagName("tbody")[0];

    function filterTable() {
      const searchValue = searchInput.value.toLowerCase();
      const selectedUnit = filterUnit.value.toLowerCase();

      for (let row of table.rows) {
        const judul = row.cells[1].textContent.toLowerCase();
        const ruangan = row.cells[5].textContent.toLowerCase();
        const unit = row.cells[4].textContent.toLowerCase();

        const matchSearch = judul.includes(searchValue) || ruangan.includes(searchValue);
        const matchUnit = selectedUnit === "" || unit === selectedUnit;

        row.style.display = matchSearch && matchUnit ? "" : "none";
      }
    }

    searchInput.addEventListener("input", filterTable);
    filterUnit.addEventListener("change", filterTable);

    resetFilter.addEventListener("click", () => {
      searchInput.value = "";
      filterUnit.value = "";
      filterTable();
    });
  </script>
</body>

</html>