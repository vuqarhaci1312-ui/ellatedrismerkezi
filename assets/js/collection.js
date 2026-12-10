/* Kolleksiya səhifələri (Kurs proqramları / Salonda praktika): filtr, sıralama, mobil panel */
(function () {
  'use strict';

  var grid = document.getElementById('product-grid');
  if (!grid) return;

  var items = Array.prototype.slice.call(grid.children);
  items.forEach(function (li, i) { li.dataset.order = i; });

  var allBoxes = Array.prototype.slice.call(document.querySelectorAll('.js-facet-input'));
  var sortSelects = Array.prototype.slice.call(document.querySelectorAll('.js-sort'));
  var countEls = Array.prototype.slice.call(document.querySelectorAll('.js-count'));
  var activeWrap = document.querySelector('.js-active-facets');
  var emptyMsg = document.querySelector('.js-empty');
  var unit = grid.dataset.unit || '';

  /* ---------- Filtr ---------- */
  function selected() {
    var map = {};
    allBoxes.forEach(function (b) {
      if (b.checked) {
        (map[b.name] = map[b.name] || {})[b.value] = b.dataset.label;
      }
    });
    return map;
  }

  function syncTwin(box) {
    allBoxes.forEach(function (b) {
      if (b !== box && b.name === box.name && b.value === box.value) b.checked = box.checked;
    });
  }

  function apply() {
    var sel = selected();
    var shown = 0;
    items.forEach(function (li) {
      var ok = Object.keys(sel).every(function (name) {
        return Object.prototype.hasOwnProperty.call(sel[name], li.dataset[name]);
      });
      li.hidden = !ok;
      if (ok) shown++;
    });

    countEls.forEach(function (el) { el.textContent = shown + ' ' + unit; });
    if (emptyMsg) emptyMsg.hidden = shown !== 0;

    document.querySelectorAll('.js-selected-count').forEach(function (el) {
      var n = sel[el.dataset.name] ? Object.keys(sel[el.dataset.name]).length : 0;
      el.textContent = n + ' seçilib';
    });
    document.querySelectorAll('.js-summary-count').forEach(function (el) {
      var n = sel[el.dataset.name] ? Object.keys(sel[el.dataset.name]).length : 0;
      el.textContent = n ? ' (' + n + ')' : '';
    });

    renderActive(sel);
  }

  function renderActive(sel) {
    if (!activeWrap) return;
    var html = '';
    Object.keys(sel).forEach(function (name) {
      Object.keys(sel[name]).forEach(function (value) {
        html += '<a href="#" class="active-facets__button active-facets__button--light" role="button" data-name="' + name + '" data-value="' + value + '">' +
          '<span class="active-facets__button-inner button button--tertiary">' + sel[name][value] +
          '<svg aria-hidden="true" focusable="false" class="icon icon-close-small" width="12" height="13" viewBox="0 0 12 13" fill="none"><path d="M8.48627 9.32917L2.82849 3.67098" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/><path d="M2.88539 9.38504L8.42932 3.61524" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg>' +
          '<span class="visually-hidden">Filtri sil</span></span></a>';
      });
    });
    activeWrap.querySelectorAll('.active-facets__button').forEach(function (a) { a.remove(); });
    activeWrap.insertAdjacentHTML('afterbegin', html);
  }

  function clearAll(name) {
    allBoxes.forEach(function (b) { if (!name || b.name === name) b.checked = false; });
    apply();
  }

  allBoxes.forEach(function (b) {
    b.addEventListener('change', function () { syncTwin(b); apply(); });
  });

  document.addEventListener('click', function (e) {
    var pill = e.target.closest('.active-facets__button');
    if (pill) {
      e.preventDefault();
      allBoxes.forEach(function (b) {
        if (b.name === pill.dataset.name && b.value === pill.dataset.value) b.checked = false;
      });
      apply();
      return;
    }
    var reset = e.target.closest('.js-reset');
    if (reset) {
      e.preventDefault();
      clearAll(reset.dataset.name || null);
    }
  });

  /* ---------- Sıralama ---------- */
  function sortBy(mode) {
    var list = items.slice();
    if (mode === 'title-asc' || mode === 'title-desc') {
      list.sort(function (a, b) { return a.dataset.title.localeCompare(b.dataset.title, 'az'); });
      if (mode === 'title-desc') list.reverse();
    } else {
      list.sort(function (a, b) { return a.dataset.order - b.dataset.order; });
    }
    list.forEach(function (li) { grid.appendChild(li); });
  }

  sortSelects.forEach(function (s) {
    s.addEventListener('change', function () {
      sortSelects.forEach(function (o) { o.value = s.value; });
      sortBy(s.value);
      syncSortUI();
    });
  });

  /* Brauzerin standart açılan siyahısı əvəzinə sayt stilində siyahı */
  var sortUIs = [];
  function syncSortUI() {
    sortUIs.forEach(function (u) {
      var opt = u.select.options[u.select.selectedIndex];
      u.label.textContent = opt ? opt.text : '';
      u.items.forEach(function (li) {
        var on = li.dataset.value === u.select.value;
        li.classList.toggle('is-active', on);
        li.setAttribute('aria-selected', on ? 'true' : 'false');
      });
    });
  }
  function closeSort(u) {
    u.box.classList.remove('is-open');
    u.btn.setAttribute('aria-expanded', 'false');
  }
  sortSelects.forEach(function (sel) {
    var box = sel.parentNode;
    box.classList.add('sort-dd');
    sel.setAttribute('tabindex', '-1');
    sel.setAttribute('aria-hidden', 'true');
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'sort-dd__btn';
    btn.setAttribute('aria-haspopup', 'listbox');
    btn.setAttribute('aria-expanded', 'false');
    btn.setAttribute('aria-label', 'Sırala');
    var label = document.createElement('span');
    btn.appendChild(label);
    var ul = document.createElement('ul');
    ul.className = 'sort-dd__list';
    ul.setAttribute('role', 'listbox');
    var u = { select: sel, box: box, btn: btn, label: label, items: [] };
    Array.prototype.forEach.call(sel.options, function (o) {
      var li = document.createElement('li');
      li.setAttribute('role', 'option');
      li.tabIndex = 0;
      li.dataset.value = o.value;
      li.textContent = o.text;
      var pick = function () {
        sel.value = o.value;
        sel.dispatchEvent(new Event('change'));
        closeSort(u);
        btn.focus();
      };
      li.addEventListener('click', pick);
      li.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); pick(); }
        if (e.key === 'ArrowDown' && li.nextSibling) { e.preventDefault(); li.nextSibling.focus(); }
        if (e.key === 'ArrowUp' && li.previousSibling) { e.preventDefault(); li.previousSibling.focus(); }
      });
      ul.appendChild(li);
      u.items.push(li);
    });
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = !box.classList.contains('is-open');
      sortUIs.forEach(closeSort);
      if (open) {
        box.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
    box.insertBefore(btn, sel);
    box.appendChild(ul);
    sortUIs.push(u);
  });
  document.addEventListener('click', function (e) {
    sortUIs.forEach(function (u) { if (!u.box.contains(e.target)) closeSort(u); });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') sortUIs.forEach(closeSort);
  });
  syncSortUI();

  /* ---------- Masaüstü açılan pəncərələr ---------- */
  var desktopDetails = Array.prototype.slice.call(document.querySelectorAll('.facets__disclosure'));
  desktopDetails.forEach(function (d) {
    d.addEventListener('toggle', function () {
      if (d.open) desktopDetails.forEach(function (o) { if (o !== d) o.open = false; });
    });
  });
  document.addEventListener('click', function (e) {
    desktopDetails.forEach(function (d) { if (d.open && !d.contains(e.target)) d.open = false; });
  });

  /* ---------- Mobil panel ---------- */
  function openDrawer(details) {
    details.open = true;
    requestAnimationFrame(function () {
      requestAnimationFrame(function () { details.classList.add('menu-opening'); });
    });
  }
  function closeDrawer(details) {
    details.classList.remove('menu-opening');
    setTimeout(function () { details.open = false; }, 400);
  }

  var drawer = document.querySelector('.mobile-facets__disclosure');
  if (drawer) {
    drawer.querySelector(':scope > summary').addEventListener('click', function (e) {
      e.preventDefault();
      if (drawer.classList.contains('menu-opening')) {
        closeDrawer(drawer);
        document.body.classList.remove('overflow-hidden-mobile');
        drawer.querySelectorAll('.mobile-facets__details[open]').forEach(closeDrawer);
      } else {
        openDrawer(drawer);
        document.body.classList.add('overflow-hidden-mobile');
      }
    });

    drawer.querySelectorAll('details.mobile-facets__details > summary').forEach(function (sum) {
      var sub = sum.parentElement;
      sum.addEventListener('click', function (e) {
        e.preventDefault();
        if (sub.classList.contains('menu-opening')) closeDrawer(sub); else openDrawer(sub);
      });
    });

    drawer.querySelectorAll('.mobile-facets__close-button').forEach(function (btn) {
      btn.addEventListener('click', function () { closeDrawer(btn.closest('details')); });
    });

    drawer.querySelectorAll('.js-apply').forEach(function (btn) {
      btn.addEventListener('click', function () {
        drawer.querySelectorAll('.mobile-facets__details[open]').forEach(closeDrawer);
        closeDrawer(drawer);
        document.body.classList.remove('overflow-hidden-mobile');
      });
    });

    /* Qaranlıq fona klikləyəndə panel bağlanır */
    drawer.querySelector('.mobile-facets').addEventListener('click', function (e) {
      if (e.target === e.currentTarget) {
        closeDrawer(drawer);
        document.body.classList.remove('overflow-hidden-mobile');
      }
    });
  }

  document.addEventListener('keyup', function (e) {
    if (e.key !== 'Escape') return;
    desktopDetails.forEach(function (d) { d.open = false; });
    if (drawer && drawer.open) {
      closeDrawer(drawer);
      document.body.classList.remove('overflow-hidden-mobile');
    }
  });

  apply();
})();
