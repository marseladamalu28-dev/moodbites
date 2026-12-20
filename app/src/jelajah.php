<?php
$title = 'Jelajah Menu';
require __DIR__ . '/header.php';
$moods = all_moods();
$recs = db()->query('
    SELECT r.*, m.kode AS mood_kode, m.nama AS mood_nama, m.emoji AS mood_emoji
    FROM rekomendasi r
    JOIN moods m ON m.id = r.mood_id
    ORDER BY m.id, r.jenis, r.nama
')->fetchAll();
?>

<section class="page-head">
  <div>
    <h1>Jelajah Semua Menu 🍽️</h1>
    <p>Temukan inspirasi dari seluruh <strong id="rec-count"><?= count($recs) ?> menu ditemukan</strong> lintas mood.</p>
  </div>
  <button type="button" class="btn" data-surprise-btn>🎲 Pilih Acak Untukku</button>
</section>

<div class="mood-switcher">
  <button type="button" class="chip active" data-filter-mood="all">✨ Semua Mood</button>
  <?php foreach ($moods as $m): ?>
    <button type="button" class="chip mood-<?= e($m['kode']) ?>" data-filter-mood="<?= e($m['kode']) ?>">
      <span><?= e($m['emoji']) ?></span>
      <span><?= e($m['nama']) ?></span>
    </button>
  <?php endforeach; ?>
</div>

<div class="toolbar">
  <div class="tab-group" role="tablist" aria-label="Filter jenis menu">
    <button type="button" class="tab-btn active" data-filter-jenis="all">Semua</button>
    <button type="button" class="tab-btn" data-filter-jenis="makanan">🍽️ Makanan</button>
    <button type="button" class="tab-btn" data-filter-jenis="minuman">🥤 Minuman</button>
  </div>
  <div class="search-box">
    <span class="search-icon">🔍</span>
    <input type="text" placeholder="Cari seblak, kopi, teh, es krim..." data-rec-search>
  </div>
</div>

<section class="rec-grid" data-rec-grid>
  <?php foreach ($recs as $r):
    $emo = item_emoji($r['nama'], $r['jenis']);
    $q = http_build_query(['mood' => $r['mood_id'], 'nama' => $r['nama'], 'jenis' => $r['jenis']]);
    $saveUrl = $u ? "catatan_form.php?$q" : 'login.php';
  ?>
    <article class="rec-card mood-<?= e($r['mood_kode']) ?>"
             data-jenis="<?= e($r['jenis']) ?>"
             data-mood="<?= e($r['mood_kode']) ?>"
             data-nama="<?= e($r['nama']) ?>"
             data-alasan="<?= e($r['alasan']) ?>"
             data-emoji="<?= e($emo) ?>"
             data-save-url="<?= e($saveUrl) ?>"
             data-search="<?= e(mb_strtolower($r['nama'] . ' ' . $r['alasan'] . ' ' . $r['mood_nama'] . ' ' . $r['jenis'])) ?>">
      <div class="rec-art">
        <span class="rec-art-emoji"><?= e($emo) ?></span>
        <div class="rec-art-tags">
          <span class="tag <?= e($r['jenis']) ?>"><?= $r['jenis'] === 'makanan' ? '🍽️ Makanan' : '🥤 Minuman' ?></span>
          <a class="tag mood-pill" href="rekomendasi.php?mood=<?= e($r['mood_kode']) ?>"><?= e($r['mood_emoji']) ?> <?= e($r['mood_nama']) ?></a>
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
  <span class="empty-emoji">🤔</span>
  <h3>Tidak ada menu yang cocok</h3>
  <p>Coba ubah filter mood, jenis, atau kata kunci pencarianmu.</p>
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
