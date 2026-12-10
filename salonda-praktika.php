<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/catalog.php';
?>
<!doctype html>
<html class="js" lang="az">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="theme-color" content="">
  <title>Salonda praktika | ELLA Tədris Mərkəzi</title>
  <link rel="icon" type="image/png" href="assets/img/favicon.png">
  <link rel="apple-touch-icon" href="assets/img/favicon.png">
  <meta name="description" content="ELLA Tədris Mərkəzi — 2020-ci ildən qadın gözəllik xidmətləri sahəsində. Kosmetologiya, lazer, dırnaq, vizaj, saç, colorstika və qaş-permanent kursları. 1000-dən çox məzun.">

  <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">

  <link href="assets/css/swiper.css?v=4" rel="stylesheet">
  <link href="assets/css/theme.css?v=10" rel="stylesheet">
  <link href="assets/css/base.css?v=4" rel="stylesheet">
  <link href="assets/css/component-card.css?v=4" rel="stylesheet">
  <link href="assets/css/component-search.css?v=4" rel="stylesheet">
  <link href="assets/css/component-menu-drawer.css?v=4" rel="stylesheet">
  <link href="assets/css/component-header.css?v=4" rel="stylesheet">
  <link href="assets/css/component-mega-menu.css?v=4" rel="stylesheet">
  <link href="assets/css/sidebar-menu.css?v=4" rel="stylesheet">
  <link href="assets/css/slide-video.css?v=4" rel="stylesheet">
  <link href="assets/css/slide-icon.css?v=4" rel="stylesheet">
  <link href="assets/css/slide-collection.css?v=4" rel="stylesheet">
  <link href="assets/css/review_slide.css?v=4" rel="stylesheet">
  <link href="assets/css/categorize.css?v=4" rel="stylesheet">
  <link href="assets/css/section-footer.css?v=4" rel="stylesheet">
  <link href="assets/css/component-newsletter.css?v=4" rel="stylesheet">
  <link href="assets/css/component-list-menu.css?v=4" rel="stylesheet">
  <link href="assets/css/component-list-social.css?v=4" rel="stylesheet">
  <link href="assets/css/cert-check.css?v=5" rel="stylesheet">
  <link href="assets/css/site-ux.css?v=6" rel="stylesheet">
  <link href="assets/css/component-collection-hero.css?v=4" rel="stylesheet">
  <link href="assets/css/component-facets.css?v=4" rel="stylesheet">
  <link href="assets/css/component-price.css?v=4" rel="stylesheet">
  <link href="assets/css/component-rating.css?v=4" rel="stylesheet">
  <link href="assets/css/template-collection.css?v=4" rel="stylesheet">
  <link href="assets/css/collection.css?v=4" rel="stylesheet">
  <link href="assets/css/course-modal.css?v=4" rel="stylesheet">

  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/swiper.js"></script>
</head>

<body class="gradient">

