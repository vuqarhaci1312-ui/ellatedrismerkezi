/* ELLA — Məzunlarımız: kursa görə süzgəc və məzun pop-up-ı (solda şəkil, sağda məlumat) */
(function () {
  'use strict';
  var root = document.querySelector('.grad');
  var modal = document.querySelector('.grad-modal');
  if (!root || !modal) return;

  var cards = Array.prototype.slice.call(root.querySelectorAll('.grad-card'));
  var tabs = Array.prototype.slice.call(root.querySelectorAll('.grad-tab'));
  var empty = root.querySelector('.grad-empty');

  /* Süzgəc */
  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      var f = tab.getAttribute('data-filter');
      tabs.forEach(function (t) {
        var on = t === tab;
        t.classList.toggle('is-active', on);
        t.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      var shown = 0;
      cards.forEach(function (c) {
        var ok = f === 'all' || c.getAttribute('data-area') === f;
        c.hidden = !ok;
        if (ok) {
          shown++;
          c.style.animation = 'none';
          void c.offsetWidth;
          c.style.animation = '';
        }
      });
      empty.hidden = shown > 0;
    });
  });

  /* Pop-up */
  var img = modal.querySelector('.grad-modal__media img');
  var badge = modal.querySelector('.grad-modal__badge');
  var title = modal.querySelector('.grad-modal__title');
  var text = modal.querySelector('.grad-modal__text');
  var count = modal.querySelector('.grad-modal__count');
  var closeBtn = modal.querySelector('.grad-modal__close');
  var list = [], index = 0, lastFocus = null;

  function visibleCards() { return cards.filter(function (c) { return !c.hidden; }); }

  function fill() {
    var card = list[index];
    var cimg = card.querySelector('img');
    var info = card.querySelector('.grad-card__info');
    var course = info.getAttribute('data-course');
    var name = (info.getAttribute('data-name') || '').trim();
    img.src = cimg.src;
    img.alt = cimg.alt;
    badge.textContent = course + ' kursu';
    title.textContent = name || course + ' məzunu';
    text.innerHTML = '';
    text.appendChild(document.importNode(info.content, true));
    count.textContent = (index + 1) + ' / ' + list.length;
    var single = list.length < 2;
    modal.querySelector('.grad-modal__prev').hidden = single;
    modal.querySelector('.grad-modal__next').hidden = single;
  }

  function open(card) {
    list = visibleCards();
    index = list.indexOf(card);
    lastFocus = document.activeElement;
    fill();
    modal.hidden = false;
    document.documentElement.classList.add('grad-noscroll');
    closeBtn.focus();
  }

  function close() {
    modal.hidden = true;
    document.documentElement.classList.remove('grad-noscroll');
    if (lastFocus) lastFocus.focus();
  }

  var switching = false;
  function go(d) {
    if (switching || list.length < 2) return;
    switching = true;
    modal.classList.add('is-switching');
    setTimeout(function () {
      index = (index + d + list.length) % list.length;
      fill();
      modal.classList.remove('is-switching');
      switching = false;
    }, 180);
  }

  cards.forEach(function (c) {
    c.querySelector('.grad-card__btn').addEventListener('click', function () { open(c); });
  });
  modal.querySelectorAll('[data-close]').forEach(function (el) { el.addEventListener('click', close); });
  modal.querySelector('.grad-modal__prev').addEventListener('click', function () { go(-1); });
  modal.querySelector('.grad-modal__next').addEventListener('click', function () { go(1); });

  document.addEventListener('keydown', function (e) {
    if (modal.hidden) return;
    if (e.key === 'Escape') { close(); return; }
    if (e.key === 'ArrowLeft') go(-1);
    if (e.key === 'ArrowRight') go(1);
    if (e.key === 'Tab') {
      var f = Array.prototype.filter.call(
        modal.querySelectorAll('button:not([hidden]), a[href]'),
        function (el) { return el.offsetParent !== null; }
      );
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  /* Mobil: aşağı sürüşdürərək bağla */
  var dialog = modal.querySelector('.grad-modal__dialog');
  var startY = null;
  dialog.addEventListener('touchstart', function (e) {
    startY = dialog.scrollTop <= 0 ? e.touches[0].clientY : null;
  }, { passive: true });
  dialog.addEventListener('touchend', function (e) {
    if (startY !== null && e.changedTouches[0].clientY - startY > 90) close();
    startY = null;
  });
})();
