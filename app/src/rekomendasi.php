<?php
require_once __DIR__ . '/helpers.php';
$moods = all_moods();
$st = db()->prepare('SELECT * FROM moods WHERE kode = ?');
$st->execute([$_GET['mood'] ?? '']);
$mood = $st->fetch();
if (!$mood) { header('Location: index.php'); exit; }

$st = db()->prepare('SELECT * FROM rekomendasi WHERE mood_id = ? ORDER BY jenis, nama');
$st->execute([$mood['id']]);
$recs = $st->fetchAll();

$title = 'Rekomendasi ' . $mood['nama'];
require __DIR__ . '/header.php';
?>

<div class="mood-switcher">
  <?php foreach ($moods as $m): ?>
    <a class="chip mood-<?= e($m['kode']) ?><?= $m['id'] === $mood['id'] ? ' active' : '' ?>"
       href="rekomendasi.php?mood=<?= e($m['kode']) ?>">
      <span><?= e($m['emoji']) ?></span>
      <span><?= e($m['nama']) ?></span>
    </a>
  <?php endforeach; ?>
</div>

<section class="mood-banner mood-<?= e($mood['kode']) ?>">
  <div class="mood-banner-left">
    <div class="mood-banner-emoji"><?= e($mood['emoji']) ?></div>
    <div>
      <span class="tag mood-pill" style="margin-bottom:.45rem;">Mood Saat Ini · <?= count($recs) ?> Menu</span>
      <h1>Rekomendasi untuk mood <?= e($mood['nama']) ?></h1>
      <p><?= e($mood['deskripsi']) ?></p>
    </div>
  </div>
  <div class="mood-banner-actions">
    <button type="button" class="btn" data-surprise-btn>🎲 Kejutkan Saya!</button>
    <a class="btn secondary" href="index.php">← Semua Mood</a>
  </div>
</section>

<div class="toolbar">
  <div class="tab-group" role="tablist" aria-label="Filter jenis menu">
    <button type="button" class="tab-btn active" data-filter-jenis="all">Semua (<?= count($recs) ?>)</button>
    <button type="button" class="tab-btn" data-filter-jenis="makanan">🍽️ Makanan</button>
    <button type="button" class="tab-btn" data-filter-jenis="minuman">🥤 Minuman</button>
  </div>
  <div class="search-box">
    <span class="search-icon">🔍</span>
    <input type="text" placeholder="Cari menu atau alasan..." data-rec-search>
  </div>
</div>

<section class="rec-grid" data-rec-grid>
  <?php foreach ($recs as $r):
    $emo = item_emoji($r['nama'], $r['jenis']);
    $q = http_build_query(['mood' => $mood['id'], 'nama' => $r['nama'], 'jenis' => $r['jenis']]);
    $saveUrl = $u ? "catatan_form.php?$q" : 'login.php';
  ?>
    <article class="rec-card mood-<?= e($mood['kode']) ?>"
             data-jenis="<?= e($r['jenis']) ?>"
             data-mood="<?= e($mood['kode']) ?>"
             data-nama="<?= e($r['nama']) ?>"
             data-alasan="<?= e($r['alasan']) ?>"
             data-emoji="<?= e($emo) ?>"
             data-save-url="<?= e($saveUrl) ?>"
             data-search="<?= e(mb_strtolower($r['nama'] . ' ' . $r['alasan'] . ' ' . $mood['nama'])) ?>">
      <div class="rec-art">
        <span class="rec-art-emoji"><?= e($emo) ?></span>
        <div class="rec-art-tags">
          <span class="tag <?= e($r['jenis']) ?>"><?= $r['jenis'] === 'makanan' ? '🍽️ Makanan' : '🥤 Minuman' ?></span>
          <span class="tag mood-pill"><?= e($mood['emoji']) ?> <?= e($mood['nama']) ?></span>
        </div>
      </div>
      <div class="rec-body">
        <h3><?= e($r['nama']) ?></h3>
        <p><?= e($r['alasan']) ?></p>
        <div class="rec-foot">
          <a class="btn small full" href="<?= e($saveUrl) ?>">
            <?= $u ? '＋ Simpan ke Catatan' : 'Masuk untuk Menyimpan' ?>
          </a>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</section>

<div id="rec-empty" class="empty-state hidden mt-2">
  <span class="empty-emoji">🔍</span>
  <h3>Menu tidak ditemukan</h3>
  <p>Coba ganti kata kunci pencarian atau pilih tab jenis lainnya.</p>
</div>

<!-- Surprise Me Modal -->
<div class="modal-backdrop" id="surprise-modal" role="dialog" aria-modal="true" aria-labelledby="sp-title">
  <div class="modal-box">
    <span class="modal-emoji" id="sp-emoji">🍜</span>
    <span class="tag makanan" id="sp-tag" style="margin-bottom:.65rem;">🍽️ Makanan</span>
    <h3 id="sp-title">Rekomendasi Acak</h3>
    <p id="sp-desc"></p>
    <div class="modal-actions">
      <a class="btn" id="sp-cta" href="catatan_form.php"><?= $u ? 'Simpan ke Catatan' : 'Masuk untuk Menyimpan' ?></a>
      <button type="button" class="btn secondary" id="sp-again">🎲 Putar Lagi</button>
      <button type="button" class="btn ghost" data-modal-close>Tutup</button>
    </div>
  </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
