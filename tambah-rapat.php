<?php
session_start();
include 'koneksi.php';

// Cek login dan role
if (!isset($_SESSION['login']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'notulis')) {
    header("Location: login.php");
    exit;
}

$success = '';
$error = '';

// Handle Form Tambah Rapat
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'tambah') {
        // Validasi dan sanitasi input dengan null coalescing
        $kode_rapat = mysqli_real_escape_string($koneksi, $_POST['idRapat'] ?? '');
        $judul = mysqli_real_escape_string($koneksi, $_POST['judul'] ?? '');
        $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal'] ?? '');
        $jam = mysqli_real_escape_string($koneksi, $_POST['jam'] ?? '');
        $unit = mysqli_real_escape_string($koneksi, $_POST['unit'] ?? '');
        $ruangan = mysqli_real_escape_string($koneksi, $_POST['ruangan'] ?? '');
        $catatan = mysqli_real_escape_string($koneksi, $_POST['catatan'] ?? '');
        $peserta_ids = $_POST['peserta'] ?? [];
        
        // Validasi field yang wajib diisi
        if (empty($kode_rapat) || empty($judul) || empty($tanggal) || empty($jam) || empty($unit) || empty($ruangan)) {
            $error = "Semua field wajib diisi!";
        } else {
            $query = "INSERT INTO rapat (kode_rapat, judul_rapat, tanggal_rapat, jam_mulai, unit, ruangan, deskripsi, dibuat_oleh, id_notulis) 
                      VALUES ('$kode_rapat', '$judul', '$tanggal', '$jam', '$unit', '$ruangan', '$catatan', '{$_SESSION['id_pengguna']}', '{$_SESSION['id_pengguna']}')";
            
            if (mysqli_query($koneksi, $query)) {
                $id_rapat_baru = mysqli_insert_id($koneksi);
                
                // Tambahkan peserta rapat
                if (!empty($peserta_ids) && is_array($peserta_ids)) {
                    foreach ($peserta_ids as $id_pengguna) {
                        $id_pengguna = (int)$id_pengguna;
                        $query_peserta = "INSERT INTO peserta_rapat (id_rapat, id_pengguna, status_kehadiran) 
                                         VALUES ($id_rapat_baru, $id_pengguna, 'belum_konfirmasi')";
                        mysqli_query($koneksi, $query_peserta);
                    }
                }
                
                $success = "Rapat berhasil ditambahkan!";
            } else {
                $error = "Gagal menambahkan rapat: " . mysqli_error($koneksi);
            }
        }
    } elseif ($_POST['action'] === 'edit') {
        $id_rapat = (int)($_POST['id_rapat'] ?? 0);
        $kode_rapat = mysqli_real_escape_string($koneksi, $_POST['idRapat'] ?? '');
        $judul = mysqli_real_escape_string($koneksi, $_POST['judul'] ?? '');
        $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal'] ?? '');
        $jam = mysqli_real_escape_string($koneksi, $_POST['jam'] ?? '');
        $unit = mysqli_real_escape_string($koneksi, $_POST['unit'] ?? '');
        $ruangan = mysqli_real_escape_string($koneksi, $_POST['ruangan'] ?? '');
        $catatan = mysqli_real_escape_string($koneksi, $_POST['catatan'] ?? '');
        $peserta_ids = $_POST['peserta'] ?? [];
        
        if (empty($kode_rapat) || empty($judul) || empty($tanggal) || empty($jam) || empty($unit) || empty($ruangan)) {
            $error = "Semua field wajib diisi!";
        } else {
            $query = "UPDATE rapat SET 
                      kode_rapat = '$kode_rapat',
                      judul_rapat = '$judul',
                      tanggal_rapat = '$tanggal',
                      jam_mulai = '$jam',
                      unit = '$unit',
                      ruangan = '$ruangan',
                      deskripsi = '$catatan'
                      WHERE id_rapat = $id_rapat";
            
            if (mysqli_query($koneksi, $query)) {
                // Hapus peserta lama
                mysqli_query($koneksi, "DELETE FROM peserta_rapat WHERE id_rapat = $id_rapat");
                
                // Tambahkan peserta baru
                if (!empty($peserta_ids) && is_array($peserta_ids)) {
                    foreach ($peserta_ids as $id_pengguna) {
                        $id_pengguna = (int)$id_pengguna;
                        $query_peserta = "INSERT INTO peserta_rapat (id_rapat, id_pengguna, status_kehadiran) 
                                         VALUES ($id_rapat, $id_pengguna, 'belum_konfirmasi')";
                        mysqli_query($koneksi, $query_peserta);
                    }
                }
                
                $success = "Rapat berhasil diperbarui!";
            } else {
                $error = "Gagal memperbarui rapat: " . mysqli_error($koneksi);
            }
        }
    } elseif ($_POST['action'] === 'hapus') {
        $id_rapat = (int)($_POST['id_rapat'] ?? 0);
        $query = "DELETE FROM rapat WHERE id_rapat = $id_rapat";
        
        if (mysqli_query($koneksi, $query)) {
            $success = "Rapat berhasil dihapus!";
        } else {
            $error = "Gagal menghapus rapat: " . mysqli_error($koneksi);
        }
    }
}

