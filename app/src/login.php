<?php
require_once __DIR__ . '/helpers.php';
if (user()) { header('Location: catatan.php'); exit; }

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $st = db()->prepare('SELECT * FROM users WHERE email = ?');
    $st->execute([$email]);
    $row = $st->fetch();
    if ($row && password_verify($_POST['password'] ?? '', $row['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$row['id'], 'nama' => $row['nama']];
        flash('Selamat datang kembali, ' . $row['nama'] . '!');
        header('Location: catatan.php');
        exit;
    }
    $error = 'Email atau kata sandi salah. Silakan coba lagi.';
}
$title = 'Masuk';
require __DIR__ . '/header.php';
?>

<div class="auth-wrap">
  <div class="auth-side">
    <div>
      <h2>Selamat datang kembali di MoodBites!</h2>
      <p>Catat menu favorit, lihat statistik mood terbanyak, dan temukan comfort food yang paling sering bikin harimu membaik.</p>
      <div class="auth-perks">
        <div class="auth-perk">✨ Rekomendasi menu personal sesuai 7 mood</div>
        <div class="auth-perk">📊 Statistik mood &amp; rasio makanan/minuman</div>
        <div class="auth-perk">🔒 Data aman tersimpan di MySQL &amp; Docker</div>
      </div>
    </div>
    <div class="auth-mood-row" aria-hidden="true">😄 😢 😫 😴 😡 🥱 😰</div>
  </div>

  <div class="auth-form">
    <h1>Masuk Akun</h1>
    <p class="auth-sub">Masukkan email dan kata sandi kamu untuk melanjutkan.</p>

    <?php if ($error): ?>
      <div class="flash err"><span>⚠️ <?= e($error) ?></span></div>
    <?php endif; ?>

    <form method="post">
      <?= csrf_field() ?>
      <div class="field">
        <label class="field-label" for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="nama@email.com" required autofocus>
      </div>
      <div class="field">
        <label class="field-label" for="password">Kata sandi</label>
        <div class="pwd-wrap">
          <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
          <button type="button" class="pwd-toggle" data-pwd-toggle aria-label="Tampilkan sandi">👁️</button>
        </div>
      </div>
      <button type="submit" class="btn lg full">Masuk Sekarang →</button>
    </form>

    <p class="auth-switch">Belum punya akun? <a href="register.php">Daftar gratis</a></p>
  </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
