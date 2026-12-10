/* Ella Tədris Mərkəzi — səhifə skriptləri (orijinal tema skriptlərinin davranışı ilə) */

/* ---------- Elan zolağı: hər 4 saniyədə sağdan sola sürüşən slaydlar ---------- */
(function () {
  var slides = document.querySelectorAll('#announcement-bar-with-slider .ab-slide');
  if (!slides.length) return;
  var i = 0;
  slides[0].classList.add('active');
  if (slides.length < 2) return;
  setInterval(function () {
    var cur = slides[i];
    i = (i + 1) % slides.length;
    var nxt = slides[i];
    slides.forEach(function (s) { s.classList.remove('animation-in', 'animation-out'); });
    cur.classList.remove('active');
    cur.classList.add('animation-out');
    nxt.classList.add('active', 'animation-in');
  }, 4000);
})();

/* ---------- Header (header.js) ---------- */
jQuery(function ($) {
  var header = document.querySelector('.header-wrapper');
  window.addEventListener('scroll', function () {
    window.scrollY >= 80 ? header.classList.add('active') : header.classList.remove('active');
  });
  $('.header li .mega-menu')
    .on('mouseenter', function () { $(this).find('.mega-menu__content').stop(true, true).fadeIn(200); })
    .on('mouseleave', function () { $(this).find('.mega-menu__content').stop(true, true).fadeOut(200); });

  /* mobil menyu düyməsi */
  $('.menu_drawer').click(function () { $('.SidebarMenu').addClass('show'); });
});

/* ---------- Yan menyu (sidebar-menu.js) ---------- */
jQuery(function ($) {
  $('.SidebarMenu__Nav>li[data-menu-key="skincare-collections"]').addClass('show');
  $('.SidebarMenu__Nav>li[data-menu-key="devices"]').addClass('show');
  $('.SidebarMenu__Nav > li[data-menu-key="skincare-collections"]').children('.dropdown-child_wrap').css('height', '335px');
  $('.SidebarMenu__Nav > li[data-menu-key="devices"]').children('.dropdown-child_wrap').css('height', '510px');
  $('.SidebarMenu__Nav > li').each(function () {
    if ($(this).children('.dropdown-child_wrap').length > 0) {
      $(this).children('a').attr('href', '#');
      $(this).addClass('has_dropdown');
    }
  });
  $('.SidebarMenu__Nav > li> a').click(function () {
    if ($(this).parent('li').find('.dropdown-child_wrap').length > 0) {
      if ($(this).parent('li').hasClass('show')) {
        $(this).parent('li').removeClass('show');
        $(this).parent('li').find('.dropdown-child_wrap').css('height', 0);
      } else {
        $('.dropdown-child_wrap').css('height', 0);
        $('.SidebarMenu__Nav > li').removeClass('show');
        $(this).parent('li').addClass('show');
        var h = $(this).parent('li').find('.dropdown-child').outerHeight();
        $(this).parent('li').find('.dropdown-child_wrap').css('height', h);
      }
    }
  });
  $('.m_menu_close').click(function () { $('.SidebarMenu').removeClass('show'); });
});

/* ---------- Hero slayder (slide-video.js) ---------- */
var video_slide = new Swiper('.main-video', {
  direction: 'horizontal',
  loop: false,
  pagination: { el: '.swiper-pagination' },
  navigation: { nextEl: '.main-next', prevEl: '.main-prev' },
  on: {
    slideChangeTransitionStart: function () {
      if (window.innerWidth <= 990) {
        document.querySelectorAll('.swiper-slide .txt-con').forEach(function (el) {
          el.style.opacity = '0';
          el.style.transform = 'translateX(40%)';
        });
      }
    },
    slideChangeTransitionEnd: function () {
      if (window.innerWidth <= 990) {
        var a = document.querySelector('.swiper-slide-active .txt-con');
        if (a) { a.style.opacity = '1'; a.style.transform = 'translateX(0)'; }
      }
    }
  }
});

