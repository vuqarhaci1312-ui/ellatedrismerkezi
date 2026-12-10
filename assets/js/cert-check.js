/* ELLA — sertifikat yoxlama: header ikonu ilə açılan pəncərə, kodla axtarış */
(function () {
  var ICON_CHECK = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.2 4.2L19 7"/></svg>';
  var ICON_X = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M7 7l10 10M17 7L7 17"/></svg>';

  var html =
    '<div class="cert-modal" id="cert-modal" hidden>' +
      '<div class="cert-modal__overlay" data-close></div>' +
      '<div class="cert-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="cert-modal-title">' +
        '<button type="button" class="cert-modal__close" data-close aria-label="Bağla"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></button>' +
        '<div class="cert-modal__head">' +
          '<span class="cert-modal__icon"><img src="assets/img/ui/certificate.svg" alt=""></span>' +
          '<h2 class="cert-modal__title" id="cert-modal-title">Sertifikatı yoxla</h2>' +
          '<p class="cert-modal__sub">Sertifikatın üzərindəki kodu daxil edin və onun ELLA Tədris Mərkəzi tərəfindən verildiyini yoxlayın.</p>' +
        '</div>' +
        '<form class="cert-form" novalidate>' +
          '<label class="visually-hidden" for="cert-code">Sertifikat kodu</label>' +
          '<input class="cert-form__input" id="cert-code" name="code" type="text" autocomplete="off" autocapitalize="characters" spellcheck="false" placeholder="Məsələn: ELLA-2025-0001">' +
          '<button class="cert-form__btn" type="submit">Yoxla</button>' +
        '</form>' +
        '<div class="cert-result" aria-live="polite"></div>' +
      '</div>' +
    '</div>';

  var wrap = document.createElement('div');
  wrap.innerHTML = html;
  var modal = wrap.firstChild;
  document.body.appendChild(modal);

  var dialog = modal.querySelector('.cert-modal__dialog');
  var form = modal.querySelector('.cert-form');
  var input = modal.querySelector('.cert-form__input');
  var result = modal.querySelector('.cert-result');
  var lastFocus = null;

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function norm(s) { return String(s || '').toUpperCase().replace(/\s+/g, ''); }

  /* Statik versiyada (məs. Vercel, PHP yoxdur) sertifikatlar certs.json faylından yoxlanılır */
  function certKey(s) { return String(s || '').toUpperCase().replace(/[\s\u2010-\u2015._-]+/g, ''); }
  var certCache = null;
  function findCertStatic(code, done) {
    function look() {
      var k = certKey(code);
      for (var i = 0; i < certCache.length; i++) {
        if (certKey(certCache[i].code) === k) return done(null, { code: certCache[i].code, data: certCache[i] });
      }
      done(null, null);
    }
    if (certCache) return look();
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'certs.json');
    xhr.timeout = 15000;
    xhr.onload = function () {
      var r = null;
      try { r = JSON.parse(xhr.responseText); } catch (e) {}
      if (xhr.status === 200 && r && r.length !== undefined) { certCache = r; look(); }
      else done(new Error('server'));
    };
    xhr.onerror = xhr.ontimeout = function () { done(new Error('network')); };
    xhr.send();
  }

  /* Sertifikat serverdə yoxlanılır (api/cert.php) — kodlar saytın kodunda görünmür */
  function findCert(code, done) {
    if (window.ELLA_STATIC) return findCertStatic(code, done);
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'api/cert.php?code=' + encodeURIComponent(norm(code)));
    xhr.timeout = 15000;
    xhr.onload = function () {
      var r = null;
      try { r = JSON.parse(xhr.responseText); } catch (e) {}
      if (xhr.status === 200 && r && r.found) done(null, { code: r.cert.code, data: r.cert });
      else if (xhr.status === 404 || (r && r.found === false)) done(null, null);
      else done(new Error('server'));
    };
    xhr.onerror = xhr.ontimeout = function () { done(new Error('network')); };
    xhr.send();
  }

  /* Şəkli olmayan sertifikat üçün sertifikat görüntüsünü çək */
  function drawCert(code, c) {
    return '<svg class="cert-art" viewBox="0 0 1000 707" role="img" aria-label="' + esc(c.course) + ' sertifikatı, ' + esc(c.name) + '" xmlns="http://www.w3.org/2000/svg">' +
      '<defs><linearGradient id="certBg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#e2eafb"/><stop offset="1" stop-color="#eff4fc"/></linearGradient></defs>' +
      '<rect width="1000" height="707" fill="url(#certBg)"/>' +
      '<rect x="28" y="28" width="944" height="651" fill="#fff" rx="6"/>' +
      '<rect x="44" y="44" width="912" height="619" fill="none" stroke="#2447c4" stroke-width="1.5" rx="4"/>' +
      '<image href="assets/img/ella-logo.png" x="450" y="62" width="100" height="108"/>' +
      '<text x="500" y="232" text-anchor="middle" font-family="Georgia,serif" font-size="54" font-style="italic" fill="#1d1d1f">Sertifikat</text>' +
      '<text x="500" y="282" text-anchor="middle" font-family="Inter,Arial,sans-serif" font-size="17" fill="#6e6e73">Bu sertifikat təsdiq edir ki,</text>' +
      '<text x="500" y="352" text-anchor="middle" font-family="Inter,Arial,sans-serif" font-size="40" font-weight="600" fill="#1d1d1f" letter-spacing="-.5">' + esc(c.name) + '</text>' +
      '<line x1="290" y1="378" x2="710" y2="378" stroke="#e5e5e5"/>' +
      '<text x="500" y="420" text-anchor="middle" font-family="Inter,Arial,sans-serif" font-size="17" fill="#6e6e73">ELLA Tədris Mərkəzində</text>' +
      '<text x="500" y="458" text-anchor="middle" font-family="Inter,Arial,sans-serif" font-size="24" font-weight="600" fill="#2447c4">' + esc(c.course) + '</text>' +
      '<text x="500" y="492" text-anchor="middle" font-family="Inter,Arial,sans-serif" font-size="17" fill="#6e6e73">proqramını uğurla başa vurmuşdur.</text>' +
      '<text x="150" y="590" font-family="Inter,Arial,sans-serif" font-size="13" fill="#6e6e73">Tarix</text>' +
      '<text x="150" y="616" font-family="Inter,Arial,sans-serif" font-size="18" font-weight="600" fill="#1d1d1f">' + esc(c.date) + '</text>' +
      '<text x="850" y="590" text-anchor="end" font-family="Inter,Arial,sans-serif" font-size="13" fill="#6e6e73">Sertifikat kodu</text>' +
      '<text x="850" y="616" text-anchor="end" font-family="Inter,Arial,sans-serif" font-size="18" font-weight="600" fill="#1d1d1f">' + esc(code) + '</text>' +
      '<circle cx="500" cy="590" r="40" fill="#2447c4"/><circle cx="500" cy="590" r="33" fill="none" stroke="#fff" stroke-width="1.5" stroke-dasharray="3 4"/>' +
      '<path d="M484 591l11 11 22-23" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>' +
    '</svg>';
  }

  function show(code) {
    var raw = String(code || '').trim();
    modal.classList.remove('is-found');
    if (!raw) {
      result.innerHTML = '<div class="cert-msg cert-msg--warn">Zəhmət olmasa sertifikat kodunu daxil edin.</div>';
      input.focus();
      return;
    }
    var btn = form.querySelector('button[type=submit]');
    if (btn) btn.disabled = true;
    result.innerHTML = '<div class="cert-msg">Yoxlanılır…</div>';
    findCert(raw, function (err, hit) {
    if (btn) btn.disabled = false;
    if (err) {
      result.innerHTML = '<div class="cert-msg cert-msg--warn" role="alert">Bağlantı xətası baş verdi. Zəhmət olmasa bir az sonra yenidən yoxlayın.</div>';
      return;
    }
    if (!hit) {
      result.innerHTML =
        '<div class="cert-msg cert-msg--error" role="alert">' +
          '<span class="cert-msg__icon">' + ICON_X + '</span>' +
          '<div><b>Sertifikat tapılmadı</b><p>“' + esc(raw) + '” kodu ilə sistemdə sertifikat yoxdur. Kodu sertifikatdakı kimi düzgün yazdığınızı yoxlayın.</p></div>' +
        '</div>';
      return;
    }
    var c = hit.data;
    var pic = c.img
      ? '<img class="cert-art" src="' + esc(c.img) + '" alt="' + esc(c.course) + ' sertifikatı, ' + esc(c.name) + '">'
      : drawCert(hit.code, c);
    modal.classList.add('is-found');
    result.innerHTML =
      '<div class="cert-found">' +
        '<div class="cert-found__top">' +
          '<span class="cert-verified">' + ICON_CHECK + 'Verified</span>' +
          '<span class="cert-found__note">Bu sertifikat ELLA Tədris Mərkəzi tərəfindən verilib.</span>' +
        '</div>' +
        '<figure class="cert-found__pic">' + pic + '</figure>' +
        '<dl class="cert-found__meta">' +
          '<div><dt>Ad Soyad</dt><dd>' + esc(c.name) + '</dd></div>' +
          '<div><dt>Kurs</dt><dd>' + esc(c.course) + '</dd></div>' +
          '<div><dt>Tarix</dt><dd>' + esc(c.date) + '</dd></div>' +
          '<div><dt>Kod</dt><dd>' + esc(hit.code) + '</dd></div>' +
        '</dl>' +
      '</div>';
    });
  }

  function open(code) {
    lastFocus = document.activeElement;
    modal.hidden = false;
    document.documentElement.classList.add('cert-noscroll');
    if (code) { input.value = code; show(code); }
    setTimeout(function () { input.focus(); }, 30);
  }
  function close() {
    if (modal.hidden) return;
    modal.hidden = true;
    document.documentElement.classList.remove('cert-noscroll');
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }

  form.addEventListener('submit', function (e) { e.preventDefault(); show(input.value); });
  input.addEventListener('input', function () {
    if (result.firstChild && !modal.classList.contains('is-found')) result.innerHTML = '';
  });

  document.addEventListener('click', function (e) {
    var t = e.target.closest && e.target.closest('.js-cert-open');
    if (!t) return;
    e.preventDefault();
    /* Mobil menyu açıqdırsa bağla */
    var drawer = document.querySelector('details[open] > .header__icon--menu');
    if (drawer && drawer.parentNode) drawer.parentNode.removeAttribute('open');
    open();
  });
  modal.addEventListener('click', function (e) { if (e.target.closest('[data-close]')) close(); });

  document.addEventListener('keydown', function (e) {
    if (modal.hidden) return;
    if (e.key === 'Escape') close();
    else if (e.key === 'Tab') {
      var f = Array.prototype.filter.call(dialog.querySelectorAll('button,input,a[href]'), function (el) { return el.offsetParent !== null; });
      if (!f.length) return;
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  /* Sertifikatdakı QR kod / link üçün: səhifə?sertifikat=KOD avtomatik yoxlayır */
  var m = /[?&]sertifikat=([^&#]+)/.exec(location.search);
  if (m) open(decodeURIComponent(m[1].replace(/\+/g, ' ')));
})();
