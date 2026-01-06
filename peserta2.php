<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id_pengguna = $_SESSION['id_pengguna'];

#Handle konfirmasi kehadiran
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $id_rapat = (int)($_POST['id_rapat'] ?? 0);
    $status = mysqli_real_escape_string($koneksi, $_POST['status'] ?? '');
    
#Update status kehadiran
    $query_update = "UPDATE peserta_rapat 
                     SET status_kehadiran = '$status', waktu_konfirmasi = NOW() 
                     WHERE id_rapat = $id_rapat AND id_pengguna = $id_pengguna";
    
    if (mysqli_query($koneksi, $query_update)) {
        header("Location: peserta2.php?success=1");
        exit;
    }
}

#Ambil rapat yang akan datang dimana user adalah peserta
$query_rapat = mysqli_query($koneksi, "
    SELECT r.*, 
           pr.status_kehadiran,
           pr.id_peserta_rapat
    FROM peserta_rapat pr
    JOIN rapat r ON r.id_rapat = pr.id_rapat
    WHERE pr.id_pengguna = $id_pengguna
    AND (r.tanggal_rapat >= CURDATE() OR r.status_rapat = 'berlangsung')
    AND r.status_rapat IN ('menunggu', 'berlangsung')
    ORDER BY r.tanggal_rapat ASC, r.jam_mulai ASC
");
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notulen</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.3.4/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" href="styles3.css">
</head>

<body>
    <div class="wrapper">
        <aside id="sidebar">
            <div class="d-flex">
                <button class="toggle-sidebar" type="button">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="sidebar-logo">
                    <a href="#">NotulenQy</a>
                </div>
            </div>
            <ul class="sidebar-nav">
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link active">
                        <i class="fa-solid fa-book"></i>
                        <span>Agenda NotulenQy</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="peserta1.php" class="sidebar-link">
                        <i class="fa-solid fa-note-sticky"></i>
                        <span>Riwayat NotulenQy</span>
                    </a>
                </li>   
            </ul>
            <div class="sidebar-footer">
                <a href="logout.php" class="sidebar-link" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </aside>
        <div class="main">
            <main class="content px-3 py-4">
                <div class="notulen bg-light">
                    <div class="judul">
                        <h2>Agenda NotulenQy</h2>
                    </div>
                    <?php if (isset($_GET['success'])) : ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Status kehadiran berhasil diperbarui!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>
                    <table id="example" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>Judul Rapat</th>
                                <th>Tanggal Rapat</th>
                                <th>Jam Rapat</th>
                                <th>Unit</th>
                                <th>Ruangan</th>
                                <th class="text-center">Status Rapat</th>
                                <th class="text-center">Konfirmasi Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while ($rapat = mysqli_fetch_assoc($query_rapat)) : 
                                $status_class = [
                                    'menunggu' => 'warning',
                                    'berlangsung' => 'info',
                                    'selesai' => 'success',
                                    'dibatalkan' => 'danger'
                                ];
                                $bg_class = $status_class[$rapat['status_rapat']] ?? 'secondary';
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= htmlspecialchars($rapat['judul_rapat']) ?></td>
                                <td><?= date('d-m-Y', strtotime($rapat['tanggal_rapat'])) ?></td>
                                <td><?= date('H:i', strtotime($rapat['jam_mulai'])) ?> WIB</td>
                                <td><?= htmlspecialchars($rapat['unit']) ?></td>
                                <td><?= htmlspecialchars($rapat['ruangan']) ?></td>
                                <td class="text-center">
                                    <p class="bg-<?= $bg_class ?> rounded py-1 mb-0 w-75 mx-auto text-white"><?= ucfirst($rapat['status_rapat']) ?></p>
                                </td>
                                <td class="text-center">
                                    <?php 
                                    $status_badge = [
                                        'hadir' => 'success',
                                        'tidak_hadir' => 'danger',
                                        'izin' => 'warning',
                                        'belum_konfirmasi' => 'secondary'
                                    ];
                                    $badge_class = $status_badge[$rapat['status_kehadiran'] ?? 'belum_konfirmasi'] ?? 'secondary';
                                    ?>
                                    <?php if ($rapat['status_kehadiran'] === null || $rapat['status_kehadiran'] === 'belum_konfirmasi') : ?>
                                    <div class="btn-group" role="group">
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="konfirmasi">
                                            <input type="hidden" name="id_rapat" value="<?= $rapat['id_rapat'] ?>">
                                            <input type="hidden" name="status" value="hadir">
                                            <button type="submit" class="btn btn-success btn-sm" title="Hadir">
                                                <i class="fa-solid fa-check"></i> Hadir
                                            </button>
                                        </form>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="konfirmasi">
                                            <input type="hidden" name="id_rapat" value="<?= $rapat['id_rapat'] ?>">
                                            <input type="hidden" name="status" value="tidak_hadir">
                                            <button type="submit" class="btn btn-danger btn-sm" title="Tidak Hadir">
                                                <i class="fa-solid fa-xmark"></i> Tidak
                                            </button>
                                        </form>
                                    </div>
                                    <?php else : ?>
                                    <span class="badge bg-<?= $badge_class ?>"><?= ucfirst(str_replace('_', ' ', $rapat['status_kehadiran'])) ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if (mysqli_num_rows($query_rapat) === 0) : ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="fa-solid fa-inbox" style="font-size: 2rem;"></i>
                                    <p class="mb-0 mt-2">Tidak ada rapat mendatang.</p>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
    <script src="script2.js"></script>
</body>

</html>