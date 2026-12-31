<?php
require_once __DIR__ . '/includes/auth.php';
$pageTitle = 'Katalog Buku';
if (is_logged_in()) {
    $dashboard = ($_SESSION['user']['role'] ?? '') === 'admin' ? 'admin/dashboard.php' : 'guru/dashboard.php';
} else {
    $dashboard = 'login.php';
}

$q = trim((string)($_GET['q'] ?? ''));
$kategoriId = filter_input(INPUT_GET, 'kategori', FILTER_VALIDATE_INT) ?: 0;
$status = (string)($_GET['status'] ?? '');
if (!in_array($status, ['', 'tersedia', 'habis'], true)) $status = '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;

$categories = $pdo->query('SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori')->fetchAll();
$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(b.judul LIKE :q1 OR b.penulis LIKE :q2 OR COALESCE(b.penerbit, "") LIKE :q3 OR COALESCE(b.isbn, "") LIKE :q4)';
    $like = '%' . $q . '%';
    $params['q1'] = $like; $params['q2'] = $like; $params['q3'] = $like; $params['q4'] = $like;
}
if ($kategoriId > 0) { $where[] = 'b.id_kategori = :kategori'; $params['kategori'] = $kategoriId; }
if ($status === 'tersedia') $where[] = 'b.stok_tersedia > 0';
if ($status === 'habis') $where[] = 'b.stok_tersedia = 0';
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM buku b {$whereSql}");
$countStmt->execute($params);
$totalBooks = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalBooks / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$sql = "SELECT b.id_buku, b.judul, b.penulis, b.penerbit, b.tahun_terbit, b.deskripsi, b.foto_sampul, b.stok_total, b.stok_tersedia,
               k.nama_kategori, r.kode_rak, r.nama_rak
        FROM buku b JOIN kategori k ON k.id_kategori=b.id_kategori JOIN rak r ON r.id_rak=b.id_rak
        {$whereSql} ORDER BY b.judul ASC LIMIT {$perPage} OFFSET {$offset}";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
