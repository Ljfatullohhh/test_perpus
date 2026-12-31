<?php
require_once __DIR__ . '/includes/auth.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(404); exit('Buku tidak ditemukan.'); }
$stmt = $pdo->prepare('SELECT b.*, k.nama_kategori, r.kode_rak, r.nama_rak FROM buku b JOIN kategori k ON k.id_kategori=b.id_kategori JOIN rak r ON r.id_rak=b.id_rak WHERE b.id_buku=:id LIMIT 1');
$stmt->execute(['id' => $id]);
$book = $stmt->fetch();
if (!$book) { http_response_code(404); exit('Buku tidak ditemukan.'); }
$pageTitle = 'Detail Buku';
$dashboard = is_logged_in() ? (($_SESSION['user']['role'] ?? '') === 'admin' ? 'admin/dashboard.php' : 'guru/dashboard.php') : 'login.php';
$cover = $book['foto_sampul'] ? url('uploads/buku/' . rawurlencode(basename($book['foto_sampul']))) : null;
?>
<!doctype html><html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($book['judul']) ?> | <?= e(APP_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head><body class="public-body">
<nav class="public-nav"><a class="brand" href="<?= url('index.php') ?>"><span class="brand-mark"><i class="bi bi-book-half"></i></span><span><strong>PERPUSTAKAAN</strong><small>SMP NEGERI 12 WAY KHILAU</small></span></a><div class="public-nav-actions"><a href="<?= url('index.php#katalog') ?>">Katalog</a><a class="btn btn-lime btn-sm px-3" href="<?= url($dashboard) ?>"><?= is_logged_in() ? 'Dashboard' : 'Login' ?></a></div></nav>
<main class="container book-detail-wrap"><a class="detail-back" href="<?= url('index.php#katalog') ?>"><i class="bi bi-arrow-left"></i> Kembali ke katalog</a><div class="book-detail-card">
<div class="detail-cover-wrap"><?php if ($cover): ?><img src="<?= e($cover) ?>" alt="Sampul <?= e($book['judul']) ?>" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'"><span class="detail-cover-fallback" style="display:none"><i class="bi bi-book"></i></span><?php else: ?><span class="detail-cover-fallback"><i class="bi bi-book"></i></span><?php endif; ?></div>
<div class="detail-content"><span class="detail-category"><?= e($book['nama_kategori']) ?></span><h1><?= e($book['judul']) ?></h1><p class="detail-author">Oleh <?= e($book['penulis']) ?></p>
<div class="detail-stock <?= (int)$book['stok_tersedia'] > 0 ? 'available' : 'unavailable' ?>"><i class="bi bi-circle-fill"></i> <?= (int)$book['stok_tersedia'] > 0 ? 'Buku tersedia' : 'Stok sedang habis' ?> <strong><?= (int)$book['stok_tersedia'] ?> / <?= (int)$book['stok_total'] ?></strong></div>
<h2>Informasi buku</h2><dl class="book-info-grid"><div><dt>Penerbit</dt><dd><?= e($book['penerbit'] ?: '-') ?></dd></div><div><dt>Tahun terbit</dt><dd><?= e((string)($book['tahun_terbit'] ?: '-')) ?></dd></div><div><dt>ISBN</dt><dd><?= e($book['isbn'] ?: '-') ?></dd></div><div><dt>Lokasi rak</dt><dd><?= e($book['kode_rak'] . ' · ' . $book['nama_rak']) ?></dd></div></dl>
<h2>Deskripsi</h2><p class="detail-description"><?= $book['deskripsi'] ? nl2br(e($book['deskripsi'])) : 'Belum ada deskripsi untuk buku ini.' ?></p><div class="detail-note"><i class="bi bi-info-circle"></i> Peminjaman buku dilakukan melalui petugas perpustakaan.</div>
</div></div></main><footer class="public-footer">© <?= date('Y') ?> Perpustakaan SMP Negeri 12 Way Khilau</footer></body></html>
