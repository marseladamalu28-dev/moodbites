<?php
require_once __DIR__ . '/helpers.php';
require_login();
$uid = user()['id'];
$moods = all_moods();
$filterMood = (int)($_GET['mood'] ?? 0);
$filterJenis = $_GET['jenis'] ?? '';
if (!in_array($filterJenis, ['makanan', 'minuman'], true)) $filterJenis = '';
$search = trim($_GET['q'] ?? '');

$sql = 'SELECT c.*, m.nama AS mood_nama, m.emoji, m.kode AS mood_kode FROM catatan c JOIN moods m ON m.id = c.mood_id WHERE c.user_id = ?';
$args = [$uid];
if ($filterMood) { $sql .= ' AND c.mood_id = ?'; $args[] = $filterMood; }
if ($filterJenis) { $sql .= ' AND c.jenis = ?'; $args[] = $filterJenis; }
if ($search !== '') {
    $sql .= ' AND (c.nama_item LIKE ? OR c.catatan LIKE ?)';
    $like = '%' . $search . '%';
    $args[] = $like;
    $args[] = $like;
}
$sql .= ' ORDER BY c.tanggal DESC, c.id DESC';
$st = db()->prepare($sql);
$st->execute($args);
$rows = $st->fetchAll();

// Overall user stats (unfiltered)
$st = db()->prepare("
    SELECT
      COUNT(*) total,
      ROUND(AVG(rating), 1) rata,
      SUM(jenis = 'makanan') j_makanan,
      SUM(jenis = 'minuman') j_minuman
    FROM catatan WHERE user_id = ?
");
$st->execute([$uid]);
$stat = $st->fetch();
$totalAll = (int)($stat['total'] ?? 0);
$jMakanan = (int)($stat['j_makanan'] ?? 0);
$jMinuman = (int)($stat['j_minuman'] ?? 0);
$foodPct = $totalAll ? round(($jMakanan / $totalAll) * 100) : 50;
$drinkPct = $totalAll ? (100 - $foodPct) : 50;

$st = db()->prepare('
    SELECT m.nama, m.emoji, m.kode, COUNT(*) n
    FROM catatan c
    JOIN moods m ON m.id = c.mood_id
    WHERE c.user_id = ?
    GROUP BY m.id
    ORDER BY n DESC
');
$st->execute([$uid]);
$moodBreakdown = $st->fetchAll();
$top = $moodBreakdown[0] ?? null;
$maxCount = $top ? (int)$top['n'] : 1;

$title = 'Catatan Saya';
require __DIR__ . '/header.php';
?>

<section class="page-head">
  <div>
    <h1>Catatan Rasa Saya 📔</h1>
    <p>Halo <strong><?= e($u['nama']) ?></strong>, berikut rangkuman perjalanan mood &amp; kulinermu.</p>
  </div>
  <a class="btn" href="catatan_form.php">＋ Catat Baru</a>
</section>

<section class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(255,107,53,.14);">📝</div>
    <div>
      <span class="stat-val"><?= $totalAll ?></span>
      <span class="stat-lbl">Total Catatan</span>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(245,158,11,.15);">⭐</div>
    <div>
      <span class="stat-val"><?= $stat['rata'] !== null ? e($stat['rata']) . ' / 5' : '-' ?></span>
      <span class="stat-lbl">Rata-rata Rating</span>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(139,92,246,.14);"><?= $top ? e($top['emoji']) : '🙂' ?></div>
    <div>
      <span class="stat-val"><?= $top ? e($top['nama']) : '-' ?></span>
      <span class="stat-lbl">Mood Terbanyak</span>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(20,184,166,.14);">🍽️</div>
    <div>
      <span class="stat-val"><?= $jMakanan ?> / <?= $jMinuman ?></span>
      <span class="stat-lbl">Makanan / Minuman</span>
    </div>
  </div>
</section>

<?php if ($totalAll > 0): ?>
<section class="insights-grid">
  <div class="card">
    <div class="card-title">
      <span>📊 Distribusi Mood</span>
      <span class="tag mood-pill"><?= count($moodBreakdown) ?> mood tercatat</span>
    </div>
    <div class="bar-list">
      <?php foreach ($moodBreakdown as $mb):
        $w = max(8, round(((int)$mb['n'] / $maxCount) * 100));
      ?>
        <div class="bar-row mood-<?= e($mb['kode']) ?>">
          <span><?= e($mb['emoji'] . ' ' . $mb['nama']) ?></span>
          <div class="bar-track"><div class="bar-fill" data-width="<?= $w ?>" style="width:0%"></div></div>
          <span class="bar-count"><?= (int)$mb['n'] ?>×</span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="card">
    <div class="card-title">
      <span>⚖️ Rasio Makanan vs Minuman</span>
    </div>
    <p style="font-size:.88rem;color:var(--muted);">Perbandingan menu yang paling sering menemani harimu.</p>
    <div class="split-bar">
      <div class="split-food" style="width: <?= $foodPct ?>%"></div>
      <div class="split-drink" style="width: <?= $drinkPct ?>%"></div>
    </div>
    <div class="split-legend">
      <div class="legend-item">
        <span class="legend-dot" style="background:#ff6b35;"></span>
        <span>🍽️ Makanan: <strong><?= $jMakanan ?></strong> (<?= $foodPct ?>%)</span>
      </div>
      <div class="legend-item">
        <span class="legend-dot" style="background:#0ea5e9;"></span>
        <span>🥤 Minuman: <strong><?= $jMinuman ?></strong> (<?= $drinkPct ?>%)</span>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<form method="get" class="journal-controls">
  <div class="control-group">
    <select name="mood" onchange="this.form.submit()" aria-label="Filter mood">
      <option value="0">Semua Mood</option>
      <?php foreach ($moods as $m): ?>
        <option value="<?= (int)$m['id'] ?>" <?= $filterMood === (int)$m['id'] ? 'selected' : '' ?>>
          <?= e($m['emoji'] . ' ' . $m['nama']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <select name="jenis" onchange="this.form.submit()" aria-label="Filter jenis">
      <option value="">Semua Jenis</option>
      <option value="makanan" <?= $filterJenis === 'makanan' ? 'selected' : '' ?>>🍽️ Makanan</option>
      <option value="minuman" <?= $filterJenis === 'minuman' ? 'selected' : '' ?>>🥤 Minuman</option>
    </select>
    <div class="search-box" style="min-width:190px;">
      <span class="search-icon">🔍</span>
      <input type="text" name="q" value="<?= e($search) ?>" placeholder="Cari item / catatan...">
    </div>
    <?php if ($filterMood || $filterJenis || $search !== ''): ?>
      <a class="btn ghost small" href="catatan.php">Reset</a>
    <?php endif; ?>
  </div>
  <div class="tab-group" aria-label="Mode tampilan">
    <button type="button" class="tab-btn active" data-view-toggle="cards">▦ Kartu</button>
    <button type="button" class="tab-btn" data-view-toggle="table">☰ Tabel</button>
  </div>
</form>

<?php if (!$rows): ?>
  <div class="empty-state">
    <span class="empty-emoji"><?= $totalAll ? '🔎' : '🍜' ?></span>
    <h3><?= $totalAll ? 'Tidak ada catatan sesuai filter' : 'Belum ada catatan tersimpan' ?></h3>
    <p><?= $totalAll
        ? 'Coba ubah filter mood, jenis, atau kata kunci pencarian untuk melihat catatanmu.'
        : 'Mulai pilih mood di beranda atau tambahkan makanan dan minuman favoritmu sekarang.' ?></p>
    <div class="modal-actions">
      <a class="btn" href="catatan_form.php">＋ Tambah Catatan</a>
      <a class="btn secondary" href="index.php">Pilih Mood</a>
    </div>
  </div>
<?php else: ?>

  <!-- Cards View -->
  <section id="notes-cards" class="notes-grid">
    <?php foreach ($rows as $r):
      $rating = max(1, min(5, (int)$r['rating']));
    ?>
      <article class="note-card mood-<?= e($r['mood_kode']) ?>">
        <div class="note-head">
          <span class="tag mood-pill"><?= e($r['emoji'] . ' ' . $r['mood_nama']) ?></span>
          <span class="note-date"><?= e(date('d M Y', strtotime($r['tanggal']))) ?></span>
        </div>
        <h3 class="note-title"><?= e(item_emoji($r['nama_item'], $r['jenis']) . ' ' . $r['nama_item']) ?></h3>
        <div class="note-stars" aria-label="Rating <?= $rating ?> dari 5">
          <?= str_repeat('★', $rating) ?><span class="empty"><?= str_repeat('★', 5 - $rating) ?></span>
        </div>
        <p class="note-text"><?= $r['catatan'] !== '' ? e($r['catatan']) : '<span style="color:var(--muted);font-style:italic;">Tidak ada catatan tambahan.</span>' ?></p>
        <div class="note-foot">
          <span class="tag <?= e($r['jenis']) ?>"><?= $r['jenis'] === 'makanan' ? '🍽️ Makanan' : '🥤 Minuman' ?></span>
          <div class="note-actions">
            <a class="link-btn" href="catatan_form.php?id=<?= (int)$r['id'] ?>">✏️ Ubah</a>
            <button type="button" class="link-btn danger"
                    data-delete-id="<?= (int)$r['id'] ?>"
                    data-delete-name="<?= e($r['nama_item']) ?>">🗑️ Hapus</button>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </section>

  <!-- Table View -->
  <div id="notes-table" class="table-wrap hidden">
    <table>
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Mood</th>
          <th>Item</th>
          <th>Jenis</th>
          <th>Rating</th>
          <th>Catatan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r):
          $rating = max(1, min(5, (int)$r['rating']));
        ?>
          <tr>
            <td style="white-space:nowrap;"><?= e(date('d/m/Y', strtotime($r['tanggal']))) ?></td>
            <td style="white-space:nowrap;"><span class="tag mood-pill"><?= e($r['emoji'] . ' ' . $r['mood_nama']) ?></span></td>
            <td><strong><?= e($r['nama_item']) ?></strong></td>
            <td><span class="tag <?= e($r['jenis']) ?>"><?= $r['jenis'] === 'makanan' ? '🍽️ Makanan' : '🥤 Minuman' ?></span></td>
            <td style="white-space:nowrap;color:#f59e0b;"><?= str_repeat('★', $rating) . str_repeat('☆', 5 - $rating) ?></td>
            <td><?= $r['catatan'] !== '' ? nl2br(e($r['catatan'])) : '-' ?></td>
            <td style="white-space:nowrap;">
              <div class="note-actions">
                <a class="link-btn" href="catatan_form.php?id=<?= (int)$r['id'] ?>">Ubah</a>
                <button type="button" class="link-btn danger"
                        data-delete-id="<?= (int)$r['id'] ?>"
                        data-delete-name="<?= e($r['nama_item']) ?>">Hapus</button>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Delete Confirmation Modal -->
  <div class="modal-backdrop" id="delete-modal" role="dialog" aria-modal="true" aria-labelledby="del-title">
    <div class="modal-box">
      <span class="modal-emoji">🗑️</span>
      <h3 id="del-title">Hapus catatan ini?</h3>
      <p>Catatan <strong id="delete-modal-name"></strong> akan dihapus permanen dari daftar catatanmu.</p>
      <form method="post" action="catatan_hapus.php" id="delete-modal-form">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="delete-modal-id" value="">
        <div class="modal-actions">
          <button type="submit" class="btn danger">Ya, Hapus</button>
          <button type="button" class="btn secondary" data-modal-close>Batal</button>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/footer.php'; ?>
