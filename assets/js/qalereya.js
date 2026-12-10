/* ELLA — Qalereya: növə görə süzgəc və böyük baxış (şəkil / video) */
(function () {
  'use strict';
  var grid = document.querySelector('.gal-grid');
  var box = document.querySelector('.gal-box');
  if (!grid || !box) return;

  var items = Array.prototype.slice.call(grid.querySelectorAll('.gal-item'));
  var media = box.querySelector('.gal-box__media');
  var cap = box.querySelector('.gal-box__cap');
  var count = box.querySelector('.gal-box__count');
  var prev = box.querySelector('.gal-box__prev');
  var next = box.querySelector('.gal-box__next');
  var list = [];
  var idx = 0;
  var lastFocus = null;

  /* Süzgəc */
  var tabs = Array.prototype.slice.call(document.querySelectorAll('.grad-tab'));
  tabs.forEach(function (t) {
    t.addEventListener('click', function () {
      var f = t.getAttribute('data-filter');
      tabs.forEach(function (x) {
        var on = x === t;
        x.classList.toggle('is-active', on);
        x.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      items.forEach(function (it) { it.hidden = f !== 'all' && it.getAttribute('data-type') !== f; });
    });
  });

  function visible() { return items.filter(function (it) { return !it.hidden; }); }

  function render() {
    var it = list[idx];
    media.innerHTML = '';
    var yt = it.getAttribute('data-yt');
    var vid = it.getAttribute('data-video');
    var full = it.getAttribute('data-full');
    var title = it.getAttribute('data-title') || '';
    if (yt) {
      var f = document.createElement('iframe');
      f.className = 'gal-box__yt';
      f.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(yt) + '?autoplay=1&playsinline=1&rel=0';
      f.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
      f.allowFullscreen = true;
      f.title = title || 'Video';
      media.appendChild(f);
    } else if (vid) {
      var v = document.createElement('video');
      v.src = vid;
      v.controls = true;
      v.autoplay = true;
      v.playsInline = true;
      if (full) v.poster = full;
      media.appendChild(v);
    } else {
      var img = document.createElement('img');
      img.src = full;
      img.alt = title || 'ELLA Tədris Mərkəzi — şəkil';
      media.appendChild(img);
    }
    cap.textContent = title;
    var many = list.length > 1;
    prev.hidden = next.hidden = !many;
    count.textContent = many ? (idx + 1) + ' / ' + list.length : '';
  }

  function open(it) {
    list = visible();
    idx = Math.max(0, list.indexOf(it));
    lastFocus = document.activeElement;
    box.hidden = false;
    document.body.classList.add('gal-lock');
    render();
    box.querySelector('.gal-box__close').focus({ preventScroll: true });
  }
  function close() {
    box.hidden = true;
    media.innerHTML = '';
    document.body.classList.remove('gal-lock');
    if (lastFocus) lastFocus.focus({ preventScroll: true });
  }
  function step(d) {
    if (list.length < 2) return;
    idx = (idx + d + list.length) % list.length;
    render();
  }

  items.forEach(function (it) {
    it.querySelector('.gal-item__btn').addEventListener('click', function () { open(it); });
  });
  Array.prototype.forEach.call(box.querySelectorAll('[data-close]'), function (b) { b.addEventListener('click', close); });
  prev.addEventListener('click', function () { step(-1); });
  next.addEventListener('click', function () { step(1); });
  document.addEventListener('keydown', function (e) {
    if (box.hidden) return;
    if (e.key === 'Escape') close();
    else if (e.key === 'ArrowLeft') step(-1);
    else if (e.key === 'ArrowRight') step(1);
  });

  /* Telefonda sürüşdürmə ilə keçid */
  var sx = null;
  media.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
  media.addEventListener('touchend', function (e) {
    if (sx === null) return;
    var dx = e.changedTouches[0].clientX - sx;
    sx = null;
    if (Math.abs(dx) > 50 && !list[idx].getAttribute('data-yt')) step(dx < 0 ? 1 : -1);
  });
})();
