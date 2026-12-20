<?php
$title = 'Beranda';
require __DIR__ . '/header.php';
$moods = all_moods();
$totalRecs = (int)db()->query('SELECT COUNT(*) FROM rekomendasi')->fetchColumn();

// Build showcase rotator payload (mood + top 3 recs)
$showcase = [];
$recStmt = db()->prepare('SELECT nama, jenis FROM rekomendasi WHERE mood_id = ? LIMIT 3');
foreach ($moods as $m) {
    $recStmt->execute([$m['id']]);
    $showcase[] = [
        'kode' => $m['kode'],
        'nama' => $m['nama'],
        'emoji' => $m['emoji'],
        'deskripsi' => $m['deskripsi'],
        'recs' => $recStmt->fetchAll(),
    ];
}
$first = $showcase[0] ?? null;
?>

<section class="hero-home">
  <div>
    <span class="eyebrow"><span class="dot-pulse"></span> Mood-Based Food Journal</span>
    <h1 class="hero-title">
      Makanan tepat untuk setiap <span class="text-grad">mood</span> hari ini.
    </h1>
    <p class="hero-sub">
      Bingung mau makan atau minum apa? Pilih suasana hatimu, dapatkan kurasi menu lokal &amp; favorit, lalu simpan pengalaman rasamu di jurnal pribadi.
    </p>
    <div class="hero-ctas">
      <a class="btn lg" href="#pilih-mood">Pilih Mood Sekarang ↓</a>
      <a class="btn secondary lg" href="jelajah.php">🔎 Jelajah Semua Menu</a>
    </div>
    <div class="hero-metrics">
      <div class="metric-item">
        <strong><?= count($moods) ?> Mood</strong>
        <span>Pilihan perasaan</span>
      </div>
      <div class="metric-item">
        <strong><?= $totalRecs ?>+ Menu</strong>
        <span>Makanan &amp; minuman</span>
      </div>
      <div class="metric-item">
        <strong>Gratis</strong>
        <span>Jurnal rasa pribadi</span>
      </div>
    </div>
  </div>

  <?php if ($first): ?>
  <div class="hero-visual">
    <div class="floating-pill p1">⭐ Rating 1–5</div>
    <div class="floating-pill p2">🐳 Running on Docker</div>
    <div class="showcase-card">
      <div class="showcase-head">
        <span>Preview Rekomendasi</span>
        <span>Otomatis Berganti</span>
      </div>
      <div class="showcase-mood">
        <div class="showcase-emoji" id="sc-emoji"><?= e($first['emoji']) ?></div>
        <div>
          <h4 id="sc-title">Mood: <?= e($first['nama']) ?></h4>
          <p id="sc-desc"><?= e($first['deskripsi']) ?></p>
        </div>
      </div>
      <div class="showcase-list" id="sc-list">
        <?php foreach ($first['recs'] as $r): ?>
          <div class="showcase-item">
            <span><?= e(item_emoji($r['nama'], $r['jenis'])) ?> <?= e($r['nama']) ?></span>
            <span class="tag <?= e($r['jenis']) ?>"><?= $r['jenis'] === 'makanan' ? '🍽️ Makanan' : '🥤 Minuman' ?></span>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="mt-2">
        <a id="sc-link" class="btn full small" href="rekomendasi.php?mood=<?= e($first['kode']) ?>">Lihat semua untuk mood ini →</a>
      </div>
    </div>
    <script type="application/json" id="showcase-data"><?= json_encode($showcase, JSON_UNESCAPED_UNICODE) ?></script>
  </div>
  <?php endif; ?>
</section>

<section id="pilih-mood" style="scroll-margin-top: 90px;">
  <div class="section-head">
    <div>
      <h2>Bagaimana perasaanmu sekarang?</h2>
      <p>Klik salah satu kartu mood di bawah untuk melihat menu terbaik yang cocok buatmu.</p>
    </div>
    <a class="btn secondary small" href="jelajah.php">Lihat semua <?= $totalRecs ?> menu →</a>
  </div>

  <div class="mood-grid">
    <?php foreach ($moods as $m): ?>
      <a class="mood-card mood-<?= e($m['kode']) ?>" href="rekomendasi.php?mood=<?= e($m['kode']) ?>">
        <div class="mood-card-top">
          <div class="mood-bubble"><?= e($m['emoji']) ?></div>
          <span class="mood-count"><?= (int)$m['rec_count'] ?> menu</span>
        </div>
        <h3><?= e($m['nama']) ?></h3>
        <p><?= e($m['deskripsi']) ?></p>
        <span class="mood-cta">Lihat rekomendasi <span class="arrow">→</span></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section class="steps-strip">
  <div class="step-card">
    <div class="step-num">1</div>
    <div>
      <h4>Pilih Mood</h4>
      <p>Tentukan apakah kamu sedang senang, stres, lelah, bosan, atau butuh ketenangan.</p>
    </div>
  </div>
  <div class="step-card">
    <div class="step-num">2</div>
    <div>
      <h4>Temukan Menu Pas</h4>
      <p>Filter makanan atau minuman, atau tekan tombol "Kejutkan Saya" kalau masih bingung.</p>
    </div>
  </div>
  <div class="step-card">
    <div class="step-num">3</div>
    <div>
      <h4>Catat &amp; Beri Rating</h4>
      <p>Simpan pengalamanmu, lihat statistik mood terbanyak, dan kenali comfort food favoritmu.</p>
    </div>
  </div>
</section>

<?php if (!$u): ?>
<section class="cta-banner">
  <div>
    <h3>Simpan semua comfort food favoritmu</h3>
    <p>Buat akun gratis dalam hitungan detik untuk mencatat menu, memberi bintang, dan memantau tren mood harianmu.</p>
  </div>
  <a class="btn lg" href="register.php">Buat Akun Gratis →</a>
</section>
<?php else: ?>
<section class="cta-banner">
  <div>
    <h3>Siap mencatat momen kulinermu hari ini?</h3>
    <p>Tambahkan makanan atau minuman yang baru saja kamu nikmati dan pantau statistik mood pribadimu.</p>
  </div>
  <a class="btn lg" href="catatan_form.php">+ Tambah Catatan Baru</a>
</section>
<?php endif; ?>

<?php require __DIR__ . '/footer.php'; ?>
