<?php
require_once __DIR__ . '/helpers.php';
if (user()) { header('Location: catatan.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = trim($_POST['nama'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    if ($nama === '' || mb_strlen($nama) > 100) $errors[] = 'Nama wajib diisi (maks. 100 karakter).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (strlen($pass) < 6) $errors[] = 'Kata sandi minimal 6 karakter.';
    if (!$errors) {
        $st = db()->prepare('SELECT id FROM users WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) $errors[] = 'Email sudah terdaftar. Silakan masuk.';
    }
    if (!$errors) {
        $st = db()->prepare('INSERT INTO users (nama, email, password) VALUES (?,?,?)');
        $st->execute([$nama, $email, password_hash($pass, PASSWORD_DEFAULT)]);
        flash('Pendaftaran berhasil! Silakan masuk dengan akun barumu.');
        header('Location: login.php');
        exit;
    }
}
$title = 'Daftar';
require __DIR__ . '/header.php';
?>

<div class="auth-wrap">
  <div class="auth-side">
    <div>
      <h2>Mulai jurnal rasa &amp; mood kamu!</h2>
      <p>Daftar dalam hitungan detik untuk menyimpan setiap makanan dan minuman yang menemani berbagai suasana hatimu.</p>
      <div class="auth-perks">
        <div class="auth-perk">🍜 35+ rekomendasi makanan &amp; minuman</div>
        <div class="auth-perk">🎲 Fitur "Kejutkan Saya" saat bingung memilih</div>
        <div class="auth-perk">🌙 Dukungan mode terang &amp; mode gelap</div>
      </div>
    </div>
    <div class="auth-mood-row" aria-hidden="true">🍕 🧋 🍦 ☕ 🍜 🍣 🫖</div>
  </div>

  <div class="auth-form">
    <h1>Buat Akun Baru</h1>
    <p class="auth-sub">Gratis selamanya dan data tercatat rapi di database.</p>

    <?php foreach ($errors as $er): ?>
      <div class="flash err"><span>⚠️ <?= e($er) ?></span></div>
    <?php endforeach; ?>

    <form method="post">
      <?= csrf_field() ?>
      <div class="field">
        <label class="field-label" for="nama">Nama lengkap</label>
        <input type="text" id="nama" name="nama" value="<?= e($_POST['nama'] ?? '') ?>" placeholder="Contoh: Amelia Ilahude" required autofocus>
      </div>
      <div class="field">
        <label class="field-label" for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" placeholder="nama@email.com" required>
      </div>
      <div class="field">
        <label class="field-label" for="password">Kata sandi</label>
        <div class="pwd-wrap">
          <input type="password" id="password" name="password" minlength="6" placeholder="Minimal 6 karakter" required>
          <button type="button" class="pwd-toggle" data-pwd-toggle aria-label="Tampilkan sandi">👁️</button>
        </div>
      </div>
      <button type="submit" class="btn lg full">Daftar Gratis →</button>
    </form>

    <p class="auth-switch">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
  </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
