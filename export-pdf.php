<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id_rapat = isset($_GET['id']) ? (int)$_GET['id'] : 0;

#Ambil data rapat dan notulen
$query = mysqli_query($koneksi, "
    SELECT r.*, 
           n.agenda, n.isi_notulen, n.keputusan, n.tindak_lanjut,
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

#Ambil peserta
$query_peserta = mysqli_query($koneksi, "
    SELECT pr.status_kehadiran, pg.nama
    FROM peserta_rapat pr
    JOIN pengguna pg ON pr.id_pengguna = pg.id_pengguna
    WHERE pr.id_rapat = $id_rapat AND pr.status_kehadiran = 'hadir'
    ORDER BY pg.nama
");

#Set header untuk PDF
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Notulen - <?= htmlspecialchars($data['judul_rapat']) ?></title>
    <style>
        @page {
            margin: 2cm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 18pt;
            text-transform: uppercase;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 14pt;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 5px;
            vertical-align: top;
        }
        .info-table .label {
            width: 150px;
            font-weight: bold;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-weight: bold;
            font-size: 13pt;
            margin-bottom: 10px;
            padding: 5px;
            background-color: #f0f0f0;
            border-left: 4px solid #333;
        }
        .content {
            text-align: justify;
            padding: 10px;
        }
        .peserta-list {
            columns: 2;
            -webkit-columns: 2;
            -moz-columns: 2;
        }
        .footer {
            margin-top: 50px;
        }
        .signature-box {
            width: 45%;
            float: right;
            text-align: center;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="no-print" style="background: #333; color: white; padding: 10px; text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 14pt; cursor: pointer;">🖨️ Cetak PDF</button>
        <button onclick="window.close()" style="padding: 10px 20px; font-size: 14pt; cursor: pointer; margin-left: 10px;">❌ Tutup</button>
    </div>

    <div class="header">
        <h1>Notulen Rapat</h1>
        <h2><?= htmlspecialchars($data['judul_rapat']) ?></h2>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">Kode Rapat</td>
            <td>: <?= htmlspecialchars($data['kode_rapat']) ?></td>
        </tr>
        <tr>
            <td class="label">Tanggal</td>
            <td>: <?= date('d F Y', strtotime($data['tanggal_rapat'])) ?></td>
        </tr>
        <tr>
            <td class="label">Waktu</td>
            <td>: <?= date('H:i', strtotime($data['jam_mulai'])) ?> 
                <?= $data['jam_selesai'] ? ' - ' . date('H:i', strtotime($data['jam_selesai'])) : '' ?> WIB</td>
        </tr>
        <tr>
            <td class="label">Tempat</td>
            <td>: <?= htmlspecialchars($data['ruangan']) ?></td>
        </tr>
        <tr>
            <td class="label">Unit</td>
            <td>: <?= htmlspecialchars($data['unit']) ?></td>
        </tr>
        <tr>
            <td class="label">Notulis</td>
            <td>: <?= htmlspecialchars($data['nama_notulis'] ?? '-') ?></td>
        </tr>
    </table>

    <?php if ($data['agenda']) : ?>
    <div class="section">
        <div class="section-title">AGENDA RAPAT</div>
        <div class="content">
            <?= nl2br(htmlspecialchars($data['agenda'])) ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="section">
        <div class="section-title">PESERTA YANG HADIR</div>
        <div class="content peserta-list">
            <?php 
            $no = 1;
            while ($peserta = mysqli_fetch_assoc($query_peserta)) : 
            ?>
            <?= $no++ ?>. <?= htmlspecialchars($peserta['nama']) ?><br>
            <?php endwhile; ?>
        </div>
    </div>

    <?php if ($data['isi_notulen']) : ?>
    <div class="section">
        <div class="section-title">ISI NOTULEN</div>
        <div class="content">
            <?= nl2br(htmlspecialchars($data['isi_notulen'])) ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($data['keputusan']) : ?>
    <div class="section">
        <div class="section-title">KEPUTUSAN RAPAT</div>
        <div class="content">
            <?= nl2br(htmlspecialchars($data['keputusan'])) ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($data['tindak_lanjut']) : ?>
    <div class="section">
        <div class="section-title">TINDAK LANJUT</div>
        <div class="content">
            <?= nl2br(htmlspecialchars($data['tindak_lanjut'])) ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="footer">
        <div class="signature-box">
            <p>Notulis,</p>
            <br><br><br>
            <p style="text-decoration: underline; font-weight: bold;">
                <?= htmlspecialchars($data['nama_notulis'] ?? '_______________') ?>
            </p>
        </div>
    </div>

    <script>
        // Auto print ketika halaman dimuat (opsional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