<?php include __DIR__ . '/inc/announcement.php'; ?>

  <!-- ===================== HEADER ===================== -->
  <div id="shopify-section-header" class="shopify-section shopify-section-group-header-group section-header shopify-section-header-sticky">
    <sticky-header data-sticky-type="always" class="header-wrapper header-wrapper--border-bottom">
      <header class="Header header header--middle-left header--mobile-left grid_con header--has-menu header--has-social header--has-account header--has-localizations" role="navigation" aria-label="Əsas menyu">

        <div class="menu_drawer">
          <img src="assets/img/ui/hamburger.svg" alt="Mobil menyu düyməsi"/>
        </div>

        <button type="button" class="Header__CurrencySelector Header__CurrencySelector--mobile" aria-label="Dil">
          <span class="header_flag" aria-hidden="true"><img src="assets/img/ui/flag-az.svg" alt=""></span>
        </button>

        <h1 class="header__heading" role="heading" aria-level="2">
          <a href="index.php" class="header__heading-link link link--text focus-inset">
            <div class="header__heading-logo-wrapper">
              <img src="assets/img/ella-logo.png" alt="ELLA Tədris Mərkəzi" width="346" height="375" loading="eager" class="header__heading-logo motion-reduce">
            </div>
          </a>
        </h1>

        <div class="top_gnb_wrap">
          <nav class="header__inline-menu" aria-label="Əsas menyu">
            <ul class="list-menu list-menu--inline" role="list">

              <!-- 1. KURSLAR (mega menyu) -->
              <li><header-menu>
                <div id="Details-HeaderMenu-1" class="mega-menu">
                  <a id="HeaderMenu-kurslar" href="index.php#kurslar" class="header__menu-item list-menu__item link link--text focus-inset"><span>kurslar</span></a>
                  <div id="MegaMenu-Content-1" class="mega-menu__content color-background-1 gradient motion-reduce global-settings-popup" tabindex="-1">
                    <ul class="mega-menu__list page-width" role="list">
                      <li>
                        <a href="index.php#kurslar" class="mega-menu__link mega-menu__link--level-2 link mega-menu__link--active">təlimlər</a>
                        <ul class="list-unstyled" role="list">
                          <li><a href="index.php#kurslar" class="mega-menu__link link">Bütün kurslar</a></li>
                          <li><a href="kurs-proqramlari.php" class="mega-menu__link link">Kurs proqramları</a></li>
                          <li><a href="salonda-praktika.php" class="mega-menu__link link">Salonda praktika</a></li>
                          <li><a href="index.php#reyler" class="mega-menu__link link">Dərslərdən görüntülər</a></li>
                          <li><a href="qeydiyyat.php" class="mega-menu__link link">Qeydiyyat</a></li>
                          <ul class="device_list">
                            <li><a href="index.php#kurslar">necə öyrədirik</a></li>
                            <li><a href="index.php#proqramlar">Kursunu seç</a></li>
                            <li><a href="qeydiyyat.php">Qeydiyyat</a></li>
                          </ul>
                        </ul>
                      </li>
                      <li>
                        <a href="index.php#kurslar" class="mega-menu__link mega-menu__link--level-2 link mega-menu__link--active">estetika və dəri</a>
                        <ul class="list-unstyled" role="list">
                          <li><a href="index.php#kurslar" class="mega-menu__link link">Kosmetologiya kursu</a></li>
                          <li><a href="index.php#kurslar" class="mega-menu__link link">Lazer kursu</a></li>
                          <li><a href="index.php#kurslar" class="mega-menu__link link">Qaş-permanent kursu</a></li>
                          <ul class="device_list">
                            <li><a href="index.php#kurslar">necə öyrədirik</a></li>
                            <li><a href="index.php#proqramlar">Kursunu seç</a></li>
                            <li><a href="qeydiyyat.php">Qeydiyyat</a></li>
                          </ul>
                        </ul>
                      </li>
                      <li>
                        <a href="index.php#proqramlar" class="mega-menu__link mega-menu__link--level-2 link">makiyaj və saç</a>
                        <ul class="list-unstyled" role="list">
                          <li><a href="index.php#proqramlar" class="mega-menu__link link">Vizaj kursu</a></li>
                          <li><a href="index.php#proqramlar" class="mega-menu__link link">Saç kursu</a></li>
                          <li><a href="index.php#proqramlar" class="mega-menu__link link">Colorstika kursu</a></li>
                          <ul class="device_list">
                            <li><a href="index.php#kurslar">necə öyrədirik</a></li>
                            <li><a href="index.php#proqramlar">Kursunu seç</a></li>
                            <li><a href="qeydiyyat.php">Qeydiyyat</a></li>
                          </ul>
                        </ul>
                      </li>
                      <li>
                        <a href="index.php#proqramlar" class="mega-menu__link mega-menu__link--level-2 link">dırnaq</a>
                        <ul class="list-unstyled" role="list">
                          <li><a href="index.php#proqramlar" class="mega-menu__link link">Dırnaq kursu</a></li>
                          <ul class="device_list">
                            <li><a href="index.php#kurslar">necə öyrədirik</a></li>
                            <li><a href="index.php#proqramlar">Kursunu seç</a></li>
                            <li><a href="qeydiyyat.php">Qeydiyyat</a></li>
                          </ul>
                        </ul>
                      </li>
                      <li>
                        <a href="index.php#kurslar" class="mega-menu__link mega-menu__link--level-2 link mega-menu__link--active">önə çıxan kurslar</a>
                        <ul class="list-unstyled" role="list">
                          <li><a href="index.php#kurslar" class="mega-menu__link link"><img src="assets/img/menu-1.svg" alt=""><div class="cate_tit">Bütün kurslar <span> 7 peşəkar istiqamət</span></div></a></li>
                          <li><a href="index.php#kurslar" class="mega-menu__link link"><img src="assets/img/menu-2.svg" alt=""><div class="cate_tit">Kosmetologiya kursu<span>Dəri qulluğu və estetika</span></div></a></li>
                          <li><a href="index.php#kurslar" class="mega-menu__link link"><img src="assets/img/menu-3.svg" alt=""><div class="cate_tit">Lazer kursu<span> Müasir aparat texnologiyaları</span></div></a></li>
                          <li><a href="index.php#proqramlar" class="mega-menu__link link"><img src="assets/img/menu-4.svg" alt=""><div class="cate_tit">Vizaj kursu<span>Peşəkar makiyaj sənəti</span></div></a></li>
                          <ul class="device_list">
                            <li><a href="index.php#kurslar">necə öyrədirik</a></li>
                            <li><a href="index.php#proqramlar">Kursunu seç</a></li>
                            <li><a href="qeydiyyat.php">Qeydiyyat</a></li>
                          </ul>
                        </ul>
                      </li>
                    </ul>
                  </div>
                </div>
              </header-menu></li>

              <!-- 2 -->
              <li><a href="salon.php" class="header__menu-item list-menu__item link link--text focus-inset"><span>salon xidmətləri</span></a></li>

              <!-- 3. TƏDRİS (kiçik menyu) -->
              <li><header-menu>
                <div id="Details-HeaderMenu-3" class="mega-menu">
                  <a href="kurs-proqramlari.php" class="header__menu-item list-menu__item link link--text focus-inset"><span>TƏDRİS</span></a>
                  <div id="MegaMenu-Content-3" class="mega-menu__content color-background-1 gradient motion-reduce global-settings-popup" tabindex="-1">
                    <ul class="mega-menu__list page-width mega-menu__list--condensed" role="list">
                      <li><a href="kurs-proqramlari.php" class="mega-menu__link mega-menu__link--level-2 link">KURS PROQRAMLARI</a></li>
                      <li><a href="salonda-praktika.php" class="mega-menu__link mega-menu__link--level-2 link">SALONDA PRAKTİKA</a></li>
                    </ul>
                  </div>
                </div>
              </header-menu></li>

              <!-- 4 (qırmızı) -->
              <li><a href="qeydiyyat.php" class="header__menu-item list-menu__item link link--text focus-inset"><span>QEYDİYYAT</span></a></li>

              <!-- 5 -->
              <li><a href="qalereya.php" class="header__menu-item list-menu__item link link--text focus-inset"><span>Qalereya</span></a></li>

              <!-- 6. HAQQIMIZDA -->
              <li><header-menu>
                <div id="Details-HeaderMenu-6" class="mega-menu">
                  <a href="hekayemiz.php" class="header__menu-item list-menu__item link link--text focus-inset"><span>haqqımızda</span></a>
                  <div id="MegaMenu-Content-6" class="mega-menu__content color-background-1 gradient motion-reduce global-settings-popup" tabindex="-1">
                    <ul class="mega-menu__list page-width mega-menu__list--condensed" role="list">
                      <li><a href="hekayemiz.php" class="mega-menu__link mega-menu__link--level-2 link">bizim hekayəmiz</a></li>
                      <li><a href="mezunlarimiz.php" class="mega-menu__link mega-menu__link--level-2 link">məzunlarımız</a></li>
                    </ul>
                  </div>
                </div>
              </header-menu></li>

              <!-- 7 -->
              <li><a href="#elaqe" class="header__menu-item list-menu__item link link--text focus-inset"><span>əlaqə</span></a></li>
            </ul>
          </nav>

          <div class="Header__CurrencySelector Text--subdued Heading Link Link--primary u-h8 hidden-lap">
            <div class="Select Select--transparent">
              <span class="header_flag" aria-hidden="true"><img src="assets/img/ui/flag-az.svg" alt=""></span>
            </div>
          </div>
        </div>

        <div class="header__icons header__icons--localization header-localization">
          <details-modal class="header__search">
            <details>
              <summary class="header__icon header__icon--search header__icon--summary link focus-inset modal__toggle" aria-haspopup="dialog" aria-label="Axtarış" role="button" tabindex="0">
                <span>
                  <span class="modal__toggle-open icon icon-search" aria-hidden="true"><img src="assets/img/ui/search.svg" alt="axtarış ikonu"/></span>
                </span>
              </summary>
            </details>
          </details-modal>
          <button type="button" class="header__icon header__icon--cert link focus-inset js-cert-open" aria-label="Sertifikatı yoxla" title="Sertifikatı yoxla">
            <span class="icon icon-cert" aria-hidden="true"><img src="assets/img/ui/certificate.svg" alt=""></span>
            <span class="visually-hidden">Sertifikatı yoxla</span>
          </button>
        </div>
      </header>
    </sticky-header>
  </div>

  <!-- ===================== YAN MENYU (SIDEBAR) ===================== -->
  <div id="shopify-section-sidebar_menu" class="shopify-section shopify-section-group-header-group">
    <section class="SidebarMenu" aria-label="Mobil menyu">
      <header class="Drawer__Header" data-drawer-animated-left>
        <div class="m_menu_close"><img src="assets/img/ui/close.svg" alt="Menyunu bağla"/></div>
      </header>
      <div class="Drawer__Content">
        <div class="Drawer__Main">
          <div class="Drawer__Container">
            <nav class="SidebarMenu__Nav SidebarMenu__Nav--primary">
              <li class="menu-link" data-menu-key="shop-all"><a href="index.php#kurslar">Bütün kurslar</a></li>
              <li class="menu-link" data-menu-key="best-sellers"><a href="salon.php">Salon xidmətləri</a></li>
              <li class="menu-link" data-menu-key="subscribessave-40"><a href="qeydiyyat.php">Yeni qruplar<span class="save">Qeydiyyat açıqdır</span></a></li>
              <li class="menu-link" data-menu-key="trending-on-social"><a href="qalereya.php">Qalereya</a></li>
              <li class="menu-link" data-menu-key="ambassador"><a href="qeydiyyat.php">Qeydiyyat</a></li>
              <li class="menu-link" data-menu-key="skincare-collections">
                <a href="#">Kurslar</a>
                <div class="dropdown-child_wrap">
                  <ul class="menu dropdown-child">
                    <li class="menu-link"><a href="index.php#kurslar">Kosmetologiya kursu<span class="line_desc pdrn">Dəri qulluğu</span></a></li>
                    <li class="menu-link"><a href="index.php#kurslar">Lazer kursu<span class="line_desc pores">Aparat</span></a></li>
                    <li class="menu-link"><a href="index.php#proqramlar">Dırnaq kursu<span class="line_desc fine-lines">Manikür</span></a></li>
                    <li class="menu-link"><a href="index.php#proqramlar">Vizaj kursu<span class="line_desc dullness">Makiyaj</span></a></li>
                    <li class="menu-link"><a href="index.php#proqramlar">Saç kursu<span class="line_desc acne-prone">Kəsim</span></a></li>
                    <li class="menu-link"><a href="index.php#proqramlar">Colorstika kursu <span class="line_desc thinning">Boyama</span></a></li>
                    <li class="menu-link"><a href="index.php#kurslar">Qaş-permanent kursu<span class="line_desc kojic">Permanent</span></a></li>
                  </ul>
                </div>
              </li>
              <li class="menu-link" data-menu-key="devices">
                <a href="#">Önə çıxan kurslar</a>
                <div class="dropdown-child_wrap">
                  <ul class="menu dropdown-child">
                    <li class="menu-link"><a href="index.php#kurslar"><img src="assets/img/menu-1.svg" alt=""><div class="cate_tit">Bütün kurslar <span> 7 peşəkar istiqamət</span></div></a></li>
                    <li class="menu-link"><a href="index.php#kurslar"><img src="assets/img/menu-2.svg" alt=""><div class="cate_tit">Kosmetologiya kursu<span> Dəri qulluğu və estetika</span></div></a></li>
                    <li class="menu-link"><a href="index.php#kurslar"><img src="assets/img/menu-3.svg" alt=""><div class="cate_tit">Lazer kursu<span>Müasir aparat texnologiyaları</span></div></a></li>
                    <li class="menu-link"><a href="index.php#proqramlar"><img src="assets/img/menu-4.svg" alt=""><div class="cate_tit">Vizaj kursu<span>Peşəkar makiyaj sənəti</span></div></a></li>
                    <ul class="device_list">
                      <li><a href="index.php#kurslar">necə öyrədirik</a></li>
                      <li><a href="qeydiyyat.php">Qeydiyyat</a></li>
                    </ul>
                  </ul>
                </div>
              </li>
              <li class="menu-link" data-menu-key="by-product-type">
                <a href="#">Haqqımızda</a>
                <div class="dropdown-child_wrap">
                  <ul class="menu dropdown-child">
                    <li class="menu-link"><a href="hekayemiz.php">Bizim hekayəmiz</a></li>
                    <li class="menu-link"><a href="salon.php">Salon xidmətləri</a></li>
                    <li class="menu-link"><a href="mezunlarimiz.php">Məzunlarımız</a></li>
                    <li class="menu-link"><a href="qalereya.php">Qalereya</a></li>
                  </ul>
                </div>
              </li>
              <ul class="links_add">
                <li class="Linklist__Item"><a href="kurs-proqramlari.php" class="Text--subdued Link Link--primary">Kurs proqramları</a></li>
                <li class="Linklist__Item"><a href="salonda-praktika.php" class="Text--subdued Link Link--primary">Salonda praktika</a></li>
                <li class="Linklist__Item"><a href="qeydiyyat.php" class="Text--subdued Link Link--primary">Yeni qruplar</a></li>
                <li class="Linklist__Item"><a href="hekayemiz.php" class="Text--subdued Link Link--primary">Haqqımızda</a></li>
                <li class="Linklist__Item"><a href="mezunlarimiz.php" class="Text--subdued Link Link--primary">Məzunlarımız</a></li>
                <li class="Linklist__Item"><a href="#elaqe" class="Text--subdued Link Link--primary">Əlaqə</a></li>
              </ul>
            </nav>
            <div class="myAccount">
              <img src="assets/img/ui/smile.svg" alt="">
              <a href="#" class="Button js-cert-open">Sertifikatı yoxla</a>
              / <a href="qeydiyyat.php" class="Button">Qeydiyyat</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <main id="MainContent" class="content-for-layout focus-none" role="main" tabindex="-1">
