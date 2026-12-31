SISTEM INFORMASI PERPUSTAKAAN SMP NEGERI 12 WAY KHILAU
TAHAP 2 - KONFIGURASI, DATABASE, LOGIN, DAN HAK AKSES

PERSYARATAN
- XAMPP dengan PHP 8.x
- MySQL/MariaDB aktif
- Browser modern
- Koneksi internet untuk memuat Bootstrap, Bootstrap Icons, dan SweetAlert2 dari CDN

CARA INSTALASI
1. Ekstrak folder perpustakaan_smp12 ke C:\xampp\htdocs\
2. Buka XAMPP Control Panel, jalankan Apache dan MySQL.
3. Buka http://localhost/phpmyadmin
4. Pilih Import, lalu pilih file database.sql dari folder proyek.
5. Pastikan nama database perpustakaan_smp12 sudah terbentuk.
6. Buka http://localhost/perpustakaan_smp12/

AKUN DEMO
Admin/Petugas:
  Username: admin
  Password: admin123

Guru:
  Username: guru
  Password: guru123

CATATAN
- Akun demo hanya untuk pengujian lokal. Ganti password sebelum digunakan sungguhan.
- Jika MySQL menggunakan password atau port khusus, sesuaikan config/database.php.
- Jika nama folder proyek diubah, sesuaikan BASE_URL pada config/app.php.
- Katalog publik saat ini berupa kerangka halaman. Fitur katalog, pencarian, dan detail buku dibuat pada Tahap 5.
- Menu yang bertanda Tahap 4/6/8 adalah penanda modul yang akan dibuat pada tahap berikutnya.
- Jangan menghapus file/folder yang sudah ada ketika melanjutkan tahap pengembangan.


TAHAP 4 - DATA MASTER
---------------------
Modul yang tersedia:
- admin/kategori/index.php : tambah, ubah, daftar, dan hapus kategori.
- admin/rak/index.php : tambah, ubah, daftar, dan hapus rak.
- admin/buku/index.php : tambah, ubah, cari, filter, foto sampul, dan hapus buku.
- admin/peminjam/index.php : tambah, ubah, cari, filter, dan hapus data guru/siswa.

Tidak perlu import database.sql ulang. Tahap 4 menggunakan struktur database yang sama.
Foto sampul disimpan di uploads/buku/ (JPG, PNG, WEBP maksimal 2 MB).
Data kategori/rak yang telah dipakai buku tidak dapat dihapus. Buku dengan riwayat peminjaman tidak dapat dihapus. Peminjam yang telah terhubung dengan akun guru atau transaksi juga tidak dapat dihapus.


TAHAP 6 - TRANSAKSI PEMINJAMAN DAN PENGEMBALIAN
Admin: menu Peminjaman mencatat transaksi multi-buku, tanggal pinjam/jatuh tempo, catatan, dan mengurangi stok tersedia otomatis.
Admin: menu Pengembalian mencatat pengembalian sebagian/seluruh buku dengan kondisi Baik, Rusak, atau Hilang.
Guru: menu Riwayat Peminjaman menampilkan transaksi berdasarkan id_peminjam yang terhubung dengan akun guru.
Tidak perlu import database.sql ulang. Struktur database Tahap 5 sudah memuat tabel peminjaman/pengembalian.
Backup folder proyek dan database. Ekstrak ZIP lalu salin folder perpustakaan_smp12 ke C:\xampp\htdocs dan overwrite file yang diminta.
Aturan stok: Baik menambah stok tersedia; Rusak tidak menambah stok tersedia; Hilang mengurangi stok total. Cek jumlah belum kembali sebelum menyimpan.
Uji: pinjam buku dan cek stok berkurang; catat pengembalian sebagian; cek outstanding; kembalikan sisa dengan kondisi berbeda dan cek stok.


TAHAP 7 - MONITORING STOK DAN KETERLAMBATAN
Fitur tambahan:
- Menu Admin > Monitoring Stok: ringkasan total judul, total eksemplar, stok tersedia, stok dipinjam/tidak tersedia, stok habis, dan stok menipis.
- Batas stok menipis ditetapkan 1-2 eksemplar tersedia.
- Menu Admin > Keterlambatan: daftar transaksi terlambat yang masih aktif, transaksi yang jatuh tempo dalam 0-3 hari, dan riwayat transaksi selesai yang dikembalikan setelah jatuh tempo.
- Tidak ada perubahan struktur database dan tidak perlu import SQL.
Pemasangan: backup proyek, ekstrak ZIP, lalu salin/replace folder perpustakaan_smp12 ke C:\xampp\htdocs\. Pertahankan database yang sudah digunakan.


FITUR TAMBAHAN TAHAP 7 - BUKU HILANG DITEMUKAN KEMBALI
1. Import file database_tahap7_penemuan.sql melalui phpMyAdmin pada database perpustakaan_smp12.
2. Jangan import ulang database.sql atau perpustakaan_smp12.sql karena file tersebut membuat ulang tabel dan dapat menghapus data.
3. Login sebagai Admin, lalu buka menu Buku Hilang Ditemukan.
4. Isi jumlah, tanggal, kondisi (Baik/Rusak), dan catatan jika ada.
5. Kondisi Baik menambah stok_total dan stok_tersedia. Kondisi Rusak hanya menambah stok_total.
6. Sistem membatasi jumlah yang dicatat agar tidak melebihi jumlah yang pernah dilaporkan hilang dan belum ditemukan.


TAHAP 8 - STATISTIK DAN LAPORAN
--------------------------------
Modul Admin > Statistik & Laporan menyediakan:
- Ringkasan total judul buku, total eksemplar, stok tersedia, peminjaman aktif, dan transaksi terlambat.
- Grafik tren jumlah transaksi peminjaman dan pengembalian selama enam bulan terakhir.
- Laporan data buku, peminjaman, pengembalian, keterlambatan, dan buku hilang yang ditemukan kembali.
- Filter tanggal untuk laporan transaksi. Laporan data buku menampilkan seluruh koleksi.
- Ekspor Excel menggunakan file CSV UTF-8 yang dapat dibuka di Microsoft Excel atau LibreOffice Calc.
- Cetak / Simpan PDF melalui dialog cetak browser (pilih printer "Save as PDF" / "Microsoft Print to PDF").

Pemasangan Tahap 8:
1. Backup folder proyek terlebih dahulu.
2. Ekstrak ZIP Tahap 8.
3. Salin folder perpustakaan_smp12 ke C:\xampp\htdocs\ dan izinkan replace file.
4. Tidak perlu import database.sql atau SQL tambahan untuk Tahap 8.
5. Jika fitur Buku Hilang Ditemukan digunakan, pastikan database_tahap7_penemuan.sql dari tahap sebelumnya sudah dijalankan satu kali.
6. Login Admin > Statistik & Laporan.