/* ---------- İkon slayder (slide-icon2.js) ---------- */
var slideIcon = new Swiper('.slide-icon', {
  slidesPerView: 'auto',
  slidesPerGroup: 1,
  freeMode: false,
  slidesOffsetAfter: 50,
  navigation: { nextEl: '.icon-next', prevEl: '.icon-prev' }
});

/* ---------- Kurs / proqram kartları (slide-collection.js) ---------- */
var slideCollection = new Swiper('.slide-collection', {
  watchOverflow: true,
  slidesPerView: 1.2,
  spaceBetween: 16,
  navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
  breakpoints: { 769: { slidesPerView: 3.2 }, 1024: { slidesPerView: 3 } }
});

/* ---------- Rəylər slayderi (review_slide.js) ---------- */
var review_slide = new Swiper('.review_slide', {
  slidesPerView: 1.15,
  spaceBetween: 16,
  navigation: { nextEl: '.review-next', prevEl: '.review-prev' },
  observer: true,
  observeParents: true,
  breakpoints: { 768: { slidesPerView: 3.2 }, 1024: { slidesPerView: 4 } }
});

/* ---------- Video rəylər: önizləmə şəkli + kliklə YouTube ---------- */
(function () {
  document.querySelectorAll('.vplayer').forEach(function (box) {
    var id = box.dataset.v;
    var img = new Image();
    img.src = id ? 'https://img.youtube.com/vi/' + id + '/sddefault.jpg' : (box.dataset.thumb || '');
    img.alt = '';
    img.setAttribute('aria-hidden', 'true');
    box.appendChild(img);
    if (!id) return;
    box.addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.setAttribute('title', 'Ella Tədris Mərkəzi video rəy');
      f.setAttribute('allowfullscreen', '');
      f.setAttribute('frameborder', '0');
      f.setAttribute('allow', 'autoplay; encrypted-media');
      f.setAttribute('src', 'https://www.youtube.com/embed/' + id + '?autoplay=1&mute=1');
      box.innerHTML = '';
      box.appendChild(f);
    });
  });
})();

