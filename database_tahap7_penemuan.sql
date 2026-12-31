-- Jalankan sekali pada database perpustakaan_smp12 yang sudah digunakan.
-- Script ini hanya menambahkan tabel baru dan tidak menghapus/mengubah data lama.
USE perpustakaan_smp12;

CREATE TABLE IF NOT EXISTS penemuan_buku (
  id_penemuan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_detail_pengembalian INT UNSIGNED NOT NULL,
  id_user INT UNSIGNED NOT NULL,
  tanggal_ditemukan DATE NOT NULL,
  jumlah_ditemukan INT UNSIGNED NOT NULL,
  kondisi_ditemukan ENUM('Baik','Rusak') NOT NULL,
  catatan TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_penemuan_detail_kembali FOREIGN KEY (id_detail_pengembalian)
    REFERENCES detail_pengembalian(id_detail_pengembalian) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_penemuan_user FOREIGN KEY (id_user)
    REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_penemuan_tanggal (tanggal_ditemukan)
) ENGINE=InnoDB;
