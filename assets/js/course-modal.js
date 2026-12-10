/* ELLA — kurs / praktika kartına klikdə ətraflı məlumat pop-up-ı */
(function () {
  var modal = document.getElementById('crs-modal');
  if (!modal) return;
  var dialog = modal.querySelector('.crs-modal__dialog');
  var img = modal.querySelector('.crs-modal__media img');
  var badge = modal.querySelector('.crs-modal__badge');
  var title = modal.querySelector('.crs-modal__title');
  var text = modal.querySelector('.crs-modal__text');
  var who = modal.querySelector('.crs-modal__who');
  var count = modal.querySelector('.crs-modal__count');
  var arrows = modal.querySelectorAll('.crs-modal__arrow');
  var closeBtn = modal.querySelector('.crs-modal__close');
  var list = [], idx = 0, lastFocus = null;

  function visibleCards() {
    return Array.prototype.filter.call(document.querySelectorAll('li.grid__item[data-course]'), function (li) {
      return !li.hidden && li.offsetParent !== null && li.querySelector('template.crs-info');
    });
  }

  function fill(li) {
    var tpl = li.querySelector('template.crs-info');
    var pic = li.querySelector('.card__media img');
    img.src = pic ? pic.getAttribute('src') : '';
    img.alt = li.getAttribute('data-title') || '';
    badge.textContent = tpl.getAttribute('data-badge');
    title.textContent = li.getAttribute('data-title') || '';
    text.innerHTML = '';
    text.appendChild(document.importNode(tpl.content, true));
    who.textContent = tpl.getAttribute('data-who') || '';
    who.hidden = !who.textContent;
    count.textContent = (idx + 1) + ' / ' + list.length;
    for (var i = 0; i < arrows.length; i++) arrows[i].hidden = list.length < 2;
  }

  function open(li) {
    list = visibleCards();
    idx = Math.max(0, list.indexOf(li));
    lastFocus = document.activeElement;
    fill(li);
    modal.hidden = false;
    document.documentElement.classList.add('crs-noscroll');
    dialog.scrollTop = 0;
    modal.querySelector('.crs-modal__body').scrollTop = 0;
    closeBtn.focus();
  }

  function close() {
    if (modal.hidden) return;
    modal.hidden = true;
    document.documentElement.classList.remove('crs-noscroll');
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }

  function go(dir) {
    if (list.length < 2) return;
    idx = (idx + dir + list.length) % list.length;
    modal.classList.add('is-switching');
    setTimeout(function () {
      fill(list[idx]);
      modal.querySelector('.crs-modal__body').scrollTop = 0;
      dialog.scrollTop = 0;
      modal.classList.remove('is-switching');
    }, 180);
  }

  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('.js-crs-open');
    if (!a) return;
    var li = a.closest('li.grid__item');
    if (!li || !li.querySelector('template.crs-info')) return;
    e.preventDefault();
    open(li);
  });

  modal.addEventListener('click', function (e) {
    var c = e.target.closest('[data-close]');
    if (c) { close(); return; }
    var ar = e.target.closest('.crs-modal__arrow');
    if (ar) go(+ar.getAttribute('data-dir'));
  });

  document.addEventListener('keydown', function (e) {
    if (modal.hidden) return;
    if (e.key === 'Escape') { close(); }
    else if (e.key === 'ArrowRight') { go(1); }
    else if (e.key === 'ArrowLeft') { go(-1); }
    else if (e.key === 'Tab') {
      var f = Array.prototype.filter.call(dialog.querySelectorAll('a[href],button:not([hidden])'), function (el) { return el.offsetParent !== null; });
      if (!f.length) return;
      var first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  /* Mobildə aşağı sürüşdürəndə bağla */
  var startY = null;
  dialog.addEventListener('touchstart', function (e) { startY = dialog.scrollTop <= 0 ? e.touches[0].clientY : null; }, { passive: true });
  dialog.addEventListener('touchend', function (e) {
    if (startY !== null && e.changedTouches[0].clientY - startY > 90) close();
    startY = null;
  }, { passive: true });
})();
