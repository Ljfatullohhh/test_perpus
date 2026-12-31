-- Database Sistem Informasi Perpustakaan SMP Negeri 12 Way Khilau
CREATE DATABASE IF NOT EXISTS perpustakaan_smp12
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpustakaan_smp12;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS detail_pengembalian;
DROP TABLE IF EXISTS pengembalian;
DROP TABLE IF EXISTS detail_peminjaman;
DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS peminjam;
DROP TABLE IF EXISTS rak;
DROP TABLE IF EXISTS kategori;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE kategori (
  id_kategori INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL UNIQUE,
  deskripsi TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE rak (
  id_rak INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_rak VARCHAR(30) NOT NULL UNIQUE,
  nama_rak VARCHAR(100) NOT NULL,
  keterangan TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE peminjam (
  id_peminjam INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_peminjam VARCHAR(150) NOT NULL,
  jenis_peminjam ENUM('Guru','Siswa') NOT NULL,
  nip VARCHAR(50) NULL,
  nis VARCHAR(50) NULL,
  kelas VARCHAR(50) NULL,
  no_telepon VARCHAR(30) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_nama_peminjam (nama_peminjam)
) ENGINE=InnoDB;

CREATE TABLE users (
  id_user INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_peminjam INT UNSIGNED NULL UNIQUE,
  nama_user VARCHAR(150) NOT NULL,
  username VARCHAR(60) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','guru') NOT NULL,
  status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_peminjam FOREIGN KEY (id_peminjam)
    REFERENCES peminjam(id_peminjam) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE buku (
  id_buku INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_kategori INT UNSIGNED NOT NULL,
  id_rak INT UNSIGNED NOT NULL,
  judul VARCHAR(200) NOT NULL,
  penulis VARCHAR(150) NOT NULL,
  penerbit VARCHAR(150) NULL,
  tahun_terbit YEAR NULL,
  isbn VARCHAR(30) NULL,
  deskripsi TEXT NULL,
  foto_sampul VARCHAR(255) NULL,
  stok_total INT UNSIGNED NOT NULL DEFAULT 0,
  stok_tersedia INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_buku_kategori FOREIGN KEY (id_kategori)
    REFERENCES kategori(id_kategori) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_buku_rak FOREIGN KEY (id_rak)
    REFERENCES rak(id_rak) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_judul (judul),
  INDEX idx_penulis (penulis)
) ENGINE=InnoDB;

CREATE TABLE peminjaman (
  id_peminjaman INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_peminjam INT UNSIGNED NOT NULL,
  id_user INT UNSIGNED NOT NULL,
  tanggal_pinjam DATE NOT NULL,
  tanggal_jatuh_tempo DATE NOT NULL,
  catatan TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pinjam_peminjam FOREIGN KEY (id_peminjam)
    REFERENCES peminjam(id_peminjam) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_pinjam_user FOREIGN KEY (id_user)
    REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_tanggal_tempo (tanggal_jatuh_tempo)
) ENGINE=InnoDB;

CREATE TABLE detail_peminjaman (
  id_detail_pinjam INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_peminjaman INT UNSIGNED NOT NULL,
  id_buku INT UNSIGNED NOT NULL,
  jumlah INT UNSIGNED NOT NULL,
  jumlah_dikembalikan INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_detail_pinjam_header FOREIGN KEY (id_peminjaman)
    REFERENCES peminjaman(id_peminjaman) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_detail_pinjam_buku FOREIGN KEY (id_buku)
    REFERENCES buku(id_buku) ON UPDATE CASCADE ON DELETE RESTRICT,
  UNIQUE KEY uq_pinjam_buku (id_peminjaman, id_buku)
) ENGINE=InnoDB;

CREATE TABLE pengembalian (
  id_pengembalian INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_peminjaman INT UNSIGNED NOT NULL,
  id_user INT UNSIGNED NOT NULL,
  tanggal_pengembalian DATE NOT NULL,
  catatan TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_kembali_pinjam FOREIGN KEY (id_peminjaman)
    REFERENCES peminjaman(id_peminjaman) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_kembali_user FOREIGN KEY (id_user)
    REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE detail_pengembalian (
  id_detail_pengembalian INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pengembalian INT UNSIGNED NOT NULL,
  id_detail_pinjam INT UNSIGNED NOT NULL,
  jumlah_dikembalikan INT UNSIGNED NOT NULL,
  kondisi_buku ENUM('Baik','Rusak','Hilang') NOT NULL DEFAULT 'Baik',
  catatan TEXT NULL,
  CONSTRAINT fk_detail_kembali_header FOREIGN KEY (id_pengembalian)
    REFERENCES pengembalian(id_pengembalian) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_detail_kembali_pinjam FOREIGN KEY (id_detail_pinjam)
    REFERENCES detail_peminjaman(id_detail_pinjam) ON UPDATE CASCADE ON DELETE RESTRICT,
  UNIQUE KEY uq_pengembalian_detail (id_pengembalian, id_detail_pinjam)
) ENGINE=InnoDB;

-- Akun demo. Ganti password setelah login pertama kali.
INSERT INTO peminjam (nama_peminjam, jenis_peminjam, nip)
VALUES ('Guru Demo', 'Guru', 'GURU-DEMO-001');

INSERT INTO users (id_peminjam, nama_user, username, password, role, status)
VALUES
(NULL, 'Administrator Perpustakaan', 'admin', '$2y$12$93xBxT6.HM4yklsgFeGLQukFn/A8/TkyAoA6A3YxTse.voy/mT3J.', 'admin', 'aktif'),
(1, 'Guru Demo', 'guru', '$2y$12$L9y19woNIOjPvqBOuycS4Ot/dq90ffSm.MLztc3xsaS/1pqJBVo6O', 'guru', 'aktif');

-- Data awal kategori dan rak agar siap dipakai pada tahap berikutnya.
INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Pengetahuan Umum', 'Buku pengetahuan umum'),
('Fiksi', 'Novel, cerpen, dan karya fiksi'),
('Pelajaran', 'Buku pelajaran sekolah');

INSERT INTO rak (kode_rak, nama_rak, keterangan) VALUES
('RAK-A', 'Rak A', 'Rak koleksi umum'),
('RAK-B', 'Rak B', 'Rak fiksi'),
('RAK-C', 'Rak C', 'Rak buku pelajaran');
