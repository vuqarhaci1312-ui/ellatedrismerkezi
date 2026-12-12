/* ELLA Admin — kiçik köməkçilər (menyu, təsdiq, şəkil önizləmə, axtarış) */
(function () {
  'use strict';
  var body = document.body;

  /* Mobil menyu */
  document.addEventListener('click', function (e) {
    if (e.target.closest('[data-sb-open]')) body.classList.add('sb-open');
    else if (e.target.closest('[data-sb-close]')) body.classList.remove('sb-open');
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') body.classList.remove('sb-open');
  });

  /* Mesajı bağla; uğur mesajı bir neçə saniyədən sonra özü çəkilir */
  document.querySelectorAll('.flash').forEach(function (f) {
    var x = f.querySelector('.flash__x');
    if (x) x.addEventListener('click', function () { f.remove(); });
    if (f.classList.contains('flash--ok')) setTimeout(function () { f.style.transition = 'opacity .4s'; f.style.opacity = '0'; setTimeout(function () { f.remove(); }, 400); }, 4000);
  });

  /* Silmədən əvvəl təsdiq */
  document.addEventListener('submit', function (e) {
    var f = e.target;
    var msg = f.getAttribute('data-confirm');
    if (msg && !window.confirm(msg)) { e.preventDefault(); return; }
    var btn = f.querySelector('button[type=submit], button:not([type])');
    if (btn && f.hasAttribute('data-dirty-guard')) {
      dirty = false;
      setTimeout(function () { btn.disabled = true; btn.querySelector('span') && (btn.querySelector('span').textContent = 'Yadda saxlanılır…'); }, 0);
    }
  });

  /* Şifrəni göstər/gizlət */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-pw]');
    if (!b) return;
    var inp = b.parentNode.querySelector('input');
    var show = inp.type === 'password';
    inp.type = show ? 'text' : 'password';
    b.setAttribute('aria-label', show ? 'Şifrəni gizlət' : 'Şifrəni göstər');
  });

  /* Şəkil seçiləndə önizləmə */
  document.querySelectorAll('[data-upload], .up--video').forEach(function (box) {
    box.querySelectorAll('input[type=file]').forEach(function (inp) {
      inp.addEventListener('change', function () {
        var file = inp.files && inp.files[0];
        var name = box.querySelector('[data-upload-name]');
        if (name) name.textContent = file ? file.name + ' (' + (file.size / 1048576).toFixed(1) + ' MB)' : '';
        var prev = box.querySelector('.up__prev');
        if (prev && file && /^image\//.test(file.type)) {
          var img = prev.querySelector('img');
          if (img.dataset.url) URL.revokeObjectURL(img.dataset.url);
          img.dataset.url = URL.createObjectURL(file);
          img.src = img.dataset.url;
          prev.hidden = false;
        }
      });
    });
  });

  /* YouTube linki yazılanda önizləmə */
  function ytId(s) {
    s = String(s || '').trim();
    if (/^[A-Za-z0-9_-]{11}$/.test(s)) return s;
    var m = /(?:youtu\.be\/|youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/|v\/))([A-Za-z0-9_-]{11})/.exec(s);
    return m ? m[1] : '';
  }
  document.querySelectorAll('[data-yt-input]').forEach(function (inp) {
    var prev = inp.parentNode.querySelector('[data-yt-preview]');
    inp.addEventListener('input', function () {
      var id = ytId(inp.value);
      if (!prev) return;
      prev.hidden = !id;
      prev.innerHTML = id ? '<img src="https://img.youtube.com/vi/' + id + '/mqdefault.jpg" alt="">' : '';
    });
  });

  /* "Avtomatik kod" düyməsi */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-fill]');
    if (!b) return;
    var inp = document.querySelector(b.getAttribute('data-fill'));
    if (inp) { inp.value = b.getAttribute('data-value'); inp.focus(); dirty = true; }
  });

  /* Siyahıda axtarış */
  function fold(s) {
    return String(s || '').toLocaleLowerCase('az').replace(/ə/g, 'e').replace(/ı/g, 'i').replace(/ö/g, 'o').replace(/ü/g, 'u')
      .replace(/ç/g, 'c').replace(/ş/g, 's').replace(/ğ/g, 'g').normalize('NFD').replace(/[̀-ͯ]/g, '');
  }
  document.querySelectorAll('[data-filter-list]').forEach(function (inp) {
    var list = document.querySelector(inp.getAttribute('data-filter-list'));
    if (!list) return;
    var rows = Array.prototype.slice.call(list.querySelectorAll('[data-search]'));
    rows.forEach(function (r) { r._s = fold(r.getAttribute('data-search')); });
    var empty = list.parentNode.querySelector('.list__empty');
    inp.addEventListener('input', function () {
      var q = fold(inp.value.trim()).replace(/\s+/g, '');
      var n = 0;
      rows.forEach(function (r) {
        var ok = !q || r._s.replace(/\s+/g, '').indexOf(q) !== -1;
        r.hidden = !ok;
        if (ok) n++;
      });
      if (empty) empty.hidden = n > 0;
    });
  });

  /* Yadda saxlanmamış dəyişiklik varsa, səhifədən çıxanda xəbərdar et */
  var dirty = false;
  document.querySelectorAll('form[data-dirty-guard]').forEach(function (f) {
    f.addEventListener('input', function () { dirty = true; });
    f.addEventListener('change', function () { dirty = true; });
  });
  window.addEventListener('beforeunload', function (e) {
    if (dirty) { e.preventDefault(); e.returnValue = ''; }
  });
})();

/* Toplu şəkil yükləmə: seçilən fayl sayını göstər */
(function () {
  var inp = document.querySelector('[data-bulk-input]');
  if (!inp) return;
  var label = document.querySelector('[data-bulk-label]');
  var btn = document.querySelector('[data-bulk-submit]');
  inp.addEventListener('change', function () {
    var n = inp.files ? inp.files.length : 0;
    label.textContent = n ? n + ' şəkil seçildi' : 'Şəkilləri seçin';
    btn.disabled = !n;
  });
  inp.form.addEventListener('submit', function () {
    btn.disabled = true;
    btn.querySelector('span').textContent = 'Yüklənir…';
  });
})();

/* "Saytın şəkilləri": şəkil seçilən kimi yüklə; dəyişdirilən yerə sürüşdür */
(function () {
  Array.prototype.forEach.call(document.querySelectorAll('input[data-autosubmit]'), function (inp) {
    inp.addEventListener('change', function () {
      if (!inp.files || !inp.files.length) return;
      var btn = inp.closest('label');
      if (btn) { btn.classList.add('is-busy'); var sp = btn.querySelector('span'); if (sp) sp.textContent = 'Yüklənir…'; }
      inp.form.submit();
    });
  });
  var m = /[?&]p=images.*[?&]m=([a-z0-9_]+)/.exec(location.search);
  if (m) { var el = document.getElementById('img-' + m[1]); if (el) el.scrollIntoView({ block: 'center' }); }
})();