function catalog_query(array $changes = []): string {
    $values = array_merge($_GET, $changes);
    foreach ($values as $key => $value) if ($value === '' || $value === null || $value === 0) unset($values[$key]);
    return http_build_query($values);
}
function cover_url(?string $filename): ?string {
    if (!$filename) return null;
    return url('uploads/buku/' . rawurlencode(basename($filename)));
}
?>
<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Katalog Buku | <?= e(APP_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head><body class="public-body">
<nav class="public-nav">
  <a class="brand" href="<?= url('index.php') ?>"><span class="brand-mark"><i class="bi bi-book-half"></i></span><span><strong>PERPUSTAKAAN</strong><small>SMP NEGERI 12 WAY KHILAU</small></span></a>
  <div class="public-nav-actions"><a href="#katalog">Katalog</a><a class="btn btn-lime btn-sm px-3" href="<?= url($dashboard) ?>"><?= is_logged_in() ? 'Dashboard' : 'Login' ?></a></div>
</nav>
<section class="catalog-hero">
  <span class="lime-kicker">ONLINE PUBLIC ACCESS CATALOG</span>
  <h1>Temukan buku,<br><em>buka wawasan baru.</em></h1>
  <p>Jelajahi koleksi buku Perpustakaan SMP Negeri 12 Way Khilau.</p>
  <form class="catalog-search" method="get" action="<?= url('index.php') ?>">
    <i class="bi bi-search"></i><input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari judul, penulis, penerbit, atau ISBN..." aria-label="Cari buku">
    <?php if ($kategoriId): ?><input type="hidden" name="kategori" value="<?= (int)$kategoriId ?>"><?php endif; ?>
    <?php if ($status): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
    <button type="submit">Cari Buku</button>
  </form>
</section>
<main class="catalog-placeholder container" id="katalog">
  <div class="section-heading"><div><span class="lime-kicker">KOLEKSI PERPUSTAKAAN</span><h2>Katalog buku</h2><p class="catalog-result-count"><?= number_format($totalBooks, 0, ',', '.') ?> buku ditemukan</p></div><span class="coming-soon">Akses publik</span></div>
  <form class="catalog-filters" method="get" action="<?= url('index.php') ?>">
    <div class="filter-search"><i class="bi bi-search"></i><input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari koleksi buku..."></div>
    <select name="kategori" class="form-select" aria-label="Filter kategori"><option value="">Semua kategori</option><?php foreach ($categories as $category): ?><option value="<?= (int)$category['id_kategori'] ?>" <?= $kategoriId === (int)$category['id_kategori'] ? 'selected' : '' ?>><?= e($category['nama_kategori']) ?></option><?php endforeach; ?></select>
    <select name="status" class="form-select" aria-label="Filter ketersediaan"><option value="">Semua ketersediaan</option><option value="tersedia" <?= $status === 'tersedia' ? 'selected' : '' ?>>Tersedia</option><option value="habis" <?= $status === 'habis' ? 'selected' : '' ?>>Stok habis</option></select>
    <button class="btn btn-lime" type="submit">Terapkan</button>
    <?php if ($q !== '' || $kategoriId || $status): ?><a class="btn btn-outline-secondary" href="<?= url('index.php#katalog') ?>">Reset</a><?php endif; ?>
  </form>

  <?php if ($books): ?>
  <div class="catalog-grid">
    <?php foreach ($books as $book): $cover = cover_url($book['foto_sampul']); ?>
    <article class="catalog-book-card">
      <a class="catalog-cover" href="<?= url('detail_buku.php?id=' . (int)$book['id_buku']) ?>">
        <?php if ($cover): ?><img src="<?= e($cover) ?>" alt="Sampul <?= e($book['judul']) ?>" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'"> <span class="cover-fallback" style="display:none"><i class="bi bi-book"></i></span>
        <?php else: ?><span class="cover-fallback"><i class="bi bi-book"></i></span><?php endif; ?>
        <span class="cover-category"><?= e($book['nama_kategori']) ?></span>
      </a>
      <div class="catalog-book-info">
        <h3><a href="<?= url('detail_buku.php?id=' . (int)$book['id_buku']) ?>"><?= e($book['judul']) ?></a></h3>
        <p class="catalog-author"><?= e($book['penulis']) ?></p>
        <div class="catalog-meta"><span><i class="bi bi-geo-alt"></i> <?= e($book['kode_rak']) ?></span><span class="<?= (int)$book['stok_tersedia'] > 0 ? 'available' : 'unavailable' ?>"><?= (int)$book['stok_tersedia'] > 0 ? 'Tersedia' : 'Habis' ?></span></div>
        <div class="catalog-stock">Stok tersedia <strong><?= (int)$book['stok_tersedia'] ?></strong> dari <?= (int)$book['stok_total'] ?></div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>
  <?php else: ?>
  <div class="empty-catalog"><span><i class="bi bi-journal-x"></i></span><h3><?= $totalBooks === 0 ? 'Belum ada buku dalam katalog' : 'Buku tidak ditemukan' ?></h3><p><?= $q !== '' || $kategoriId || $status ? 'Coba ubah kata kunci atau filter pencarian.' : 'Koleksi buku akan tampil di sini setelah Admin menambahkan data buku.' ?></p><?php if ($q !== '' || $kategoriId || $status): ?><a class="btn btn-lime btn-sm mt-2" href="<?= url('index.php#katalog') ?>">Lihat semua buku</a><?php endif; ?></div>
  <?php endif; ?>
  <?php if ($totalPages > 1): ?><nav class="catalog-pagination" aria-label="Navigasi halaman"><a class="page-link-custom <?= $page <= 1 ? 'disabled' : '' ?>" href="?<?= e(catalog_query(['page' => max(1, $page - 1)])) ?>"><i class="bi bi-chevron-left"></i> Sebelumnya</a><span>Halaman <?= $page ?> dari <?= $totalPages ?></span><a class="page-link-custom <?= $page >= $totalPages ? 'disabled' : '' ?>" href="?<?= e(catalog_query(['page' => min($totalPages, $page + 1)])) ?>">Berikutnya <i class="bi bi-chevron-right"></i></a></nav><?php endif; ?>
</main>
<footer class="public-footer">© <?= date('Y') ?> Perpustakaan SMP Negeri 12 Way Khilau · Katalog dapat diakses tanpa login</footer>
</body></html>
