/* MoodBites interactive UI helpers */
(function () {
  // 1. Theme toggle (Light / Dark)
  const root = document.documentElement;
  const savedTheme = localStorage.getItem('mb-theme');
  if (savedTheme === 'dark' || savedTheme === 'light') {
    root.setAttribute('data-theme', savedTheme);
  }

  document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
    const syncIcon = () => {
      const dark = root.getAttribute('data-theme') === 'dark';
      btn.textContent = dark ? '☀️' : '🌙';
      btn.setAttribute('title', dark ? 'Mode terang' : 'Mode gelap');
    };
    syncIcon();
    btn.addEventListener('click', () => {
      const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      localStorage.setItem('mb-theme', next);
      syncIcon();
    });
  });

  // 2. Mobile menu toggle
  const menuBtn = document.querySelector('[data-menu-toggle]');
  const navLinks = document.querySelector('[data-nav-links]');
  if (menuBtn && navLinks) {
    menuBtn.addEventListener('click', () => {
      navLinks.classList.toggle('open');
      menuBtn.textContent = navLinks.classList.contains('open') ? '✕' : '☰';
    });
  }

  // 3. Auto-dismiss flash alerts
  document.querySelectorAll('.flash[data-autodismiss]').forEach((el) => {
    setTimeout(() => {
      el.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
      el.style.opacity = '0';
      el.style.transform = 'translateY(-6px)';
      setTimeout(() => el.remove(), 360);
    }, 4500);
  });
  document.querySelectorAll('.flash-close').forEach((btn) => {
    btn.addEventListener('click', () => btn.closest('.flash')?.remove());
  });

  // 4. Password visibility toggle
  document.querySelectorAll('[data-pwd-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const input = btn.parentElement?.querySelector('input');
      if (!input) return;
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.textContent = show ? '🙈' : '👁️';
    });
  });

  // 5. Home showcase mood rotator
  const showcaseDataEl = document.getElementById('showcase-data');
  if (showcaseDataEl) {
    try {
      const items = JSON.parse(showcaseDataEl.textContent || '[]');
      const emoEl = document.getElementById('sc-emoji');
      const titleEl = document.getElementById('sc-title');
      const descEl = document.getElementById('sc-desc');
      const listEl = document.getElementById('sc-list');
      const linkEl = document.getElementById('sc-link');
      let idx = 0;
      const render = (m) => {
        if (!emoEl || !titleEl || !descEl || !listEl || !linkEl) return;
        emoEl.textContent = m.emoji;
        titleEl.textContent = 'Mood: ' + m.nama;
        descEl.textContent = m.deskripsi;
        linkEl.href = 'rekomendasi.php?mood=' + encodeURIComponent(m.kode);
        listEl.innerHTML = (m.recs || []).slice(0, 3).map((r) => {
          const badge = r.jenis === 'makanan'
            ? '<span class="tag makanan">🍽️ Makanan</span>'
            : '<span class="tag minuman">🥤 Minuman</span>';
          const icon = r.jenis === 'makanan' ? '🍽️' : '🥤';
          const safe = String(r.nama).replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
          }[c]));
          return `<div class="showcase-item"><span>${icon} ${safe}</span>${badge}</div>`;
        }).join('');
      };
      if (items.length > 1) {
        setInterval(() => {
          idx = (idx + 1) % items.length;
          render(items[idx]);
        }, 4200);
      }
    } catch (_) {}
  }

  // 6. Filterable Recommendation / Jelajah Grid
  const recGrid = document.querySelector('[data-rec-grid]');
  if (recGrid) {
    const cards = Array.from(recGrid.querySelectorAll('.rec-card'));
    const tabBtns = document.querySelectorAll('[data-filter-jenis]');
    const moodBtns = document.querySelectorAll('[data-filter-mood]');
    const searchInput = document.querySelector('[data-rec-search]');
    const emptyEl = document.getElementById('rec-empty');
    const countEl = document.getElementById('rec-count');

    let curJenis = 'all';
    let curMood = 'all';
    let curQuery = '';

    const apply = () => {
      let visible = 0;
      cards.forEach((c) => {
        const matchJenis = curJenis === 'all' || c.dataset.jenis === curJenis;
        const matchMood = curMood === 'all' || c.dataset.mood === curMood;
        const matchQ = !curQuery || (c.dataset.search || '').includes(curQuery);
        const show = matchJenis && matchMood && matchQ;
        c.classList.toggle('hidden', !show);
        if (show) visible++;
      });
      if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
      if (countEl) countEl.textContent = visible + ' menu ditemukan';
    };

    tabBtns.forEach((b) => {
      b.addEventListener('click', () => {
        tabBtns.forEach((x) => x.classList.remove('active'));
        b.classList.add('active');
        curJenis = b.dataset.filterJenis || 'all';
        apply();
      });
    });

    moodBtns.forEach((b) => {
      b.addEventListener('click', () => {
        moodBtns.forEach((x) => x.classList.remove('active'));
        b.classList.add('active');
        curMood = b.dataset.filterMood || 'all';
        apply();
      });
    });

    if (searchInput) {
      searchInput.addEventListener('input', () => {
        curQuery = searchInput.value.trim().toLowerCase();
        apply();
      });
    }

    // Surprise Me picker
    const surpriseBtn = document.querySelector('[data-surprise-btn]');
    const modal = document.getElementById('surprise-modal');
    if (surpriseBtn && modal) {
      const mEmo = document.getElementById('sp-emoji');
      const mTag = document.getElementById('sp-tag');
      const mTitle = document.getElementById('sp-title');
      const mDesc = document.getElementById('sp-desc');
      const mCta = document.getElementById('sp-cta');
      const mAgain = document.getElementById('sp-again');

      const pickRandom = () => {
        const pool = cards.filter((c) => !c.classList.contains('hidden'));
        const list = pool.length ? pool : cards;
        if (!list.length) return;
        const pick = list[Math.floor(Math.random() * list.length)];
        cards.forEach((c) => c.classList.remove('highlight'));
        pick.classList.add('highlight');
        if (mEmo) mEmo.textContent = pick.dataset.emoji || '🍽️';
        if (mTag) {
          mTag.className = 'tag ' + (pick.dataset.jenis || 'makanan');
          mTag.textContent = pick.dataset.jenis === 'minuman' ? '🥤 Minuman' : '🍽️ Makanan';
        }
        if (mTitle) mTitle.textContent = pick.dataset.nama || '';
        if (mDesc) mDesc.textContent = pick.dataset.alasan || '';
        if (mCta) mCta.href = pick.dataset.saveUrl || 'catatan_form.php';
        modal.classList.add('open');
      };

      surpriseBtn.addEventListener('click', pickRandom);
      if (mAgain) mAgain.addEventListener('click', pickRandom);
    }
  }

  // 7. Catatan view toggle (Cards / Table)
  const viewBtns = document.querySelectorAll('[data-view-toggle]');
  const cardView = document.getElementById('notes-cards');
  const tableView = document.getElementById('notes-table');
  if (viewBtns.length && cardView && tableView) {
    const savedView = localStorage.getItem('mb-notes-view') || 'cards';
    const setView = (v) => {
      cardView.classList.toggle('hidden', v !== 'cards');
      tableView.classList.toggle('hidden', v !== 'table');
      viewBtns.forEach((b) => b.classList.toggle('active', b.dataset.viewToggle === v));
      localStorage.setItem('mb-notes-view', v);
    };
    setView(savedView);
    viewBtns.forEach((b) => {
      b.addEventListener('click', () => setView(b.dataset.viewToggle || 'cards'));
    });
  }

  // 8. Delete confirmation modal
  const delModal = document.getElementById('delete-modal');
  const delForm = document.getElementById('delete-modal-form');
  const delId = document.getElementById('delete-modal-id');
  const delName = document.getElementById('delete-modal-name');
  document.querySelectorAll('[data-delete-id]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!delModal || !delId) return;
      delId.value = btn.dataset.deleteId || '';
      if (delName) delName.textContent = btn.dataset.deleteName || 'catatan ini';
      delModal.classList.add('open');
    });
  });

  // Close any modal
  document.querySelectorAll('[data-modal-close]').forEach((btn) => {
    btn.addEventListener('click', () => {
      btn.closest('.modal-backdrop')?.classList.remove('open');
    });
  });
  document.querySelectorAll('.modal-backdrop').forEach((bg) => {
    bg.addEventListener('click', (e) => {
      if (e.target === bg) bg.classList.remove('open');
    });
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('.modal-backdrop.open').forEach((m) => m.classList.remove('open'));
    }
  });

  // 9. Star rating dynamic label
  const starLabels = {
    1: 'Kurang cocok 😕',
    2: 'Lumayan 😐',
    3: 'Cukup enak 🙂',
    4: 'Mantap banget! 😋',
    5: 'Sempurna! 🤩',
  };
  const starOut = document.getElementById('star-label');
  if (starOut) {
    const sync = () => {
      const checked = document.querySelector('input[name="rating"]:checked');
      const v = checked ? Number(checked.value) : 5;
      starOut.textContent = starLabels[v] || '';
    };
    sync();
    document.querySelectorAll('input[name="rating"]').forEach((r) => r.addEventListener('change', sync));
  }

  // 10. Animated bar fills
  requestAnimationFrame(() => {
    document.querySelectorAll('.bar-fill[data-width]').forEach((el) => {
      el.style.width = el.dataset.width + '%';
    });
  });
})();
