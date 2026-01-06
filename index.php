<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notulen - Notulis Digital Cerdas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold text-white" href="#home">
                <img src="./assets/logo.png" alt="Logo Notulen" class="logo me-2">
                Notulen
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">Cara Kerja</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a href="login.php" class="btn btn-outline-light px-4 rounded-pill">Masuk</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section id="home" class="hero d-flex align-items-center">
        <div class="container hero-item">
            <div class="row align-items-center g-4">
                <div class="col-md-6">
                    <h1 class="display-3 fw-bolder text-white mb-3 ">Rapat pintar, hasil nyata.</h1>
                    <p class="lead text-white mb-4">Notulen digital yang mengubah pembicaraan menjadi tindakan. Simpan,
                        kelola, dan bagikan hasil rapat Anda dengan mudah.</p>
                    <a href="register.php" class="btn btn-gradient btn-lg px-5 rounded-pill shadow">Coba Sekarang</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section id="features" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-6 fw-bold text-dark">Fitur Unggulan</h2>
                <p class="text-muted lead">Semua yang Anda butuhkan untuk manajemen rapat yang efisien.</p>
            </div>
            <div class="row g-4">
                <!-- Feature 1 -->
                <div class="col-md-4">
                    <div class="card feature-card border-0 shadow-sm h-100 p-4 hover-effect">
                        <div class="card-body text-center">
                            <div class="icon-circle bg-primary bg-opacity-10 text-primary mb-3 mx-auto rounded-circle d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i class="bi bi-pencil-square fs-2"></i>
                            </div>
                            <h4 class="fw-semibold mb-3">Pencatatan Mudah</h4>
                            <p class="text-muted">Catat poin penting, keputusan, dan tindak lanjut rapat dengan antarmuka yang intuitif dan cepat.</p>
                        </div>
                    </div>
                </div>
                <!-- Feature 2 -->
                <div class="col-md-4">
                    <div class="card feature-card border-0 shadow-sm h-100 p-4 hover-effect">
                        <div class="card-body text-center">
                            <div class="icon-circle bg-success bg-opacity-10 text-success mb-3 mx-auto rounded-circle d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i class="bi bi-file-earmark-pdf fs-2"></i>
                            </div>
                            <h4 class="fw-semibold mb-3">Ekspor PDF</h4>
                            <p class="text-muted">Unduh hasil notulen dalam format PDF siap cetak atau bagikan langsung kepada peserta rapat.</p>
                        </div>
                    </div>
                </div>
                <!-- Feature 3 -->
                <div class="col-md-4">
                    <div class="card feature-card border-0 shadow-sm h-100 p-4 hover-effect">
                        <div class="card-body text-center">
                            <div class="icon-circle bg-warning bg-opacity-10 text-warning mb-3 mx-auto rounded-circle d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i class="bi bi-search fs-2"></i>
                            </div>
                            <h4 class="fw-semibold mb-3">Pencarian Cepat</h4>
                            <p class="text-muted">Cari arsip notulen lama dengan mudah berdasarkan tanggal, judul, atau kata kunci.</p>
                        </div>
                    </div>
                </div>
                 <!-- Feature 4 -->
                 <div class="col-md-4">
                    <div class="card feature-card border-0 shadow-sm h-100 p-4 hover-effect">
                        <div class="card-body text-center">
                            <div class="icon-circle bg-info bg-opacity-10 text-info mb-3 mx-auto rounded-circle d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i class="bi bi-people fs-2"></i>
                            </div>
                            <h4 class="fw-semibold mb-3">Manajemen Peserta</h4>
                            <p class="text-muted">Kelola daftar hadir peserta rapat dan delegasikan tugas dengan fitur penanggung jawab.</p>
                        </div>
                    </div>
                </div>
                <!-- Feature 5 -->
                <div class="col-md-4">
                    <div class="card feature-card border-0 shadow-sm h-100 p-4 hover-effect">
                        <div class="card-body text-center">
                            <div class="icon-circle bg-danger bg-opacity-10 text-danger mb-3 mx-auto rounded-circle d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i class="bi bi-shield-lock fs-2"></i>
                            </div>
                            <h4 class="fw-semibold mb-3">Aman & Privat</h4>
                            <p class="text-muted">Data rapat Anda tersimpan dengan aman dan hanya dapat diakses oleh pengguna yang berwenang.</p>
                        </div>
                    </div>
                </div>
                <!-- Feature 6 -->
                <div class="col-md-4">
                    <div class="card feature-card border-0 shadow-sm h-100 p-4 hover-effect">
                        <div class="card-body text-center">
                            <div class="icon-circle bg-secondary bg-opacity-10 text-secondary mb-3 mx-auto rounded-circle d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i class="bi bi-clock-history fs-2"></i>
                            </div>
                            <h4 class="fw-semibold mb-3">Riwayat Lengkap</h4>
                            <p class="text-muted">Akses kembali riwayat rapat kapan saja untuk meninjau keputusan masa lalu.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS SECTION -->
    <section id="how-it-works" class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-6 fw-bold text-dark">Cara Kerja</h2>
                <p class="text-muted lead">Sederhana, cepat, dan efisien.</p>
            </div>
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <div class="position-relative mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto shadow" style="width: 80px; height: 80px; font-size: 2rem; font-weight: bold;">1</div>
                    </div>
                    <h4 class="fw-bold">Buat Akun</h4>
                    <p class="text-muted">Daftar dalam hitungan detik dan masuk ke dashboard Anda.</p>
                </div>
                <div class="col-md-4">
                    <div class="position-relative mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto shadow" style="width: 80px; height: 80px; font-size: 2rem; font-weight: bold;">2</div>
                    </div>
                    <h4 class="fw-bold">Catat Rapat</h4>
                    <p class="text-muted">Mulai rapat baru, catat poin penting, dan tandai keputusan.</p>
                </div>
                <div class="col-md-4">
                    <div class="position-relative mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto shadow" style="width: 80px; height: 80px; font-size: 2rem; font-weight: bold;">3</div>
                    </div>
                    <h4 class="fw-bold">Ekspor & Bagikan</h4>
                    <p class="text-muted">Unduh hasil notulen sebagai PDF dan bagikan ke tim Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section id="cta" class="cta-section py-5 text-white text-center">
        <div class="container position-relative z-1">
            <h2 class="fw-bold mb-3">Mulai Tingkatkan Produktivitas Rapat Anda</h2>
            <p class="lead mb-4">Bergabunglah sekarang dan rasakan kemudahan mengelola notulen rapat.</p>
            <a href="register.php" class="btn btn-light btn-lg rounded-pill px-5 shadow fw-bold text-primary hover-scale">Daftar Gratis</a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer py-4">
        <div class="container text-center text-white">
            <div class="mb-3">
                <a href="#" class="text-light text-decoration-none mx-2">Kebijakan Privasi</a> |
                <a href="#" class="text-light text-decoration-none mx-2">Syarat & Ketentuan</a> |
                <a href="#" class="text-light text-decoration-none mx-2">Hubungi Kami</a>
            </div>
            <p class="mb-0 small">&copy; 2025 Notulen. Semua Hak Dilindungi.</p>
        </div>
    </footer>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>