// Ambil semua rapat
$query_rapat = mysqli_query($koneksi, "SELECT * FROM rapat ORDER BY tanggal_rapat DESC, jam_mulai DESC");

// Ambil hanya pengguna dengan role peserta untuk dropdown peserta
$query_pengguna = mysqli_query($koneksi, "SELECT id_pengguna, nama, email FROM pengguna WHERE role = 'peserta' ORDER BY nama ASC");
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

      <!-- MAIN CONTENT -->
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4 content-area">
        <h1 class="h2 mb-3 fw-bold text-primary">Tambah NotulenQy</h1>
        <p>Kelola jadwal rapat Anda di sini.</p>

        <?php if ($success) : ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $success ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <?php if ($error) : ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <div class="mb-3">
          <strong>Peran saat ini:</strong> <span id="roleDisplay"><?= ucfirst($_SESSION['role']) ?></span>
        </div>

        <button id="addMeetingBtn" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
          Tambah NotulenQy +
        </button>

        <div class="table-responsive table-wrap">
          <table class="table table-bordered align-middle">
            <thead class="table-light">
              <tr>
                <th>Kode</th>
                <th>Judul Rapat</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Unit</th>
                <th>Ruangan</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="rapatTableBody">
              <?php if (mysqli_num_rows($query_rapat) === 0) : ?>
              <tr id="placeholderRow">
                <td colspan="8" class="text-center text-muted">Belum ada data rapat.</td>
              </tr>
              <?php else : ?>
                <?php while ($rapat = mysqli_fetch_assoc($query_rapat)) : 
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
                  <td><?= htmlspecialchars($rapat['ruangan']) ?></td>
                  <td><span class="badge bg-<?= $status_class ?>"><?= ucfirst($rapat['status_rapat']) ?></span></td>
                  <td>
                    <button class="btn btn-info btn-sm text-white" onclick="editRapat(<?= $rapat['id_rapat'] ?>)" title="Edit">
                      <i class="bi bi-pencil"></i>
                    </button>
                    <a href="detail-notulen.php?id=<?= $rapat['id_rapat'] ?>" class="btn btn-success btn-sm" title="Lihat Detail">
                      <i class="bi bi-eye"></i>
                    </a>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Yakin hapus rapat ini?')">
                      <input type="hidden" name="action" value="hapus">
                      <input type="hidden" name="id_rapat" value="<?= $rapat['id_rapat'] ?>">
                      <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </td>
                </tr>
                <?php endwhile; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </main>
    </div>
  </div>

  <!-- MODAL TAMBAH RAPAT -->
  <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" class="modal-content">
        <input type="hidden" name="action" value="tambah">
        <div class="modal-header">
          <h5 class="modal-title" id="addModalLabel">Tambah Rapat Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          
          <div class="mb-3">
            <label for="idRapat" class="form-label">ID Rapat</label>
            <input type="text" class="form-control" id="idRapat" name="idRapat" placeholder="Contoh: RPT-001" required>
          </div>

          <div class="mb-3">
            <label for="judul" class="form-label">Judul Rapat</label>
            <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan judul rapat" required>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="tanggal" class="form-label">Tanggal Rapat</label>
              <input type="date" class="form-control" id="tanggal" name="tanggal" required>
            </div>
            <div class="col-md-6 mb-3">
              <label for="jam" class="form-label">Jam Rapat</label>
              <input type="time" class="form-control" id="jam" name="jam" required>
            </div>
          </div>

          <div class="mb-3">
            <label for="unit" class="form-label">Unit</label>
            <input type="text" class="form-control" id="unit" name="unit" placeholder="Masukkan unit terkait" required>
          </div>

          <div class="mb-3">
            <label for="ruangan" class="form-label">Ruangan</label>
            <input type="text" class="form-control" id="ruangan" name="ruangan" placeholder="Masukkan ruangan rapat" required>
          </div>

          <div class="mb-3">
            <label for="catatan" class="form-label">Informasi Tambahan</label>
            <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Masukkan catatan singkat..."></textarea>
          </div>

          <div class="mb-3">
            <label for="peserta" class="form-label">Peserta Rapat</label>
            <select class="form-select" id="peserta" name="peserta[]" multiple size="6">
              <?php 
              mysqli_data_seek($query_pengguna, 0);
              while ($pengguna = mysqli_fetch_assoc($query_pengguna)) : 
              ?>
                <option value="<?= $pengguna['id_pengguna'] ?>">
                  <?= htmlspecialchars($pengguna['nama']) ?><?= $pengguna['email'] ? ' - ' . htmlspecialchars($pengguna['email']) : '' ?>
                </option>
              <?php endwhile; ?>
            </select>
            <small class="form-text text-muted">Tahan Ctrl (Windows) atau Cmd (Mac) untuk memilih beberapa peserta</small>
          </div>

        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL EDIT RAPAT -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" class="modal-content" id="editForm">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id_rapat" id="edit_id_rapat">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Rapat</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          
          <div class="mb-3">
            <label for="edit_idRapat" class="form-label">ID Rapat</label>
            <input type="text" class="form-control" id="edit_idRapat" name="idRapat" required>
          </div>

          <div class="mb-3">
            <label for="edit_judul" class="form-label">Judul Rapat</label>
            <input type="text" class="form-control" id="edit_judul" name="judul" required>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="edit_tanggal" class="form-label">Tanggal Rapat</label>
              <input type="date" class="form-control" id="edit_tanggal" name="tanggal" required>
            </div>
            <div class="col-md-6 mb-3">
              <label for="edit_jam" class="form-label">Jam Rapat</label>
              <input type="time" class="form-control" id="edit_jam" name="jam" required>
            </div>
          </div>

          <div class="mb-3">
            <label for="edit_unit" class="form-label">Unit</label>
            <input type="text" class="form-control" id="edit_unit" name="unit" required>
          </div>

          <div class="mb-3">
            <label for="edit_ruangan" class="form-label">Ruangan</label>
            <input type="text" class="form-control" id="edit_ruangan" name="ruangan" required>
          </div>

          <div class="mb-3">
            <label for="edit_catatan" class="form-label">Informasi Tambahan</label>
            <textarea class="form-control" id="edit_catatan" name="catatan" rows="3"></textarea>
          </div>

          <div class="mb-3">
            <label for="edit_peserta" class="form-label">Peserta Rapat</label>
            <select class="form-select" id="edit_peserta" name="peserta[]" multiple size="6">
              <?php 
              mysqli_data_seek($query_pengguna, 0);
              while ($pengguna = mysqli_fetch_assoc($query_pengguna)) : 
              ?>
                <option value="<?= $pengguna['id_pengguna'] ?>">
                  <?= htmlspecialchars($pengguna['nama']) ?><?= $pengguna['email'] ? ' - ' . htmlspecialchars($pengguna['email']) : '' ?>
                </option>
              <?php endwhile; ?>
            </select>
            <small class="form-text text-muted">Tahan Ctrl (Windows) atau Cmd (Mac) untuk memilih beberapa peserta</small>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">Update</button>
        </div>
      </form>
    </div>
  </div>

  <!-- SCRIPT -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function logout() {
      if (confirm('Yakin ingin logout?')) {
        window.location.href = "logout.php";
      }
    }

    // Data rapat untuk edit
    const rapatData = {
      <?php 
      mysqli_data_seek($query_rapat, 0);
      $rapat_arr = [];
      while ($r = mysqli_fetch_assoc($query_rapat)) {
        // Ambil peserta untuk rapat ini
        $id_r = $r['id_rapat'];
        $q_peserta = mysqli_query($koneksi, "SELECT id_pengguna FROM peserta_rapat WHERE id_rapat = $id_r");
        $peserta_ids = [];
        while ($p = mysqli_fetch_assoc($q_peserta)) {
          $peserta_ids[] = $p['id_pengguna'];
        }
        $r['peserta_ids'] = $peserta_ids;
        $rapat_arr[] = $r;
      }
      foreach ($rapat_arr as $index => $r) {
        echo $r['id_rapat'] . ': ' . json_encode($r);
        if ($index < count($rapat_arr) - 1) echo ',';
      }
      ?>
    };

    function editRapat(id) {
      const rapat = rapatData[id];
      if (!rapat) {
        alert('Data rapat tidak ditemukan');
        return;
      }

      // Isi form edit
      document.getElementById('edit_id_rapat').value = rapat.id_rapat;
      document.getElementById('edit_idRapat').value = rapat.kode_rapat;
      document.getElementById('edit_judul').value = rapat.judul_rapat;
      document.getElementById('edit_tanggal').value = rapat.tanggal_rapat;
      document.getElementById('edit_jam').value = rapat.jam_mulai;
      document.getElementById('edit_unit').value = rapat.unit;
      document.getElementById('edit_ruangan').value = rapat.ruangan;
      document.getElementById('edit_catatan').value = rapat.deskripsi || '';

      // Select peserta yang sudah ada
      const pesertaSelect = document.getElementById('edit_peserta');
      Array.from(pesertaSelect.options).forEach(option => {
        option.selected = rapat.peserta_ids.includes(parseInt(option.value));
      });

      // Tampilkan modal
      const modal = new bootstrap.Modal(document.getElementById('editModal'));
      modal.show();
    }
  </script>
</body>
</html>