<?php render_catalog('practices'); ?>
    <div class="crs-modal" id="crs-modal" hidden>
      <div class="crs-modal__overlay" data-close></div>
      <div class="crs-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="crs-modal-title">
        <button type="button" class="crs-modal__close" data-close aria-label="Bağla"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        <div class="crs-modal__media"><img src="" alt=""></div>
        <div class="crs-modal__body">
          <span class="crs-modal__badge"></span>
          <h2 class="crs-modal__title" id="crs-modal-title"></h2>
          <div class="crs-modal__text"></div>
          <p class="crs-modal__who"></p>
          <div class="crs-modal__actions">
            <a href="qeydiyyat.php" class="crs-btn crs-btn--red">Qeydiyyatdan keç</a>
            <a href="#elaqe" class="crs-btn crs-btn--line" data-close>Əlaqə</a>
          </div>
          <div class="crs-modal__nav">
            <button type="button" class="crs-modal__arrow" data-dir="-1" aria-label="Əvvəlki"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7"/></svg></button>
            <span class="crs-modal__count"></span>
            <button type="button" class="crs-modal__arrow" data-dir="1" aria-label="Növbəti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5l7 7-7 7"/></svg></button>
          </div>
        </div>
      </div>
    </div>
  </main>

<?php include __DIR__ . '/inc/footer.php'; ?>

  <script src="assets/js/main.js?v=5" defer></script>
  <script src="assets/js/cert-check.js?v=8" defer></script>
  <script src="assets/js/site-ux.js?v=4" defer></script>
  <script src="assets/js/collection.js?v=4" defer></script>
  <script src="assets/js/course-modal.js?v=4" defer></script>
</body>
</html>
