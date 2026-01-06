<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id_rapat = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_role = $_SESSION['role'];

#Jika peserta, cek apakah dia terdaftar di rapat ini
if ($user_role === 'peserta') {
    $id_pengguna = $_SESSION['id_pengguna'];
    $cek_peserta = mysqli_query($koneksi, "SELECT * FROM peserta_rapat WHERE id_rapat = $id_rapat AND id_pengguna = $id_pengguna");
    
    if (mysqli_num_rows($cek_peserta) === 0) {
        die("<div class='alert alert-danger m-5'>Anda tidak memiliki akses ke rapat ini!</div>");
    }
}

#Ambil data rapat dan notulen
$query = mysqli_query($koneksi, "
    SELECT r.*, 
           n.id_notulen, n.agenda, n.isi_notulen, n.keputusan, n.tindak_lanjut, n.lampiran,
           p.nama as nama_notulis
    FROM rapat r
    LEFT JOIN notulen n ON r.id_rapat = n.id_rapat
    LEFT JOIN pengguna p ON r.id_notulis = p.id_pengguna
    WHERE r.id_rapat = $id_rapat
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Rapat tidak ditemukan!");
}

#Ambil peserta rapat
$query_peserta = mysqli_query($koneksi, "
    SELECT pr.*, pg.nama, pg.email
    FROM peserta_rapat pr
    JOIN pengguna pg ON pr.id_pengguna = pg.id_pengguna
    WHERE pr.id_rapat = $id_rapat
    ORDER BY pr.status_kehadiran, pg.nama
");

#Ambil hanya pengguna dengan role peserta untuk dropdown tambah peserta
$query_all_users = mysqli_query($koneksi, "
    SELECT id_pengguna, nama, email
    FROM pengguna 
    WHERE role = 'peserta' 
    AND id_pengguna NOT IN (
        SELECT id_pengguna FROM peserta_rapat WHERE id_rapat = $id_rapat
    )
    ORDER BY nama ASC
");

$is_notulis = ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'notulis');

#Handle form simpan/update notulen
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'simpan_notulen') {
        $agenda = mysqli_real_escape_string($koneksi, $_POST['agenda'] ?? '');
        $isi_notulen = mysqli_real_escape_string($koneksi, $_POST['isi_notulen'] ?? '');
        $keputusan = mysqli_real_escape_string($koneksi, $_POST['keputusan'] ?? '');
        $tindak_lanjut = mysqli_real_escape_string($koneksi, $_POST['tindak_lanjut'] ?? '');
        
        if ($data['id_notulen']) {
            #Update
            $query_save = "UPDATE notulen SET 
                           agenda = '$agenda',
                           isi_notulen = '$isi_notulen',
                           keputusan = '$keputusan',
                           tindak_lanjut = '$tindak_lanjut'
                           WHERE id_notulen = {$data['id_notulen']}";
        } else {
            #Insert
            $query_save = "INSERT INTO notulen (id_rapat, agenda, isi_notulen, keputusan, tindak_lanjut, dibuat_oleh) 
                           VALUES ($id_rapat, '$agenda', '$isi_notulen', '$keputusan', '$tindak_lanjut', {$_SESSION['id_pengguna']})";
        }
        
        if (mysqli_query($koneksi, $query_save)) {
            header("Location: detail-notulen.php?id=$id_rapat&success=1");
            exit;
        }
    } elseif ($_POST['action'] === 'update_status_rapat' && $is_notulis) {
        $status_rapat = mysqli_real_escape_string($koneksi, $_POST['status_rapat'] ?? 'menunggu');
        
        $query_update_status = "UPDATE rapat SET status_rapat = '$status_rapat' WHERE id_rapat = $id_rapat";
        
        if (mysqli_query($koneksi, $query_update_status)) {
            header("Location: detail-notulen.php?id=$id_rapat&success=status_rapat");
            exit;
        }
    } elseif ($_POST['action'] === 'update_kehadiran' && $is_notulis) {
        $id_peserta_rapat = (int)($_POST['id_peserta_rapat'] ?? 0);
        $status = mysqli_real_escape_string($koneksi, $_POST['status'] ?? 'belum_konfirmasi');
        
        $query_update = "UPDATE peserta_rapat SET 
                        status_kehadiran = '$status',
                        waktu_konfirmasi = NOW()
                        WHERE id_peserta_rapat = $id_peserta_rapat AND id_rapat = $id_rapat";
        
        if (mysqli_query($koneksi, $query_update)) {
            header("Location: detail-notulen.php?id=$id_rapat&success=kehadiran");
            exit;
        }
    } elseif ($_POST['action'] === 'tambah_peserta' && $is_notulis) {
        $id_pengguna = (int)($_POST['id_pengguna'] ?? 0);
        
        $query_tambah = "INSERT INTO peserta_rapat (id_rapat, id_pengguna, status_kehadiran) 
                        VALUES ($id_rapat, $id_pengguna, 'belum_konfirmasi')
                        ON DUPLICATE KEY UPDATE status_kehadiran = status_kehadiran";
        
        if (mysqli_query($koneksi, $query_tambah)) {
            header("Location: detail-notulen.php?id=$id_rapat&success=peserta_ditambahkan");
            exit;
        }
    } elseif ($_POST['action'] === 'hapus_peserta' && $is_notulis) {
        $id_peserta_rapat = (int)($_POST['id_peserta_rapat'] ?? 0);
        
        $query_hapus = "DELETE FROM peserta_rapat WHERE id_peserta_rapat = $id_peserta_rapat AND id_rapat = $id_rapat";
        
        if (mysqli_query($koneksi, $query_hapus)) {
            header("Location: detail-notulen.php?id=$id_rapat&success=peserta_dihapus");
            exit;
        }
    }
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail Notulen - <?= htmlspecialchars($data['judul_rapat']) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="styles2.css" rel="stylesheet">
  <style>
    .card {
      border-radius: 12px;
      border: none;
    }
    .card-header {
      border-radius: 12px 12px 0 0 !important;
      padding: 1.25rem;
    }
    .info-badge {
      display: inline-block;
      padding: 0.5rem 1rem;
      background: #f8f9fa;
      border-radius: 8px;
      margin-bottom: 0.75rem;
    }
    .participant-item {
      transition: all 0.2s ease;
      border-radius: 8px;
      margin-bottom: 0.5rem;
    }
    .participant-item:hover {
      background-color: #f8f9fa;
    }
    .status-dropdown {
      min-width: 140px;
    }
    .content-section {
      background: #ffffff;
      padding: 1.5rem;
      border-radius: 10px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
      margin-bottom: 1.5rem;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Detail Notulen</a>
      <div class="d-flex ms-auto">
        <?php 
        if ($user_role === 'peserta') {
          echo '<a href="peserta1.php" class="btn btn-outline-light btn-sm me-2">Kembali</a>';
        } else {
          echo '<a href="notulens.php" class="btn btn-outline-light btn-sm me-2">Kembali</a>';
        }
        ?>
        <button class="btn btn-outline-light btn-sm" onclick="logout()">Keluar</button>
      </div>
    </div>
  </nav>

  <div class="container-fluid py-4" style="background: #f5f7fa; min-height: 100vh;">
    <div class="row">
      <div class="col-lg-8 mb-4">
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="bi bi-file-text"></i> <?= htmlspecialchars($data['judul_rapat']) ?></h4>
          </div>
          <div class="card-body">
            <?php if (isset($_GET['success'])) : ?>
            <div class="alert alert-success alert-dismissible fade show">
              <?php
                if ($_GET['success'] === 'kehadiran') {
                  echo 'Status kehadiran berhasil diperbarui!';
                } elseif ($_GET['success'] === 'peserta_ditambahkan') {
                  echo 'Peserta berhasil ditambahkan!';
                } elseif ($_GET['success'] === 'peserta_dihapus') {
                  echo 'Peserta berhasil dihapus!';
                } elseif ($_GET['success'] === 'status_rapat') {
                  echo 'Status rapat berhasil diperbarui!';
                } else {
                  echo 'Notulen berhasil disimpan!';
                }
              ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <div class="info-badge w-100">
                  <small class="text-muted d-block"><i class="bi bi-hash"></i> Kode Rapat</small>
                  <strong><?= htmlspecialchars($data['kode_rapat']) ?></strong>
                </div>
              </div>
              <div class="col-md-6">
                <div class="info-badge w-100">
                  <small class="text-muted d-block"><i class="bi bi-calendar3"></i> Tanggal</small>
                  <strong><?= date('d F Y', strtotime($data['tanggal_rapat'])) ?></strong>
                </div>
              </div>
              <div class="col-md-6">
                <div class="info-badge w-100">
                  <small class="text-muted d-block"><i class="bi bi-clock"></i> Waktu</small>
                  <strong><?= date('H:i', strtotime($data['jam_mulai'])) ?> 
                   <?= $data['jam_selesai'] ? ' - ' . date('H:i', strtotime($data['jam_selesai'])) : '' ?> WIB</strong>
                </div>
              </div>
              <div class="col-md-6">
                <div class="info-badge w-100">
                  <small class="text-muted d-block"><i class="bi bi-building"></i> Unit</small>
                  <strong><?= htmlspecialchars($data['unit']) ?></strong>
                </div>
              </div>
              <div class="col-md-6">
                <div class="info-badge w-100">
                  <small class="text-muted d-block"><i class="bi bi-door-open"></i> Ruangan</small>
                  <strong><?= htmlspecialchars($data['ruangan']) ?></strong>
                </div>
              </div>
              <div class="col-md-6">
                <div class="info-badge w-100">
                  <small class="text-muted d-block"><i class="bi bi-person-badge"></i> Notulis</small>
                  <strong><?= htmlspecialchars($data['nama_notulis'] ?? '-') ?></strong>
                </div>
              </div>
              <div class="col-md-6">
                <div class="info-badge w-100">
                  <small class="text-muted d-block"><i class="bi bi-flag"></i> Status Rapat</small>
                  <?php if ($is_notulis) : ?>
                  <form method="POST" class="d-inline-block">
                    <input type="hidden" name="action" value="update_status_rapat">
                    <select name="status_rapat" class="form-select form-select-sm" onchange="this.form.submit()" style="max-width: 200px;">
                      <option value="menunggu" <?= $data['status_rapat'] === 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                      <option value="berlangsung" <?= $data['status_rapat'] === 'berlangsung' ? 'selected' : '' ?>>Berlangsung</option>
                      <option value="selesai" <?= $data['status_rapat'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                      <option value="dibatalkan" <?= $data['status_rapat'] === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                    </select>
                  </form>
                  <?php else : 
                    $status_badges = [
                      'menunggu' => 'warning',
                      'berlangsung' => 'info',
                      'selesai' => 'success',
                      'dibatalkan' => 'danger'
                    ];
                    $badge_color = $status_badges[$data['status_rapat']] ?? 'secondary';
                  ?>
                  <span class="badge bg-<?= $badge_color ?>"><?= ucfirst($data['status_rapat']) ?></span>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <?php if ($data['deskripsi']) : ?>
            <div class="content-section">
              <h6 class="fw-bold mb-3"><i class="bi bi-info-circle"></i> Deskripsi Rapat</h6>
              <p class="mb-0"><?= nl2br(htmlspecialchars($data['deskripsi'])) ?></p>
            </div>
            <?php endif; ?>

            <form method="POST">
              <input type="hidden" name="action" value="simpan_notulen">
              
              <div class="content-section">
                <label class="form-label fw-bold mb-3"><i class="bi bi-list-check"></i> Agenda Rapat</label>
                <textarea name="agenda" class="form-control" rows="3" <?= !$is_notulis ? 'readonly' : '' ?> required><?= htmlspecialchars($data['agenda'] ?? '') ?></textarea>
              </div>

              <div class="content-section">
                <label class="form-label fw-bold mb-3"><i class="bi bi-journal-text"></i> Isi Notulen</label>
                <textarea name="isi_notulen" class="form-control" rows="8" <?= !$is_notulis ? 'readonly' : '' ?> required><?= htmlspecialchars($data['isi_notulen'] ?? '') ?></textarea>
              </div>

              <div class="content-section">
                <label class="form-label fw-bold mb-3"><i class="bi bi-clipboard-check"></i> Keputusan</label>
                <textarea name="keputusan" class="form-control" rows="4" <?= !$is_notulis ? 'readonly' : '' ?>><?= htmlspecialchars($data['keputusan'] ?? '') ?></textarea>
              </div>

              <div class="content-section">
                <label class="form-label fw-bold mb-3"><i class="bi bi-arrow-right-circle"></i> Tindak Lanjut</label>
                <textarea name="tindak_lanjut" class="form-control" rows="4" <?= !$is_notulis ? 'readonly' : '' ?>><?= htmlspecialchars($data['tindak_lanjut'] ?? '') ?></textarea>
              </div>

              <?php if ($is_notulis) : ?>
              <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                  <i class="bi bi-save"></i> Simpan Notulen
                </button>
              </div>
              <?php endif; ?>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card shadow-sm mb-4">
          <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-people"></i> Daftar Peserta</h5>
            <?php if ($is_notulis) : ?>
            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#tambahPesertaModal">
              <i class="bi bi-plus-circle"></i>
            </button>
            <?php endif; ?>
          </div>
          <div class="card-body p-0">
            <div class="list-group list-group-flush">
              <?php 
              $peserta_count = 0;
              mysqli_data_seek($query_peserta, 0);
              while ($peserta = mysqli_fetch_assoc($query_peserta)) : 
                $peserta_count++;
                $status_badge = [
                  'hadir' => 'success',
                  'tidak_hadir' => 'danger',
                  'izin' => 'warning',
                  'belum_konfirmasi' => 'secondary'
                ];
                $badge = $status_badge[$peserta['status_kehadiran']] ?? 'secondary';
                $status_text = [
                  'hadir' => 'Hadir',
                  'tidak_hadir' => 'Tidak Hadir',
                  'izin' => 'Izin',
                  'belum_konfirmasi' => 'Belum Konfirmasi'
                ];
              ?>
              <div class="list-group-item participant-item">
                <div class="d-flex justify-content-between align-items-start">
                  <div class="flex-grow-1">
                    <div class="fw-bold"><?= htmlspecialchars($peserta['nama']) ?></div>
                    <?php if ($peserta['email']) : ?>
                    <small class="text-muted"><i class="bi bi-envelope"></i> <?= htmlspecialchars($peserta['email']) ?></small>
                    <?php endif; ?>
                  </div>
                  <div class="text-end">
                    <?php if ($is_notulis) : ?>
                    <form method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">
                      <input type="hidden" name="action" value="hapus_peserta">
                      <input type="hidden" name="id_peserta_rapat" value="<?= $peserta['id_peserta_rapat'] ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus peserta">
                        <i class="bi bi-x-circle"></i>
                      </button>
                    </form>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="mt-2">
                  <?php if ($is_notulis) : ?>
                  <form method="POST" class="d-inline-block w-100">
                    <input type="hidden" name="action" value="update_kehadiran">
                    <input type="hidden" name="id_peserta_rapat" value="<?= $peserta['id_peserta_rapat'] ?>">
                    <div class="input-group input-group-sm">
                      <select name="status" class="form-select status-dropdown" onchange="this.form.submit()">
                        <option value="belum_konfirmasi" <?= $peserta['status_kehadiran'] === 'belum_konfirmasi' ? 'selected' : '' ?>>Belum Konfirmasi</option>
                        <option value="hadir" <?= $peserta['status_kehadiran'] === 'hadir' ? 'selected' : '' ?>>Hadir</option>
                        <option value="tidak_hadir" <?= $peserta['status_kehadiran'] === 'tidak_hadir' ? 'selected' : '' ?>>Tidak Hadir</option>
                        <option value="izin" <?= $peserta['status_kehadiran'] === 'izin' ? 'selected' : '' ?>>Izin</option>
                      </select>
                    </div>
                  </form>
                  <?php else : ?>
                  <span class="badge bg-<?= $badge ?>"><?= $status_text[$peserta['status_kehadiran']] ?></span>
                  <?php endif; ?>
                </div>
              </div>
              <?php endwhile; ?>
              
              <?php if ($peserta_count === 0) : ?>
              <div class="list-group-item text-center text-muted py-4">
                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                <p class="mb-0 mt-2">Belum ada peserta</p>
              </div>
              <?php endif; ?>
            </div>
          </div>
          <?php if ($peserta_count > 0) : ?>
          <div class="card-footer bg-light">
            <small class="text-muted">Total: <strong><?= $peserta_count ?> peserta</strong></small>
          </div>
          <?php endif; ?>
        </div>

        <div class="card shadow-sm">
          <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-download"></i> Ekspor</h5>
          </div>
          <div class="card-body">
            <a href="export-pdf.php?id=<?= $id_rapat ?>" class="btn btn-success w-100" target="_blank">
              <i class="bi bi-file-pdf"></i> Unduh PDF
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Tambah Peserta -->
  <?php if ($is_notulis) : ?>
  <div class="modal fade" id="tambahPesertaModal" tabindex="-1" aria-labelledby="tambahPesertaLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-info text-white">
          <h5 class="modal-title" id="tambahPesertaLabel"><i class="bi bi-person-plus"></i> Tambah Peserta</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="POST">
          <input type="hidden" name="action" value="tambah_peserta">
          <div class="modal-body">
            <div class="mb-3">
              <label for="id_pengguna" class="form-label">Pilih Peserta</label>
              <select name="id_pengguna" id="id_pengguna" class="form-select" required>
                <option value="">-- Pilih Peserta --</option>
                <?php while ($user = mysqli_fetch_assoc($query_all_users)) : ?>
                <option value="<?= $user['id_pengguna'] ?>">
                  <?= htmlspecialchars($user['nama']) ?><?= $user['email'] ? ' - ' . htmlspecialchars($user['email']) : '' ?>
                </option>
                <?php endwhile; ?>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-info text-white">Tambah Peserta</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function logout() {
      if (confirm('Yakin ingin logout?')) {
        window.location.href = "login.php?logout=1";
      }
    }
  </script>
</body>
</html>