/* ---------- Scroll animasiyaları (animations.js) ---------- */
window.Shopify = window.Shopify || { designMode: false };
const SCROLL_ANIMATION_TRIGGER_CLASSNAME="scroll-trigger",SCROLL_ANIMATION_OFFSCREEN_CLASSNAME="scroll-trigger--offscreen",SCROLL_ZOOM_IN_TRIGGER_CLASSNAME="animate--zoom-in",SCROLL_ANIMATION_CANCEL_CLASSNAME="scroll-trigger--cancel";function onIntersection(elements,observer){elements.forEach((element,index)=>{if(element.isIntersecting){const elementTarget=element.target;elementTarget.classList.contains(SCROLL_ANIMATION_OFFSCREEN_CLASSNAME)&&(elementTarget.classList.remove(SCROLL_ANIMATION_OFFSCREEN_CLASSNAME),elementTarget.hasAttribute("data-cascade")&&elementTarget.setAttribute("style",`--animation-order: ${index};`)),observer.unobserve(elementTarget)}else element.target.classList.add(SCROLL_ANIMATION_OFFSCREEN_CLASSNAME),element.target.classList.remove(SCROLL_ANIMATION_CANCEL_CLASSNAME)})}function initializeScrollAnimationTrigger(rootEl=document,isDesignModeEvent=!1){const animationTriggerElements=Array.from(rootEl.getElementsByClassName(SCROLL_ANIMATION_TRIGGER_CLASSNAME));if(animationTriggerElements.length===0)return;if(isDesignModeEvent){animationTriggerElements.forEach(element=>{element.classList.add("scroll-trigger--design-mode")});return}const observer=new IntersectionObserver(onIntersection,{rootMargin:"0px 0px -50px 0px"});animationTriggerElements.forEach(element=>observer.observe(element))}function initializeScrollZoomAnimationTrigger(){if(window.matchMedia("(prefers-reduced-motion: reduce)").matches)return;const animationTriggerElements=Array.from(document.getElementsByClassName(SCROLL_ZOOM_IN_TRIGGER_CLASSNAME));if(animationTriggerElements.length===0)return;const scaleAmount=.2/100;animationTriggerElements.forEach(element=>{let elementIsVisible=!1;new IntersectionObserver(elements=>{elements.forEach(entry=>{elementIsVisible=entry.isIntersecting})}).observe(element),element.style.setProperty("--zoom-in-ratio",1+scaleAmount*percentageSeen(element)),window.addEventListener("scroll",throttle(()=>{elementIsVisible&&element.style.setProperty("--zoom-in-ratio",1+scaleAmount*percentageSeen(element))}),{passive:!0})})}function percentageSeen(element){const viewportHeight=window.innerHeight,scrollY=window.scrollY,elementPositionY=element.getBoundingClientRect().top+scrollY,elementHeight=element.offsetHeight;if(elementPositionY>scrollY+viewportHeight)return 0;if(elementPositionY+elementHeight<scrollY)return 100;let percentage=(scrollY+viewportHeight-elementPositionY)/((viewportHeight+elementHeight)/100);return Math.round(percentage)}window.addEventListener("DOMContentLoaded",()=>{initializeScrollAnimationTrigger(),initializeScrollZoomAnimationTrigger(),addBannerListItems(),updateProductImage()}),Shopify.designMode&&(document.addEventListener("shopify:section:load",event=>{initializeScrollAnimationTrigger(event.target,!0),addBannerListItems(event.target),updateProductImage(event.target)}),document.addEventListener("shopify:section:reorder",()=>{initializeScrollAnimationTrigger(document,!0),addBannerListItems(document),updateProductImage(document)}));function addBannerListItems(rootEl=document){const productList=rootEl.querySelectorAll("#product-grid .grid__item"),targetIndexes=[4],bannerDataElement=document.getElementById("banner-data");if(!bannerDataElement)return;const banners=JSON.parse(bannerDataElement.getAttribute("data-banners"));targetIndexes.forEach((index,bannerIndex)=>{if(productList[index-1]&&banners[bannerIndex]){const bannerLi=document.createElement("li");bannerLi.classList.add("collectionBnrImage");const banner=banners[bannerIndex],anchor=document.createElement("a");anchor.href=banner.link;const img=document.createElement("img");img.src=banner.img,anchor.appendChild(img),bannerLi.appendChild(anchor),productList[index-1].insertAdjacentElement("afterend",bannerLi)}})}function updateProductImage(rootEl=document){$("#product-grid > li").each(function(){$(this).find(".product-variant-select").on("change",function(){var selectedImage=$(this).find("option:selected").data("image");$(this).closest(".grid__item").find(".card__media .media img").attr("src",selectedImage)})})}

/* ---------- İcma video rəyləri ---------- */
(function () {
  if (!document.querySelector('.community-swiper')) return;
  new Swiper('.community-swiper', { slidesPerView: 'auto', spaceBetween: 16, watchOverflow: true });
  /* Videosu olan işlər: klikləyəndə yerində oynayır (mp4 və ya YouTube) */
  document.querySelectorAll('.community-swiper .swiper-slide[data-video], .community-swiper .swiper-slide[data-yt]').forEach(function (slide) {
    slide.style.cursor = 'pointer';
    slide.addEventListener('click', function () {
      if (slide.classList.contains('is-playing')) return;
      slide.classList.add('is-playing');
      var el;
      if (slide.dataset.yt) {
        el = document.createElement('iframe');
        el.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(slide.dataset.yt) + '?autoplay=1&playsinline=1&rel=0';
        el.setAttribute('allow', 'autoplay; encrypted-media; fullscreen');
        el.setAttribute('allowfullscreen', '');
        el.setAttribute('title', 'Tələbə işi videosu');
      } else {
        el = document.createElement('video');
        el.src = slide.dataset.video;
        el.controls = true; el.autoplay = true; el.playsInline = true;
      }
      el.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;border:0;object-fit:cover;background:#000;z-index:3';
      slide.style.position = 'relative';
      slide.appendChild(el);
      var b = slide.querySelector('.play-btn');
      if (b) b.style.display = 'none';
    });
  });
})();
