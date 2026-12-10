/* ELLA — saytın ümumi UX təkmilləşdirmələri:
   1) Axtarış pəncərəsi (header-dəki axtarış ikonu)
   2) Mobil menyu: fon qaralması, bayıra toxunanda / Esc / link seçiləndə bağlanma, arxa fonun sürüşməməsi */
(function () {
  var html = document.documentElement;

  /* ---------------- 1. Axtarış ---------------- */
  var INDEX = [
    { t: 'Kosmetologiya kursu', d: 'Dəri analizi, üz təmizləmə, pilinq, aparat prosedurları', u: 'kurs-proqramlari.php?kurs=kosmetologiya', g: 'Kurs', k: 'kosmetoloq üz dəri pilinq' },
    { t: 'Lazer kursu', d: 'Lazer epilyasiya, parametr seçimi, təhlükəsizlik', u: 'kurs-proqramlari.php?kurs=lazer', g: 'Kurs', k: 'epilyasiya aparat' },
    { t: 'Dırnaq kursu', d: 'Manikür, pedikür, gel-lak və dizayn', u: 'kurs-proqramlari.php?kurs=dirnaq', g: 'Kurs', k: 'manikür pedikür gel lak nail' },
    { t: 'Vizaj kursu', d: 'Gündəlik, axşam və gəlin makiyajı', u: 'kurs-proqramlari.php?kurs=vizaj', g: 'Kurs', k: 'makiyaj vizajist makeup' },
    { t: 'Saç kursu', d: 'Kəsim, fen ilə düzüm və saç qulluğu', u: 'kurs-proqramlari.php?kurs=sac', g: 'Kurs', k: 'bərbər stilist kəsim fen' },
    { t: 'Colorstika kursu', d: 'Rəng nəzəriyyəsi və saç boyama', u: 'kurs-proqramlari.php?kurs=colorstika', g: 'Kurs', k: 'boyama rəng kolorist' },
    { t: 'Qaş-permanent kursu', d: 'Qaş dizaynı və permanent texnikaları', u: 'kurs-proqramlari.php?kurs=qas-permanent', g: 'Kurs', k: 'qaş permanent tatuaj' },
    { t: 'Kosmetologiya praktikası', d: 'Salonda real müştəri ilə üz qulluğu', u: 'salonda-praktika.php?kurs=kosmetologiya', g: 'Praktika', k: 'təcrübə' },
    { t: 'Lazer praktikası', d: 'Mütəxəssis nəzarəti ilə lazer prosedurları', u: 'salonda-praktika.php?kurs=lazer', g: 'Praktika', k: 'təcrübə epilyasiya' },
    { t: 'Dırnaq praktikası', d: 'Manikür və dizayn işləri real müştəri ilə', u: 'salonda-praktika.php?kurs=dirnaq', g: 'Praktika', k: 'təcrübə manikür' },
    { t: 'Vizaj praktikası', d: 'Müxtəlif üz tiplərində makiyaj', u: 'salonda-praktika.php?kurs=vizaj', g: 'Praktika', k: 'təcrübə makiyaj' },
    { t: 'Saç praktikası', d: 'Kəsim və düzüm işləri salonda', u: 'salonda-praktika.php?kurs=sac', g: 'Praktika', k: 'təcrübə' },
    { t: 'Colorstika praktikası', d: 'Boyama texnikaları real saç üzərində', u: 'salonda-praktika.php?kurs=colorstika', g: 'Praktika', k: 'təcrübə boyama' },
    { t: 'Qaş-permanent praktikası', d: 'Qaş dizaynı və permanent işləri', u: 'salonda-praktika.php?kurs=qas-permanent', g: 'Praktika', k: 'təcrübə' },
    { t: 'Bütün kurslar', d: 'Bütün kurs proqramlarına baxın', u: 'kurs-proqramlari.php', g: 'Səhifə', k: 'kurslar proqram təlim' },
    { t: 'Salonda praktika', d: 'Real salon mühitində təcrübə', u: 'salonda-praktika.php', g: 'Səhifə', k: 'praktika təcrübə' },
    { t: 'Qeydiyyat', d: 'Kursa yazılın — 6 sualdan ibarət qısa forma', u: 'qeydiyyat.php', g: 'Səhifə', k: 'yazıl müraciət qeydiyyat' },
    { t: 'Salon xidmətləri', d: 'ELLA salonunda gözəllik xidmətləri', u: 'salon.php', g: 'Səhifə', k: 'xidmət salon' },
    { t: 'Bizim hekayəmiz', d: '2020-ci ildən gözəllik sahəsində', u: 'hekayemiz.php', g: 'Səhifə', k: 'haqqımızda tarix ella' },
    { t: 'Məzunlarımız', d: '1000-dən çox məzun', u: 'mezunlarimiz.php', g: 'Səhifə', k: 'məzun tələbə' },
    { t: 'Qalereya', d: 'Dərslərdən, tələbə işlərindən şəkil və videolar', u: 'qalereya.php', g: 'Səhifə', k: 'video foto şəkil işlər qalereya' },
    { t: 'Sertifikatı yoxla', d: 'Sertifikat kodunu daxil edib yoxlayın', u: '#', g: 'Xidmət', k: 'sertifikat kod verified', a: 'cert' },
    { t: 'Əlaqə', d: 'Ünvan, telefon və sosial şəbəkələr', u: '#elaqe', g: 'Səhifə', k: 'telefon ünvan whatsapp instagram' }
  ];
  /* Kurs və praktikalar admin paneldən gəlir (window.ELLA_DATA) */
  var D = window.ELLA_DATA;
  if (D && D.courses) {
    INDEX = INDEX.filter(function (it) { return it.g !== 'Kurs' && it.g !== 'Praktika'; });
    var extra = [];
    D.courses.forEach(function (c) {
      extra.push({ t: c.name, d: c.desc || '', u: 'kurs-proqramlari.php?kurs=' + encodeURIComponent(c.id), g: 'Kurs', k: (c.short || '') + ' ' + (c.about || '') });
    });
    (D.practices || []).forEach(function (c) {
      extra.push({ t: c.name, d: c.desc || '', u: 'salonda-praktika.php?kurs=' + encodeURIComponent(c.id), g: 'Praktika', k: 'təcrübə' });
    });
    INDEX = extra.concat(INDEX);
  }
  var POPULAR = ['Kosmetologiya', 'Lazer', 'Dırnaq', 'Vizaj', 'Saç', 'Sertifikat'];

  function fold(s) {
    return String(s || '').toLocaleLowerCase('az')
      .replace(/ə/g, 'e').replace(/ı/g, 'i').replace(/i̇/g, 'i').replace(/ö/g, 'o').replace(/ü/g, 'u')
      .replace(/ç/g, 'c').replace(/ş/g, 's').replace(/ğ/g, 'g')
      .normalize('NFD').replace(/[̀-ͯ]/g, '');
  }
  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; });
  }
  INDEX.forEach(function (it) { it.f = fold(it.t + ' ' + it.d + ' ' + it.g + ' ' + it.k); it.ft = fold(it.t); });

  var ICON_SEARCH = '<svg viewBox="0 0 30 30" fill="none" aria-hidden="true"><circle cx="14" cy="14" r="7.5" stroke="currentColor" stroke-width="1.4"/><path d="M19.5 19.5l4 4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>';
  var ICON_ARROW = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>';

  var box = document.createElement('div');
  box.innerHTML =
    '<div class="sx-modal" id="sx-modal" hidden>' +
      '<div class="sx-modal__overlay" data-sx-close></div>' +
      '<div class="sx-modal__panel" role="dialog" aria-modal="true" aria-label="Saytda axtarış">' +
        '<form class="sx-form" role="search" novalidate>' +
          '<span class="sx-form__icon">' + ICON_SEARCH + '</span>' +
          '<label class="visually-hidden" for="sx-input">Axtarış</label>' +
          '<input class="sx-form__input" id="sx-input" type="search" autocomplete="off" enterkeyhint="search" placeholder="Kurs, praktika və ya səhifə axtarın">' +
          '<button type="button" class="sx-form__clear" aria-label="Təmizlə" hidden><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M7 7l10 10M17 7L7 17"/></svg></button>' +
          '<button type="button" class="sx-form__close" data-sx-close>Bağla</button>' +
        '</form>' +
        '<div class="sx-body">' +
          '<div class="sx-popular"><p class="sx-label">Populyar axtarışlar</p><div class="sx-chips"></div></div>' +
          '<div class="sx-results" aria-live="polite"></div>' +
        '</div>' +
      '</div>' +
    '</div>';
  var modal = box.firstChild;
  document.body.appendChild(modal);
  var input = modal.querySelector('.sx-form__input');
  var clearBtn = modal.querySelector('.sx-form__clear');
  var results = modal.querySelector('.sx-results');
  var popular = modal.querySelector('.sx-popular');
  var chips = modal.querySelector('.sx-chips');
  var lastFocus = null, active = -1;

  chips.innerHTML = POPULAR.map(function (p) { return '<button type="button" class="sx-chip">' + esc(p) + '</button>'; }).join('');

  function search(q) {
    var f = fold(q).trim();
    if (!f) return [];
    var words = f.split(/\s+/);
    return INDEX.map(function (it) {
      var score = 0;
      for (var i = 0; i < words.length; i++) {
        if (it.f.indexOf(words[i]) === -1) return null;
        if (it.ft.indexOf(words[i]) === 0) score += 3;
        else if (it.ft.indexOf(words[i]) > -1) score += 2;
        else score += 1;
      }
      if (it.g === 'Kurs') score += .5;
      return { it: it, s: score };
    }).filter(Boolean).sort(function (a, b) { return b.s - a.s; }).map(function (x) { return x.it; });
  }

  function render() {
    var q = input.value;
    clearBtn.hidden = !q;
    active = -1;
    if (!q.trim()) { results.innerHTML = ''; popular.hidden = false; return; }
    popular.hidden = true;
    var list = search(q);
    if (!list.length) {
      results.innerHTML = '<div class="sx-empty"><b>Nəticə tapılmadı</b><p>“' + esc(q) + '” üzrə heç nə tapılmadı. Başqa söz yazın və ya <a href="kurs-proqramlari.php">bütün kurslara</a> baxın.</p></div>';
      return;
    }
    results.innerHTML = '<p class="sx-label">Nəticələr (' + list.length + ')</p><ul class="sx-list">' + list.map(function (it) {
      return '<li><a class="sx-item' + (it.a === 'cert' ? ' js-cert-open' : '') + '" href="' + esc(it.u) + '">' +
        '<span class="sx-item__tag">' + esc(it.g) + '</span>' +
        '<span class="sx-item__text"><b>' + esc(it.t) + '</b><small>' + esc(it.d) + '</small></span>' +
        '<span class="sx-item__arrow">' + ICON_ARROW + '</span></a></li>';
    }).join('') + '</ul>';
  }

  function openSearch() {
    lastFocus = document.activeElement;
    closeDrawer();
    modal.hidden = false;
    html.classList.add('sx-noscroll');
    render();
    setTimeout(function () { input.focus(); }, 30);
  }
  function closeSearch() {
    if (modal.hidden) return;
    modal.hidden = true;
    html.classList.remove('sx-noscroll');
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }

  input.addEventListener('input', render);
  clearBtn.addEventListener('click', function () { input.value = ''; render(); input.focus(); });
  chips.addEventListener('click', function (e) {
    var c = e.target.closest('.sx-chip');
    if (c) { input.value = c.textContent; render(); input.focus(); }
  });
  modal.querySelector('.sx-form').addEventListener('submit', function (e) {
    e.preventDefault();
    var items = results.querySelectorAll('.sx-item');
    var target = items[active > -1 ? active : 0];
    if (target) target.click();
  });
  modal.addEventListener('click', function (e) {
    if (e.target.closest('[data-sx-close]')) { closeSearch(); return; }
    var a = e.target.closest('.sx-item');
    if (a) {
      closeSearch();
      /* Eyni səhifədəki hissəyə keçid */
      var href = a.getAttribute('href');
      if (href.charAt(0) === '#' && href.length > 1) {
        var t = document.querySelector(href);
        if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
      }
    }
  });
  document.addEventListener('keydown', function (e) {
    if (modal.hidden) return;
    var items = results.querySelectorAll('.sx-item');
    if (e.key === 'Escape') { closeSearch(); }
    else if ((e.key === 'ArrowDown' || e.key === 'ArrowUp') && items.length) {
      e.preventDefault();
      active = (active + (e.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length;
      items.forEach(function (it, i) { it.classList.toggle('is-active', i === active); });
      items[active].scrollIntoView({ block: 'nearest' });
    }
  });

  /* Header-dəki axtarış ikonu (details/summary) — öz pəncərəmizi aç */
  document.querySelectorAll('.header__search summary, .header__icon--search').forEach(function (s) {
    s.addEventListener('click', function (e) {
      e.preventDefault();
      var d = s.closest('details');
      if (d) d.removeAttribute('open');
      openSearch();
    });
    s.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openSearch(); }
    });
  });
  document.addEventListener('click', function (e) {
    var t = e.target.closest && e.target.closest('.js-search-open');
    if (t) { e.preventDefault(); openSearch(); }
  });

  /* ---------------- 2. Mobil menyu ---------------- */
  var drawer = document.querySelector('.SidebarMenu');
  var overlay = document.createElement('div');
  overlay.className = 'sx-drawer-overlay';
  document.body.appendChild(overlay);

  function isOpen() { return drawer && drawer.classList.contains('show'); }
  function closeDrawer() {
    if (!drawer) return;
    drawer.classList.remove('show');
    sync();
  }
  function sync() {
    var open = isOpen();
    overlay.classList.toggle('is-visible', open);
    html.classList.toggle('sx-drawer-open', open);
  }
  if (drawer) {
    new MutationObserver(sync).observe(drawer, { attributes: true, attributeFilter: ['class'] });
    overlay.addEventListener('click', closeDrawer);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && isOpen()) closeDrawer(); });
    /* Səhifə linki seçiləndə menyunu bağla (alt menyu açan başlıqlar istisna) */
    drawer.addEventListener('click', function (e) {
      var a = e.target.closest('a[href]');
      if (!a) return;
      var li = a.parentElement;
      if (li && li.querySelector(':scope > .dropdown-child_wrap')) return;
      var href = a.getAttribute('href');
      if (!a.classList.contains('js-cert-open') && (!href || href === '#')) return;
      setTimeout(closeDrawer, 0);
    });
    /* Sola sürüşdürəndə bağla */
    var sx = null, sy = null;
    drawer.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; sy = e.touches[0].clientY; }, { passive: true });
    drawer.addEventListener('touchend', function (e) {
      if (sx === null) return;
      var dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy;
      if (dx < -70 && Math.abs(dx) > Math.abs(dy) * 1.5) closeDrawer();
      sx = sy = null;
    }, { passive: true });
    sync();
  }

  /* ---------------- 3. ?kurs=slug ilə kurs pəncərəsini aç ---------------- */
  var m = /[?&]kurs=([^&#]+)/.exec(location.search);
  if (m) {
    var slug = decodeURIComponent(m[1]);
    var tryOpen = function () {
      var li = document.querySelector('li.grid__item[data-course="' + slug.replace(/"/g, '') + '"]');
      var link = li && li.querySelector('.js-crs-open');
      if (link) { li.scrollIntoView({ block: 'center' }); link.click(); }
    };
    if (document.readyState === 'complete') setTimeout(tryOpen, 50);
    else window.addEventListener('load', function () { setTimeout(tryOpen, 50); });
  }
})();
