SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database : notulen
--

-- TABEL 1: PENGGUNA (Users)
CREATE TABLE pengguna (
    id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    nama_pengguna VARCHAR(50) UNIQUE NOT NULL,
    kata_sandi VARCHAR(255) NOT NULL,
    role ENUM('admin', 'notulis', 'peserta') NOT NULL,
    email VARCHAR(100),
    foto_profil VARCHAR(255) DEFAULT 'default.jpg',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- TABEL 2: RAPAT (Meetings)
CREATE TABLE rapat (
    id_rapat INT AUTO_INCREMENT PRIMARY KEY,
    kode_rapat VARCHAR(20) UNIQUE NOT NULL,
    judul_rapat VARCHAR(200) NOT NULL,
    tanggal_rapat DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME,
    unit VARCHAR(50) NOT NULL,
    ruangan VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    status_rapat ENUM('menunggu', 'berlangsung', 'selesai', 'dibatalkan') DEFAULT 'menunggu',
    id_notulis INT,
    dibuat_oleh INT,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_notulis) REFERENCES pengguna(id_pengguna) ON DELETE SET NULL,
    FOREIGN KEY (dibuat_oleh) REFERENCES pengguna(id_pengguna) ON DELETE SET NULL,
    INDEX idx_tanggal (tanggal_rapat),
    INDEX idx_status (status_rapat),
    INDEX idx_unit (unit)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- TABEL 3: NOTULEN (Meeting Minutes)
CREATE TABLE notulen (
    id_notulen INT AUTO_INCREMENT PRIMARY KEY,
    id_rapat INT NOT NULL,
    agenda TEXT NOT NULL,
    isi_notulen LONGTEXT NOT NULL,
    keputusan TEXT,
    tindak_lanjut TEXT,
    lampiran VARCHAR(255),
    dibuat_oleh INT,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rapat) REFERENCES rapat(id_rapat) ON DELETE CASCADE,
    FOREIGN KEY (dibuat_oleh) REFERENCES pengguna(id_pengguna) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- TABEL 4: PESERTA RAPAT (Meeting Participants)
CREATE TABLE peserta_rapat (
    id_peserta_rapat INT AUTO_INCREMENT PRIMARY KEY,
    id_rapat INT NOT NULL,
    id_pengguna INT NOT NULL,
    status_kehadiran ENUM('hadir', 'tidak_hadir', 'izin', 'belum_konfirmasi') DEFAULT 'belum_konfirmasi',
    waktu_konfirmasi TIMESTAMP NULL,
    keterangan VARCHAR(255),
    FOREIGN KEY (id_rapat) REFERENCES rapat(id_rapat) ON DELETE CASCADE,
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna) ON DELETE CASCADE,
    UNIQUE KEY unique_peserta (id_rapat, id_pengguna)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE catatan_rapat (
    id_catatan INT AUTO_INCREMENT PRIMARY KEY,
    id_notulen INT NOT NULL,
    poin_pembahasan TEXT NOT NULL,
    waktu_catat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    urutan INT DEFAULT 1,
    FOREIGN KEY (id_notulen) REFERENCES notulen(id_notulen) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE agenda_rapat (
    id_agenda INT AUTO_INCREMENT PRIMARY KEY,
    id_rapat INT NOT NULL,
    judul_agenda VARCHAR(200) NOT NULL,
    deskripsi_agenda TEXT,
    urutan INT DEFAULT 1,
    durasi_estimasi INT COMMENT 'dalam menit',
    penanggung_jawab INT,
    FOREIGN KEY (id_rapat) REFERENCES rapat(id_rapat) ON DELETE CASCADE,
    FOREIGN KEY (penanggung_jawab) REFERENCES pengguna(id_pengguna) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tugas_rapat (
    id_tugas INT AUTO_INCREMENT PRIMARY KEY,
    id_rapat INT NOT NULL,
    deskripsi_tugas TEXT NOT NULL,
    id_penanggung_jawab INT,
    deadline DATE,
    status_tugas ENUM('belum_mulai', 'sedang_dikerjakan', 'selesai', 'terlambat') DEFAULT 'belum_mulai',
    prioritas ENUM('rendah', 'sedang', 'tinggi', 'urgent') DEFAULT 'sedang',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rapat) REFERENCES rapat(id_rapat) ON DELETE CASCADE,
    FOREIGN KEY (id_penanggung_jawab) REFERENCES pengguna(id_pengguna) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- DATA SAMPLE

-- Insert sample admin (password: admin123)
INSERT INTO pengguna (nama, nama_pengguna, kata_sandi, role, email) VALUES
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'admin@notulen.com'),
('Budi Santoso', 'notulis1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'notulis', 'budi@notulen.com'),
('Ani Wijaya', 'peserta1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'peserta', 'ani@notulen.com'),
('Dedi Saputra', 'peserta2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'peserta', 'dedi@notulen.com');

-- Insert sample rapat
INSERT INTO rapat (kode_rapat, judul_rapat, tanggal_rapat, jam_mulai, jam_selesai, unit, ruangan, deskripsi, status_rapat, id_notulis, dibuat_oleh) VALUES
('RPT-001', 'Rapat Lomba', '2025-09-25', '10:00:00', '12:00:00', 'KUAS', 'Ruang GU 702', 'Rapat persiapan lomba', 'selesai', 2, 1),
('RPT-002', 'Rapat Koordinasi', '2025-09-30', '09:00:00', '11:00:00', 'TI', 'Ruang GU 703', 'Koordinasi project', 'selesai', 2, 1),
('RPT-003', 'Rapat Evaluasi', '2025-10-10', '08:00:00', '10:00:00', 'MI', 'Ruang GU 701', 'Evaluasi semester', 'selesai', 2, 1),
('RPT-004', 'Rapat Proyek', '2025-10-20', '10:00:00', '12:00:00', 'TE', 'Ruang GU 705', 'Pembahasan proyek baru', 'selesai', 2, 1),
('RPT-005', 'Rapat Planning', '2025-12-25', '12:00:00', '14:00:00', 'KUAS', 'Ruang GU 702', 'Planning untuk tahun depan', 'menunggu', 2, 1),
('RPT-006', 'Rapat Teknis', '2026-01-02', '15:00:00', '17:00:00', 'KUAS', 'Ruang TA 11.2', 'Pembahasan teknis', 'dibatalkan', 2, 1),
('RPT-007', 'Rapat Review', '2025-12-18', '17:00:00', '19:00:00', 'KUAS', 'Ruang TA 10.4', 'Review progress', 'menunggu', 2, 1);

-- Insert sample peserta rapat
INSERT INTO peserta_rapat (id_rapat, id_pengguna, status_kehadiran, waktu_konfirmasi) VALUES
(1, 2, 'hadir', NOW()),
(1, 3, 'hadir', NOW()),
(1, 4, 'tidak_hadir', NOW()),
(2, 2, 'hadir', NOW()),
(2, 3, 'hadir', NOW()),
(3, 2, 'hadir', NOW()),
(3, 4, 'hadir', NOW()),
(4, 2, 'hadir', NOW()),
(4, 3, 'hadir', NOW()),
(4, 4, 'hadir', NOW());

-- Insert sample notulen
INSERT INTO notulen (id_rapat, agenda, isi_notulen, keputusan, tindak_lanjut, dibuat_oleh) VALUES
(1, 'Persiapan Lomba', 'Rapat membahas persiapan lomba yang akan diadakan bulan depan. Dihadiri oleh semua anggota tim.', 'Lomba dilaksanakan tanggal 15 Oktober 2025', 'Setiap divisi menyiapkan proposal masing-masing', 2),
(2, 'Koordinasi Project', 'Membahas timeline dan pembagian tugas project semester ini.', 'Project dibagi menjadi 4 fase', 'Meeting lanjutan minggu depan', 2);
