<?php
require_once __DIR__ . '/helpers.php';
$u = user();
$f = flash();
$faviconSvg = "data:image/svg+xml," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" rx="26" fill="#ff6b35"/><text x="50" y="68" font-size="56" text-anchor="middle">🍜</text></svg>');
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="MoodBites — Rekomendasi makanan dan minuman sesuai mood lengkap dengan jurnal catatan pribadi berbasis Docker.">
  <title><?= e($title ?? 'MoodBites') ?> · MoodBites</title>
  <link rel="icon" type="image/svg+xml" href="<?= e($faviconSvg) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script>
    (function(){
      try {
        var t = localStorage.getItem('mb-theme');
        if (t === 'dark' || t === 'light') document.documentElement.setAttribute('data-theme', t);
      } catch(e){}
    })();
  </script>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="ambient-bg" aria-hidden="true"></div>
<header class="nav">
  <div class="nav-inner">
    <a class="brand" href="index.php">
      <span class="brand-mark">🍜</span>
      <span>Mood<span>Bites</span></span>
    </a>

    <nav class="nav-links" data-nav-links>
      <a class="nav-link<?= nav_active(['index.php', 'rekomendasi.php']) ?>" href="index.php">Beranda</a>
      <a class="nav-link<?= nav_active(['jelajah.php']) ?>" href="jelajah.php">Jelajah Menu</a>
      <?php if ($u): ?>
        <a class="nav-link<?= nav_active(['catatan.php']) ?>" href="catatan.php">Catatan Saya</a>
        <a class="nav-link<?= nav_active(['catatan_form.php']) ?>" href="catatan_form.php">+ Catat Baru</a>
      <?php endif; ?>
    </nav>

    <div class="nav-actions">
      <button type="button" class="icon-btn" data-theme-toggle aria-label="Ganti tema">🌙</button>
      <?php if ($u): ?>
        <a href="catatan.php" class="user-chip" title="Lihat catatan saya">
          <span class="avatar"><?= e(user_initials($u['nama'])) ?></span>
          <span class="user-name"><?= e($u['nama']) ?></span>
        </a>
        <a class="btn ghost small" href="logout.php">Keluar</a>
      <?php else: ?>
        <a class="btn ghost small" href="login.php">Masuk</a>
        <a class="btn small" href="register.php">Daftar</a>
      <?php endif; ?>
      <button type="button" class="icon-btn menu-toggle" data-menu-toggle aria-label="Menu">☰</button>
    </div>
  </div>
</header>
<main class="container">
<?php if ($f): ?>
  <div class="flash <?= e($f[1]) ?>" data-autodismiss role="alert">
    <span><?= $f[1] === 'ok' ? '✅' : '⚠️' ?> <?= e($f[0]) ?></span>
    <button type="button" class="flash-close" aria-label="Tutup">&times;</button>
  </div>
<?php endif; ?>
