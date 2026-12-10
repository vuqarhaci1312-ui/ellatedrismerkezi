/* ELLA — "Bizim hekayəmiz" səhifəsinin scroll animasiyaları (GSAP + ScrollTrigger) */
(function () {
  'use strict';

  var wrap = document.querySelector('.brandstory_wrap');
  if (!wrap) return;

  /* ---------- 2-ci bölmə: sürüşən yarım ekranlar ---------- */
  var section02 = wrap.querySelector('.section02');
  var section03 = wrap.querySelector('.section03');
  var slideWrap = wrap.querySelector('.slide_wrap');
  var leftItems = wrap.querySelectorAll('.slide-left li');
  var rightItems = wrap.querySelectorAll('.slide-right li');
  var ticking = false;

  function pageTop(el) { return el.getBoundingClientRect().top + window.pageYOffset; }

  function handleSlides() {
    var start = pageTop(section02);
    var end = pageTop(section03);
    var y = window.pageYOffset;
    slideWrap.classList.toggle('fixed', y >= start && y < end);
    var p = (y - start) / ((end - start) * 0.3);
    p = Math.max(0, Math.min(p, 1));
    if (p < 0.01) p = 0;
    if (p > 0.99) p = 1;
    [leftItems, rightItems].forEach(function (items) {
      if (items[0]) items[0].style.transform = 'translateX(' + (-100 * p) + '%)';
      if (items[1]) items[1].style.transform = 'translateX(' + Math.max(100 - 100 * p, 0) + '%)';
    });
  }
  window.addEventListener('scroll', function () {
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(function () { handleSlides(); ticking = false; });
  }, { passive: true });
  window.addEventListener('resize', handleSlides);
  handleSlides();

  /* ---------- 5-ci bölmə: sahələr ---------- */
  var section05 = wrap.querySelector('.section05');
  var prdBg = wrap.querySelector('.section05 .prd_bg');
  var prdItems = Array.prototype.slice.call(wrap.querySelectorAll('.prd_item'));
  var prdImgs = Array.prototype.slice.call(wrap.querySelectorAll('.prd_visual img'));
  var bgs = prdItems.map(function (it) { return it.getAttribute('data-bg'); });

  function setActive(i) {
    prdBg.style.backgroundImage = 'url(' + bgs[i] + ')';
    prdItems.forEach(function (it, k) {
      it.classList.toggle('active', k === i);
      it.setAttribute('aria-pressed', k === i ? 'true' : 'false');
    });
    prdImgs.forEach(function (im, k) { im.classList.toggle('active', k === i); });
  }
  prdItems.forEach(function (it, i) {
    it.addEventListener('mouseenter', function () { if (window.innerWidth > 768) setActive(i); });
    it.addEventListener('click', function () { setActive(i); });
    it.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); setActive(i); }
    });
  });
  setActive(0);

  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined' || reduce) {
    /* Animasiya olmadan: hər şey görünsün */
    wrap.querySelectorAll('.txt_show,.txt_none,.delay_txt').forEach(function (el) { el.classList.add('show'); });
    wrap.querySelectorAll('.left_txt,.right_txt,.prd_wrap,.video_txt').forEach(function (el) { el.style.opacity = 1; el.style.transform = 'none'; });
    section05.classList.add('dimmed');
    var v = wrap.querySelector('.full_video');
    if (v) { v.style.width = '100%'; v.classList.add('active'); }
    var dim = wrap.querySelector('.dim_overlay');
    if (dim) dim.style.opacity = 1;
    initMarquee();
    return;
  }

  gsap.registerPlugin(ScrollTrigger);
  var mm = gsap.matchMedia();

  function showOn(trigger, start, targets) {
    ScrollTrigger.create({
      trigger: trigger, start: start, once: true,
      onEnter: function () { wrap.querySelectorAll(targets).forEach(function (el) { el.classList.add('show'); }); }
    });
  }

  function desktop() {
    gsap.to('.section04 .bg_box', { scrollTrigger: { trigger: '.section04', pin: '.section04 .bg_box', start: 'top 0%', end: 'bottom 40%', scrub: 1 } });
    showOn('.section04', 'top 40%', '.section04 .txt_show');

    gsap.set('.section05 .left_txt', { opacity: 0, x: -250 });
    gsap.set('.prd_wrap, .prd_visual', { opacity: 0, x: 250 });
    gsap.to('.section05 .left_txt', { scrollTrigger: { trigger: '.section05', start: 'top 20%', end: 'top 0', scrub: true, invalidateOnRefresh: true }, opacity: 1, x: 0, duration: 1 });
    gsap.to('.prd_wrap, .prd_visual', { scrollTrigger: { trigger: '.section05', start: 'top 20%', end: 'top 0', scrub: true, invalidateOnRefresh: true }, opacity: 1, x: 0, duration: 1 });
    ScrollTrigger.create({ trigger: '.section05', start: 'top 65%', once: true, onEnter: function () { section05.classList.add('dimmed'); } });

    gsap.timeline({ scrollTrigger: { trigger: '.section06 .move_wrap', start: 'top 100%', end: 'bottom 120%', scrub: true } })
      .fromTo('.section06 .left_txt', { x: '-100vw', opacity: 0 }, { x: 0, opacity: 1, duration: 1 })
      .fromTo('.section06 .right_txt.desktop_device2', { x: '100vw', opacity: 0 }, { x: 0, opacity: 1, duration: 1 }, '<');

    gsap.set('.full_video', { width: '60%', transformOrigin: 'center center' });
    gsap.to('.full_video', {
      scrollTrigger: {
        trigger: '.full_video_wrap', start: 'top top', end: '+=300', scrub: true,
        onUpdate: function (self) { document.querySelector('.full_video').classList.toggle('active', self.progress === 1); }
      },
      width: '100%', ease: 'none'
    });
    ScrollTrigger.create({ trigger: '.full_video_wrap', start: 'top top', end: '+=900', pin: true, pinSpacing: true });
    gsap.to('.dim_overlay', { scrollTrigger: { trigger: '.full_video_wrap', start: 'top top', end: 'top+=300 top', scrub: true }, opacity: 1, ease: 'none' });
    gsap.fromTo('.video_txt', { opacity: 0, y: 50 }, { scrollTrigger: { trigger: '.full_video_wrap', start: 'top top', end: 'top+=300 top', scrub: true }, opacity: 1, y: 0, ease: 'power2.out' });

    ScrollTrigger.create({ trigger: '.section07', start: 'top top', endTrigger: '.tech_line', end: 'bottom 40%', pin: '.fixed_txt', pinSpacing: true });
    gsap.to('.tech_gif .tech_bg1', { scrollTrigger: { trigger: '.section07', start: 'top-=120 top', end: 'bottom 5%', scrub: true }, scale: 0.7, opacity: 0, ease: 'none' });
    gsap.to('.tech_gif .tech_bg2', { scrollTrigger: { trigger: '.tech_gif .tech_bg2', start: 'top-=120 top', end: 'bottom 5%', scrub: true }, scale: 0.7, opacity: 0, ease: 'none' });

    showOn('.section08', 'bottom 130%', '.section08 .delay_txt');
  }

  function mobile() {
    gsap.to('.section04 .bg_box', { scrollTrigger: { trigger: '.section04', pin: '.section04 .bg_box', pinSpacing: true, pinType: 'fixed', anticipatePin: 1, start: 'top 0%', end: 'bottom 30%', scrub: 1 } });
    showOn('.section04', 'top 40%', '.section04 .txt_show');
    ScrollTrigger.create({ trigger: '.section05', start: 'top 65%', once: true, onEnter: function () { section05.classList.add('dimmed'); } });
    showOn('.section05', 'top top+=60', '.section05 .txt_none');
    gsap.to('.section06 .bg_pin_wrap', { scrollTrigger: { trigger: '.section06', pin: '.section06 .bg_pin_wrap', pinSpacing: true, pinType: 'fixed', anticipatePin: 1, start: 'top 0%', end: 'bottom 30%', scrub: 1 } });
    showOn('.section06', 'top 50%', '.section06 .txt_none');
    gsap.to('.tech_gif .tech_bg1', { scrollTrigger: { trigger: '.tech_gif', start: 'top 20%', end: 'bottom 5%', scrub: true }, scale: 0.7, opacity: 0, ease: 'none' });
    gsap.to('.tech_gif .tech_bg2', { scrollTrigger: { trigger: '.tech_gif .tech_bg2', start: 'top 20%', end: 'bottom 5%', scrub: true }, scale: 0.7, opacity: 0, ease: 'none' });
  }

  var marquee = null;
  function initMarquee() {
    if (marquee || typeof Swiper === 'undefined' || !wrap.querySelector('.marquee-slide')) return;
    marquee = new Swiper('.marquee-slide', {
      slidesPerView: 1, loop: true, speed: 5000, allowTouchMove: false,
      autoplay: { delay: 0, disableOnInteraction: false },
      breakpoints: { 769: { slidesPerView: 3.5 }, 1024: { slidesPerView: 4.5 }, 1400: { slidesPerView: 5.8 } }
    });
  }

  mm.add('(min-width: 1025px)', desktop);
  mm.add('(max-width: 1024px)', function () { mobile(); initMarquee(); });

  window.addEventListener('load', function () { ScrollTrigger.refresh(); });
})();
