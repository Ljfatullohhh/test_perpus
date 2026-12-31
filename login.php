<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect($_SESSION['user']['role'] === 'admin' ? 'admin/dashboard.php' : 'guru/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $login = trim($_POST['username'] ?? '');
    $plainPassword = $_POST['password'] ?? '';

    if ($login === '' || $plainPassword === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT id_user, id_peminjam, nama_user, username, password, role, status
                               FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $login]);
        $account = $stmt->fetch();

        if ($account && $account['status'] === 'aktif' && password_verify($plainPassword, $account['password'])) {
            session_regenerate_id(true);
            unset($account['password']);
            $_SESSION['user'] = $account;
            set_flash('success', 'Selamat datang, ' . $account['nama_user'] . '!');
            redirect($account['role'] === 'admin' ? 'admin/dashboard.php' : 'guru/dashboard.php');
        }
        $error = 'Username atau password salah, atau akun tidak aktif.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | <?= e(APP_NAME) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="login-body">
<div class="login-layout">
  <section class="login-visual">
    <a class="brand brand-light" href="<?= url('index.php') ?>">
      <span class="brand-mark"><i class="bi bi-book-half"></i></span>
      <span><strong>PERPUSTAKAAN</strong><small>SMP NEGERI 12 WAY KHILAU</small></span>
    </a>
    <div class="visual-copy">
      <span class="lime-kicker">RUANG PENGETAHUAN</span>
      <h1>Temukan ilmu,<br><em>jelajahi dunia.</em></h1>
      <p>Kelola koleksi dan aktivitas perpustakaan sekolah dalam satu sistem yang terintegrasi.</p>
    </div>
    <div class="visual-bottom">SISTEM INFORMASI PERPUSTAKAAN · <?= date('Y') ?></div>
  </section>
  <section class="login-panel">
    <div class="login-card">
      <span class="login-icon"><i class="bi bi-person-lock"></i></span>
      <span class="lime-kicker">SELAMAT DATANG KEMBALI</span>
      <h2>Masuk ke akun</h2>
      <p class="text-muted mb-4">Gunakan akun yang telah diberikan oleh administrator.</p>
      <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
      <form method="post" autocomplete="on">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label class="form-label" for="username">Username</label>
        <div class="input-icon-wrap mb-3"><i class="bi bi-person"></i><input class="form-control" id="username" name="username" required autofocus placeholder="Masukkan username" value="<?= e($_POST['username'] ?? '') ?>"></div>
        <label class="form-label" for="password">Password</label>
        <div class="input-icon-wrap mb-4"><i class="bi bi-lock"></i><input class="form-control" id="password" type="password" name="password" required placeholder="Masukkan password"></div>
        <button class="btn btn-lime w-100 py-3" type="submit">Masuk <i class="bi bi-arrow-right ms-2"></i></button>
      </form>
      <a class="back-link" href="<?= url('index.php') ?>"><i class="bi bi-arrow-left"></i> Kembali ke katalog publik</a>
    </div>
  </section>
</div>
</body></html>
