<?php
require_once __DIR__ . '/helpers.php';
require_login();
$uid = user()['id'];
$moods = all_moods();
$validMoodIds = array_map(fn($m) => (int)$m['id'], $moods);

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$prefillJenis = $_GET['jenis'] ?? 'makanan';
if (!in_array($prefillJenis, ['makanan', 'minuman'], true)) $prefillJenis = 'makanan';

$data = [
    'mood_id' => (int)($_GET['mood'] ?? ($validMoodIds[0] ?? 1)),
    'nama_item' => (string)($_GET['nama'] ?? ''),
    'jenis' => $prefillJenis,
    'rating' => 5,
    'catatan' => '',
    'tanggal' => date('Y-m-d'),
];

if ($id) {
    $st = db()->prepare('SELECT * FROM catatan WHERE id = ? AND user_id = ?');
    $st->execute([$id, $uid]);
    $row = $st->fetch();
    if (!$row) {
        flash('Catatan tidak ditemukan.', 'err');
        header('Location: catatan.php');
        exit;
    }
    $data = $row;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $data = [
        'mood_id' => (int)($_POST['mood_id'] ?? 0),
        'nama_item' => trim($_POST['nama_item'] ?? ''),
        'jenis' => $_POST['jenis'] ?? '',
        'rating' => (int)($_POST['rating'] ?? 0),
        'catatan' => trim($_POST['catatan'] ?? ''),
        'tanggal' => $_POST['tanggal'] ?? '',
    ];
    if (!in_array($data['mood_id'], $validMoodIds, true)) $errors[] = 'Pilih mood yang valid.';
    if ($data['nama_item'] === '' || mb_strlen($data['nama_item']) > 120) $errors[] = 'Nama makanan/minuman wajib diisi (maks. 120 karakter).';
    if (!in_array($data['jenis'], ['makanan', 'minuman'], true)) $errors[] = 'Jenis harus makanan atau minuman.';
    if ($data['rating'] < 1 || $data['rating'] > 5) $errors[] = 'Rating harus antara 1 sampai 5.';
    if (mb_strlen($data['catatan']) > 1000) $errors[] = 'Catatan maksimal 1000 karakter.';
    $d = DateTime::createFromFormat('Y-m-d', $data['tanggal']);
    if (!$d || $d->format('Y-m-d') !== $data['tanggal']) $errors[] = 'Tanggal tidak valid.';

    if (!$errors) {
        $args = [$data['mood_id'], $data['nama_item'], $data['jenis'], $data['rating'], $data['catatan'], $data['tanggal']];
        if ($id) {
            $st = db()->prepare('UPDATE catatan SET mood_id=?, nama_item=?, jenis=?, rating=?, catatan=?, tanggal=? WHERE id=? AND user_id=?');
            $st->execute([...$args, $id, $uid]);
            flash('Catatan berhasil diperbarui!');
        } else {
            $st = db()->prepare('INSERT INTO catatan (mood_id, nama_item, jenis, rating, catatan, tanggal, user_id) VALUES (?,?,?,?,?,?,?)');
            $st->execute([...$args, $uid]);
            flash('Catatan baru berhasil disimpan!');
        }
        header('Location: catatan.php');
        exit;
    }
}

$title = $id ? 'Ubah Catatan' : 'Catatan Baru';
require __DIR__ . '/header.php';
?>

<div class="form-shell">
  <div class="page-head" style="margin-bottom:1rem;">
    <div>
      <h1><?= $id ? '✏️ Ubah Catatan' : '✨ Catatan Baru' ?></h1>
      <p>Rekam mood, menu pilihan, dan seberapa cocok menu itu untukmu.</p>
    </div>
    <a class="btn secondary small" href="catatan.php">← Kembali</a>
  </div>

  <div class="form-card">
    <?php foreach ($errors as $er): ?>
      <div class="flash err"><span>⚠️ <?= e($er) ?></span></div>
    <?php endforeach; ?>

    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $id ?>">

      <div class="field">
        <span class="field-label">1. Mood kamu saat menikmati menu ini</span>
        <div class="mood-picker">
          <?php foreach ($moods as $m): ?>
            <div class="mood-option mood-<?= e($m['kode']) ?>">
              <input type="radio" id="mood-<?= (int)$m['id'] ?>" name="mood_id" value="<?= (int)$m['id'] ?>"
                     <?= (int)$data['mood_id'] === (int)$m['id'] ? 'checked' : '' ?> required>
              <label for="mood-<?= (int)$m['id'] ?>">
                <span class="emo"><?= e($m['emoji']) ?></span>
                <span><?= e($m['nama']) ?></span>
              </label>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="form-grid-2">
        <div class="field">
          <label class="field-label" for="nama_item">2. Nama makanan / minuman</label>
          <input type="text" id="nama_item" name="nama_item" maxlength="120"
                 value="<?= e($data['nama_item']) ?>" placeholder="Mis. Es kopi susu, Seblak pedas..." required>
        </div>
        <div class="field">
          <label class="field-label" for="tanggal">3. Tanggal</label>
          <input type="date" id="tanggal" name="tanggal" value="<?= e($data['tanggal']) ?>" required>
        </div>
      </div>

      <div class="form-grid-2">
        <div class="field">
          <span class="field-label">4. Jenis menu</span>
          <div class="jenis-picker">
            <div class="jenis-option">
              <input type="radio" id="j-makanan" name="jenis" value="makanan" <?= $data['jenis'] === 'makanan' ? 'checked' : '' ?>>
              <label for="j-makanan">🍽️ Makanan</label>
            </div>
            <div class="jenis-option">
              <input type="radio" id="j-minuman" name="jenis" value="minuman" <?= $data['jenis'] === 'minuman' ? 'checked' : '' ?>>
              <label for="j-minuman">🥤 Minuman</label>
            </div>
          </div>
        </div>
        <div class="field">
          <span class="field-label">5. Rating kecocokan</span>
          <div class="star-picker-wrap">
            <div class="star-picker">
              <?php for ($i = 5; $i >= 1; $i--): ?>
                <input type="radio" id="star-<?= $i ?>" name="rating" value="<?= $i ?>" <?= (int)$data['rating'] === $i ? 'checked' : '' ?>>
                <label for="star-<?= $i ?>" title="<?= $i ?> bintang">★</label>
              <?php endfor; ?>
            </div>
            <span class="star-label" id="star-label">Sempurna! 🤩</span>
          </div>
        </div>
      </div>

      <div class="field">
        <label class="field-label" for="catatan">6. Cerita singkat (opsional)</label>
        <textarea id="catatan" name="catatan" maxlength="1000"
                  placeholder="Rasanya bagaimana? Apakah mood kamu membaik setelah makan/minum ini?"><?= e($data['catatan']) ?></textarea>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn lg">💾 <?= $id ? 'Simpan Perubahan' : 'Simpan Catatan' ?></button>
        <a class="btn secondary lg" href="catatan.php">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
