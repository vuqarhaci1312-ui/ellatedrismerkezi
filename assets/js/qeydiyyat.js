/* ELLA qeydiyyat sorğusu — addım-addım suallar, sonda nəticə və tövsiyələr */
(function () {
  'use strict';

  var root = document.getElementById('ella-quiz');
  if (!root) return;

  var D = window.ELLA_DATA || {};

  var COURSES = [
    { id: 'kosmetologiya', name: 'Kosmetologiya kursu', img: 'assets/img/kurs-1.jpg', area: 'estetika',
      desc: 'Dəri tipləri, üz təmizləmə, pilinq, maska və aparat prosedurları — nəzəriyyədən real salon praktikasına qədər.' },
    { id: 'lazer', name: 'Lazer kursu', img: 'assets/img/kurs-2.jpg', area: 'estetika',
      desc: 'Lazer epilyasiyanın iş prinsipi, dəri və tük tipləri, təhlükəsizlik qaydaları və aparatla praktiki iş.' },
    { id: 'dirnaq', name: 'Dırnaq kursu', img: 'assets/img/kurs-3.jpg', area: 'dirnaq',
      desc: 'Manikür və pedikür texnikaları, gel-lak örtük, dırnaq dizaynı və alətlərin sterilizasiyası.' },
    { id: 'vizaj', name: 'Vizaj kursu', img: 'assets/img/kurs-4.jpg', area: 'makiyaj',
      desc: 'Üz quruluşuna uyğun makiyaj, rəng seçimi, işıq-kölgə texnikaları, gündəlik və xüsusi gün obrazları.' },
    { id: 'sac', name: 'Saç kursu', img: 'assets/img/kurs-5.jpg', area: 'makiyaj',
      desc: 'Əsas kəsim formaları, fen ilə düzüm, saç qulluğu və müştəri ilə iş.' },
    { id: 'colorstika', name: 'Colorstika kursu', img: 'assets/img/kurs-6.jpg', area: 'makiyaj',
      desc: 'Rəng nəzəriyyəsi, boya seçimi və qarışdırılması, müasir saç boyama texnikaları.' },
    { id: 'qas-permanent', name: 'Qaş-permanent kursu', img: 'assets/img/kurs-7.jpg', area: 'estetika',
      desc: 'Qaş dizaynı, üzə uyğun forma seçimi və permanent texnikaları.' }
  ];

  if (D.courses && D.courses.length) {
    COURSES = D.courses.map(function (c) {
      return { id: c.id, name: c.name, img: c.img, area: c.area, desc: c.about || c.desc || '' };
    });
  }
  var PRESET = (/[?&]kurs=([^&#]+)/.exec(location.search) || [])[1];
  PRESET = PRESET ? decodeURIComponent(PRESET) : null;

  var QUESTIONS = [
    { id: 'yas', type: 'radio', title: 'Yaşınız neçədir?',
      options: ['16-17', '18-24', '25-34', '35-44', '45+'] },
    { id: 'kurs', type: 'picture', title: 'Hansı kursa yazılmaq istəyirsiniz?',
      options: COURSES.map(function (c) { return { value: c.id, label: c.name.replace(/ kursu$/, ''), img: c.img }; }) },
    { id: 'tecrube', type: 'radio', title: 'Bu sahədə təcrübəniz varmı?',
      options: ['Xeyr, sıfırdan başlayıram', 'Bir az təcrübəm var', 'Bəli, biliklərimi artırmaq istəyirəm'] },
    { id: 'vaxt', type: 'checkbox', title: 'Hansı dərs vaxtı sizə uyğundur?', hint: 'Uyğun olanların hamısını seçin',
      options: ['Səhər', 'Günorta', 'Axşam', 'Həftəsonu'] },
    { id: 'meqsed', type: 'checkbox', title: 'Kursdan sonra məqsədiniz nədir?', hint: 'Uyğun olanların hamısını seçin',
      options: ['Sertifikat almaq', 'Salonda işləmək', 'Öz salonumu açmaq', 'Özüm üçün öyrənmək', 'Əlavə gəlir əldə etmək'] },
    { id: 'elaqe', type: 'form', title: 'Sizinlə necə əlaqə saxlayaq?' }
  ];

  var LEVEL = {
    'Xeyr, sıfırdan başlayıram': 'Sıfırdan peşəkara',
    'Bir az təcrübəm var': 'Biliklərinizi möhkəmləndirin',
    'Bəli, biliklərimi artırmaq istəyirəm': 'Növbəti səviyyəyə keçin'
  };

  var answers = { yas: null, kurs: courseById(PRESET) ? PRESET : null, tecrube: null, vaxt: [], meqsed: [], ad: '', telefon: '' };
  var step = 0;
  var busy = false;
  var current = null;

  var ARROW_L = '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 320 512" height="14" width="14" aria-hidden="true"><path d="M34.52 239.03L228.87 44.69c9.37-9.37 24.57-9.37 33.94 0l22.67 22.67c9.36 9.36 9.37 24.52.04 33.9L131.49 256l154.02 154.75c9.34 9.38 9.32 24.54-.04 33.9l-22.67 22.67c-9.37 9.37-24.57 9.37-33.94 0L34.52 272.97c-9.37-9.37-9.37-24.57 0-33.94z"></path></svg>';
  var ARROW_R = '<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 320 512" height="14" width="14" aria-hidden="true"><path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"></path></svg>';

  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function courseById(id) {
    for (var i = 0; i < COURSES.length; i++) if (COURSES[i].id === id) return COURSES[i];
    return null;
  }

  /* ---------- Sualın HTML-i ---------- */
  function questionHTML(q, i) {
    var h = '<div class="qz-content"><div class="qz-inner">' +
      '<div class="qz-block"><div class="qz-count"><p>Sual ' + (i + 1) + ' / ' + QUESTIONS.length + '</p></div></div>' +
      '<div class="qz-block"><h2 class="qz-heading" tabindex="-1">' + esc(q.title) +
      (q.hint ? '<small>' + esc(q.hint) + '</small>' : '') + '</h2></div><div class="qz-block">';

    if (q.type === 'radio' || q.type === 'checkbox') {
      h += '<div class="qz-list" role="' + (q.type === 'radio' ? 'radiogroup' : 'group') + '" aria-label="' + esc(q.title) + '">';
      q.options.forEach(function (o, k) {
        var checked = q.type === 'radio' ? answers[q.id] === o : answers[q.id].indexOf(o) > -1;
        h += '<label class="qz-choice"><span class="qz-choice__content">' +
          '<input type="' + q.type + '" name="q-' + q.id + '" value="' + esc(o) + '"' + (checked ? ' checked' : '') + '>' +
          '<p>' + esc(o) + '</p></span></label>';
      });
      h += '</div>';
    } else if (q.type === 'picture') {
      h += '<div class="qz-pics" role="radiogroup" aria-label="' + esc(q.title) + '">';
      q.options.forEach(function (o) {
        var checked = answers[q.id] === o.value;
        h += '<label class="qz-pic' + (checked ? ' is-selected' : '') + '">' +
          '<p>' + esc(o.label) + '</p>' +
          '<input type="radio" name="q-' + q.id + '" value="' + esc(o.value) + '"' + (checked ? ' checked' : '') + '>' +
          '<img class="qz-pic__img" src="' + o.img + '" alt="" width="80" height="80"></label>';
      });
      h += '</div>';
    } else if (q.type === 'form') {
      h += '<div class="qz-fields">' +
        '<div class="qz-field"><label for="qz-ad">Ad və soyad</label>' +
        '<input id="qz-ad" name="ad" type="text" autocomplete="name" placeholder="Məs.: Aysel Məmmədova" value="' + esc(answers.ad) + '">' +
        '<span class="qz-error" id="qz-ad-err" aria-live="polite"></span></div>' +
        '<div class="qz-field"><label for="qz-tel">Telefon nömrəsi</label>' +
        '<input id="qz-tel" name="telefon" type="tel" inputmode="tel" autocomplete="tel" placeholder="+994 __ ___ __ __" value="' + esc(answers.telefon) + '">' +
        '<span class="qz-error" id="qz-tel-err" aria-live="polite"></span></div>' +
        '<p class="qz-note">Məlumatlarınız yalnız qeydiyyat üçün istifadə olunacaq.</p></div>';
    }
    if (q.type === 'checkbox' || q.type === 'form') {
      var ok = q.type === 'form' || isAnswered(i);
      h += '<div class="qz-continue-wrap"><button type="button" class="qz-continue"' + (ok ? '' : ' disabled') + '>' +
        (q.type === 'form' ? 'Göndər' : 'Növbəti') + '</button>' +
        (q.type === 'form' ? '<p class="qz-send-msg" role="alert" aria-live="assertive"></p>' : '') + '</div>';
    }
    return h + '</div></div></div>';
  }

  /* ---------- Cavab yoxlaması ---------- */
  function validName(v) { return v.trim().length >= 2; }
  function validPhone(v) { var d = v.replace(/\D/g, ''); return d.length >= 9 && d.length <= 12; }

  function isAnswered(i) {
    var q = QUESTIONS[i];
    if (q.type === 'checkbox') return answers[q.id].length > 0;
    if (q.type === 'form') return validName(answers.ad) && validPhone(answers.telefon);
    return !!answers[q.id];
  }

  /* ---------- Naviqasiya ---------- */
  var nav = document.createElement('div');
  nav.className = 'qz-nav';
  nav.innerHTML = '<div class="qz-nav__container">' +
    '<button type="button" class="qz-nav__button qz-prev" aria-label="Əvvəlki sual">' + ARROW_L + '</button>' +
    '<button type="button" class="qz-nav__button qz-next" aria-label="Növbəti sual">' + ARROW_R + '</button></div>';
  var prevBtn = nav.querySelector('.qz-prev');
  var nextBtn = nav.querySelector('.qz-next');

  function updateNav() {
    prevBtn.disabled = step === 0;
    var q = QUESTIONS[step];
    /* Formada düymə həmişə aktivdir ki, basanda səhvlər göstərilsin */
    nextBtn.disabled = q.type === 'form' ? false : !isAnswered(step);
    var cont = current && current.querySelector('.qz-continue');
    if (cont) cont.disabled = nextBtn.disabled;
  }

  function baseHeight() { return window.innerWidth <= 749 ? 800 : 814; }

  function fitHeight(item) {
    var inner = item.querySelector('.qz-inner');
    if (!inner) return;
    var need = inner.offsetHeight + 80 + 60;
    root.style.height = Math.max(baseHeight(), need) + 'px';
  }

  function show(i, dir) {
    var item = document.createElement('div');
    item.className = 'qz-item' + (dir < 0 ? ' back' : '') + (dir ? ' enter' : '');
    item.innerHTML = questionHTML(QUESTIONS[i], i);
    root.insertBefore(item, nav);
    bind(item, i);

    var old = current;
    current = item;
    step = i;
    updateNav();
    fitHeight(item);

    if (old) {
      busy = true;
      old.classList.remove('enter', 'back');
      if (dir < 0) old.classList.add('back');
      old.classList.add('exit');
      var done = false;
      var finish = function () {
        if (done) return;
        done = true;
        if (old.parentNode) old.parentNode.removeChild(old);
        item.classList.remove('enter', 'back');
        busy = false;
        pendingFinish = null;
        var hd = item.querySelector('.qz-heading');
        if (hd && root.contains(document.activeElement)) hd.focus({ preventScroll: true });
      };
      pendingFinish = finish;
      old.addEventListener('animationend', function (e) { if (e.target === old) finish(); });
      setTimeout(finish, 650);
    }
  }

  var pendingFinish = null;

  function go(dir) {
    /* Əvvəlki keçid hələ bitməyibsə, onu dərhal tamamla — klik itməsin */
    if (busy && pendingFinish) pendingFinish();
    var target = step + dir;
    if (dir > 0 && !isAnswered(step)) {
      if (QUESTIONS[step].type === 'form') showFormErrors();
      return;
    }
    if (target < 0) return;
    if (target >= QUESTIONS.length) { sendApplication(); return; }
    show(target, dir);
  }

  prevBtn.addEventListener('click', function () { go(-1); });
  nextBtn.addEventListener('click', function () { go(1); });

  /* ---------- Hadisələr ---------- */
  function bind(item, i) {
    var q = QUESTIONS[i];
    var cont = item.querySelector('.qz-continue');
    if (cont) cont.addEventListener('click', function () { go(1); });
    if (q.type === 'radio' || q.type === 'picture') {
      item.querySelectorAll('input').forEach(function (inp) {
        inp.addEventListener('change', function () {
          answers[q.id] = inp.value;
          item.querySelectorAll('.qz-pic').forEach(function (l) {
            l.classList.toggle('is-selected', l.querySelector('input').checked);
          });
          updateNav();
          /* Tək seçimli suallarda avtomatik növbəti suala keçid */
          setTimeout(function () { if (current === item) go(1); }, 250);
        });
      });
    } else if (q.type === 'checkbox') {
      item.querySelectorAll('input').forEach(function (inp) {
        inp.addEventListener('change', function () {
          answers[q.id] = Array.prototype.slice.call(item.querySelectorAll('input:checked')).map(function (x) { return x.value; });
          updateNav();
        });
      });
    } else if (q.type === 'form') {
      var ad = item.querySelector('#qz-ad');
      var tel = item.querySelector('#qz-tel');
      ad.addEventListener('input', function () { answers.ad = ad.value; clearErr(ad); });
      tel.addEventListener('input', function () { answers.telefon = tel.value; clearErr(tel); });
      [ad, tel].forEach(function (el) {
        el.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); go(1); } });
      });
    }
  }

  function clearErr(el) {
    el.removeAttribute('aria-invalid');
    var e = document.getElementById(el.id + '-err');
    if (e) e.textContent = '';
  }
  function showFormErrors() {
    var ad = current.querySelector('#qz-ad');
    var tel = current.querySelector('#qz-tel');
    if (!validName(answers.ad)) {
      ad.setAttribute('aria-invalid', 'true');
      document.getElementById('qz-ad-err').textContent = 'Zəhmət olmasa adınızı yazın.';
    }
    if (!validPhone(answers.telefon)) {
      tel.setAttribute('aria-invalid', 'true');
      document.getElementById('qz-tel-err').textContent = 'Zəhmət olmasa düzgün telefon nömrəsi yazın.';
    }
    (validName(answers.ad) ? tel : ad).focus();
  }

  /* ---------- Nəticə ---------- */
  /* Son addımda "Göndər": müraciət serverə (admin panelə) gedir, qəbul olunanda nəticə açılır */
  var sending = false;
  /* Statik versiyada (PHP yoxdur) müraciət WhatsApp mesajı kimi göndərilir */
  function waMessage() {
    var c = courseById(answers.kurs);
    return 'Salam! ELLA Tədris Mərkəzində kursa yazılmaq istəyirəm.\n' +
      'Kurs: ' + (c ? c.name : '-') + '\n' +
      'Ad: ' + answers.ad.trim() + '\n' +
      'Telefon: ' + answers.telefon.trim() + '\n' +
      'Yaş: ' + (answers.yas || '-') + '\n' +
      'Təcrübə: ' + (answers.tecrube || '-') + '\n' +
      'Dərs vaxtı: ' + (answers.vaxt.join(', ') || '-') + '\n' +
      'Məqsəd: ' + (answers.meqsed.join(', ') || '-');
  }
  function waNumber() {
    var d = String(D.whatsapp || D.phone || '').replace(/\D/g, '');
    if (d.charAt(0) === '0') d = '994' + d.slice(1);
    else if (d.length === 9) d = '994' + d;
    return d;
  }

  function sendApplication() {
    if (sending || !current) return;
    if (window.ELLA_STATIC) {
      var num = waNumber();
      var url = num ? 'https://wa.me/' + num + '?text=' + encodeURIComponent(waMessage()) : '';
      if (url) window.open(url, '_blank', 'noopener');
      showResult(url
        ? '<span class="qz-status qz-status--ok">WhatsApp-da açılan mesajı göndərin — müraciətiniz bizə çatacaq.</span> <a class="qz-resend" href="' + url + '" target="_blank" rel="noopener">WhatsApp-ı yenidən aç</a>'
        : '<span class="qz-status">Qeydiyyat üçün bizimlə telefonla əlaqə saxlayın.</span>');
      return;
    }
    var btn = current.querySelector('.qz-continue');
    var msg = current.querySelector('.qz-send-msg');
    var c = courseById(answers.kurs);
    sending = true;
    nextBtn.disabled = prevBtn.disabled = true;
    if (btn) { btn.disabled = true; btn.textContent = 'Göndərilir…'; }
    if (msg) msg.textContent = '';

    function fail(text) {
      sending = false;
      if (btn) { btn.disabled = false; btn.textContent = 'Göndər'; }
      updateNav();
      if (msg) msg.textContent = text || 'Müraciəti göndərmək alınmadı. İnternet bağlantınızı yoxlayıb yenidən "Göndər" düyməsinə basın.';
    }

    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'api/apply.php');
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.timeout = 20000;
    xhr.onload = function () {
      var r = null;
      try { r = JSON.parse(xhr.responseText); } catch (e) {}
      if (xhr.status === 200 && r && r.ok) { sending = false; showResult(); }
      else fail(r && r.error ? r.error : null);
    };
    xhr.onerror = xhr.ontimeout = function () { fail(); };
    xhr.send(JSON.stringify({
      ad: answers.ad.trim(), telefon: answers.telefon.trim(), kurs: c ? c.id : '', kurs_adi: c ? c.name : '',
      yas: answers.yas || '', tecrube: answers.tecrube || '', vaxt: answers.vaxt, meqsed: answers.meqsed
    }));
  }

  function showResult(statusHtml) {
    var c = courseById(answers.kurs) || COURSES[0];
    var others = COURSES.filter(function (x) { return x.id !== c.id && x.area === c.area; })
      .concat(COURSES.filter(function (x) { return x.area !== c.area; }));
    var rec = [c].concat(others).slice(0, 4);

    var send = '<a class="qz-send" href="kurs-proqramlari.php">Bütün kurslara bax</a>';

    var slots = rec.map(function (x, k) {
      return '<div class="qz-slot">' +
        '<a href="kurs-proqramlari.php"><img class="qz-slot__img" src="' + x.img + '" alt="' + esc(x.name) + '" width="214" height="214"></a>' +
        '<h3 class="qz-slot__title"><a href="kurs-proqramlari.php">' + esc(x.name) + '</a></h3>' +
        '<p class="qz-slot__price">' + (k === 0 ? 'Sizin seçiminiz' : 'Nəzəriyyə + praktika') + '</p>' +
        '<a class="qz-slot__button" href="kurs-proqramlari.php">ƏTRAFLI</a></div>';
    }).join('');

    root.innerHTML =
      '<div class="qz-result" role="region" aria-label="Sorğunun nəticəsi">' +
      '<h2 class="qz-result__label" tabindex="-1">💖Nəticəniz hazırdır!💖</h2>' +
      '<p class="qz-submit-status" aria-live="polite">' + (statusHtml || '<span class="qz-status qz-status--ok">✓ Müraciətiniz göndərildi. Tezliklə sizinlə əlaqə saxlayacağıq.</span>') + '</p>' +
      '<p class="qz-result__title"><strong>🌸</strong>' + esc(c.name) + ' - ' + esc(LEVEL[answers.tecrube] || '') + '<strong>🌸</strong></p>' +
      '<div class="qz-result__row">' +
      '<img class="qz-result__img" src="' + c.img + '" alt="' + esc(c.name) + '">' +
      '<div class="qz-result__textwrap"><div class="qz-result__text">' +
      '<h3>Kurs haqqında</h3><p>' + esc(c.desc) + '</p>' +
      '<h3>Sizin seçimləriniz</h3>' +
      '<p>1) Ad: ' + esc(answers.ad.trim()) + ', ' + esc(answers.telefon.trim()) + '</p>' +
      '<p>2) Yaş: ' + esc(answers.yas) + ', təcrübə: ' + esc(answers.tecrube.toLowerCase()) + '</p>' +
      '<p>3) Dərs vaxtı: ' + esc(answers.vaxt.join(', ').toLowerCase()) + '</p>' +
      '<p>4) Məqsəd: ' + esc(answers.meqsed.join(', ').toLowerCase()) + '</p>' +
      '</div></div></div>' +
      '<div class="qz-rec__heading"><h2>Sizə uyğun kurslar</h2></div>' +
      '<div class="qz-rec__list">' + slots + '</div>' +
      '<div class="qz-bottom">' +
      '<button type="button" class="qz-retake">↻ Yenidən başla</button>' + send + '</div>' +
      '</div>';

    root.classList.add('is-result');
    root.style.height = '';
    current = null;
    var top = root.getBoundingClientRect().top + window.pageYOffset - 120;
    window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
    root.querySelector('.qz-result__label').focus({ preventScroll: true });
    root.querySelector('.qz-retake').addEventListener('click', restart);
  }

  function restart() {
    answers = { yas: null, kurs: null, tecrube: null, vaxt: [], meqsed: [], ad: '', telefon: '' };
    root.classList.remove('is-result');
    root.innerHTML = '';
    root.appendChild(nav);
    current = null;
    show(0, 0);
    var top = root.getBoundingClientRect().top + window.pageYOffset - 120;
    window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
  }

  window.addEventListener('resize', function () { if (current) fitHeight(current); });

  root.innerHTML = '';
  root.appendChild(nav);
  show(0, 0);
})();
