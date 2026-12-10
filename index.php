<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/sections.php';
?>
<!doctype html>
<html class="js" lang="az">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="theme-color" content="">
  <title>ELLA Tədris Mərkəzi | Gözəllik kursları və salon xidmətləri</title>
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
                  <a id="HeaderMenu-kurslar" href="#kurslar" class="header__menu-item list-menu__item link link--text focus-inset"><span>kurslar</span></a>
                  <div id="MegaMenu-Content-1" class="mega-menu__content color-background-1 gradient motion-reduce global-settings-popup" tabindex="-1">
                    <ul class="mega-menu__list page-width" role="list">
                      <li>
                        <a href="#kurslar" class="mega-menu__link mega-menu__link--level-2 link mega-menu__link--active">təlimlər</a>
                        <ul class="list-unstyled" role="list">
                          <li><a href="#kurslar" class="mega-menu__link link">Bütün kurslar</a></li>
                          <li><a href="kurs-proqramlari.php" class="mega-menu__link link">Kurs proqramları</a></li>
                          <li><a href="salonda-praktika.php" class="mega-menu__link link">Salonda praktika</a></li>
                          <li><a href="#reyler" class="mega-menu__link link">Dərslərdən görüntülər</a></li>
                          <li><a href="qeydiyyat.php" class="mega-menu__link link">Qeydiyyat</a></li>
                          <ul class="device_list">
                            <li><a href="#kurslar">necə öyrədirik</a></li>
                            <li><a href="#proqramlar">Kursunu seç</a></li>
                            <li><a href="qeydiyyat.php">Qeydiyyat</a></li>
                          </ul>
                        </ul>
                      </li>
                      <li>
                        <a href="#kurslar" class="mega-menu__link mega-menu__link--level-2 link mega-menu__link--active">estetika və dəri</a>
                        <ul class="list-unstyled" role="list">
                          <li><a href="#kurslar" class="mega-menu__link link">Kosmetologiya kursu</a></li>
                          <li><a href="#kurslar" class="mega-menu__link link">Lazer kursu</a></li>
                          <li><a href="#kurslar" class="mega-menu__link link">Qaş-permanent kursu</a></li>
                          <ul class="device_list">
                            <li><a href="#kurslar">necə öyrədirik</a></li>
                            <li><a href="#proqramlar">Kursunu seç</a></li>
                            <li><a href="qeydiyyat.php">Qeydiyyat</a></li>
                          </ul>
                        </ul>
                      </li>
                      <li>
                        <a href="#proqramlar" class="mega-menu__link mega-menu__link--level-2 link">makiyaj və saç</a>
                        <ul class="list-unstyled" role="list">
                          <li><a href="#proqramlar" class="mega-menu__link link">Vizaj kursu</a></li>
                          <li><a href="#proqramlar" class="mega-menu__link link">Saç kursu</a></li>
                          <li><a href="#proqramlar" class="mega-menu__link link">Colorstika kursu</a></li>
                          <ul class="device_list">
                            <li><a href="#kurslar">necə öyrədirik</a></li>
                            <li><a href="#proqramlar">Kursunu seç</a></li>
                            <li><a href="qeydiyyat.php">Qeydiyyat</a></li>
                          </ul>
                        </ul>
                      </li>
                      <li>
                        <a href="#proqramlar" class="mega-menu__link mega-menu__link--level-2 link">dırnaq</a>
                        <ul class="list-unstyled" role="list">
                          <li><a href="#proqramlar" class="mega-menu__link link">Dırnaq kursu</a></li>
                          <ul class="device_list">
                            <li><a href="#kurslar">necə öyrədirik</a></li>
                            <li><a href="#proqramlar">Kursunu seç</a></li>
                            <li><a href="qeydiyyat.php">Qeydiyyat</a></li>
                          </ul>
                        </ul>
                      </li>
                      <li>
                        <a href="#kurslar" class="mega-menu__link mega-menu__link--level-2 link mega-menu__link--active">önə çıxan kurslar</a>
                        <ul class="list-unstyled" role="list">
                          <li><a href="#kurslar" class="mega-menu__link link"><img src="assets/img/menu-1.svg" alt=""><div class="cate_tit">Bütün kurslar <span> 7 peşəkar istiqamət</span></div></a></li>
                          <li><a href="#kurslar" class="mega-menu__link link"><img src="assets/img/menu-2.svg" alt=""><div class="cate_tit">Kosmetologiya kursu<span>Dəri qulluğu və estetika</span></div></a></li>
                          <li><a href="#kurslar" class="mega-menu__link link"><img src="assets/img/menu-3.svg" alt=""><div class="cate_tit">Lazer kursu<span> Müasir aparat texnologiyaları</span></div></a></li>
                          <li><a href="#proqramlar" class="mega-menu__link link"><img src="assets/img/menu-4.svg" alt=""><div class="cate_tit">Vizaj kursu<span>Peşəkar makiyaj sənəti</span></div></a></li>
                          <ul class="device_list">
                            <li><a href="#kurslar">necə öyrədirik</a></li>
                            <li><a href="#proqramlar">Kursunu seç</a></li>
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
              <li class="menu-link" data-menu-key="shop-all"><a href="#kurslar">Bütün kurslar</a></li>
              <li class="menu-link" data-menu-key="best-sellers"><a href="salon.php">Salon xidmətləri</a></li>
              <li class="menu-link" data-menu-key="subscribessave-40"><a href="qeydiyyat.php">Yeni qruplar<span class="save">Qeydiyyat açıqdır</span></a></li>
              <li class="menu-link" data-menu-key="trending-on-social"><a href="qalereya.php">Qalereya</a></li>
              <li class="menu-link" data-menu-key="ambassador"><a href="qeydiyyat.php">Qeydiyyat</a></li>
              <li class="menu-link" data-menu-key="skincare-collections">
                <a href="#">Kurslar</a>
                <div class="dropdown-child_wrap">
                  <ul class="menu dropdown-child">
                    <li class="menu-link"><a href="#kurslar">Kosmetologiya kursu<span class="line_desc pdrn">Dəri qulluğu</span></a></li>
                    <li class="menu-link"><a href="#kurslar">Lazer kursu<span class="line_desc pores">Aparat</span></a></li>
                    <li class="menu-link"><a href="#proqramlar">Dırnaq kursu<span class="line_desc fine-lines">Manikür</span></a></li>
                    <li class="menu-link"><a href="#proqramlar">Vizaj kursu<span class="line_desc dullness">Makiyaj</span></a></li>
                    <li class="menu-link"><a href="#proqramlar">Saç kursu<span class="line_desc acne-prone">Kəsim</span></a></li>
                    <li class="menu-link"><a href="#proqramlar">Colorstika kursu <span class="line_desc thinning">Boyama</span></a></li>
                    <li class="menu-link"><a href="#kurslar">Qaş-permanent kursu<span class="line_desc kojic">Permanent</span></a></li>
                  </ul>
                </div>
              </li>
              <li class="menu-link" data-menu-key="devices">
                <a href="#">Önə çıxan kurslar</a>
                <div class="dropdown-child_wrap">
                  <ul class="menu dropdown-child">
                    <li class="menu-link"><a href="#kurslar"><img src="assets/img/menu-1.svg" alt=""><div class="cate_tit">Bütün kurslar <span> 7 peşəkar istiqamət</span></div></a></li>
                    <li class="menu-link"><a href="#kurslar"><img src="assets/img/menu-2.svg" alt=""><div class="cate_tit">Kosmetologiya kursu<span> Dəri qulluğu və estetika</span></div></a></li>
                    <li class="menu-link"><a href="#kurslar"><img src="assets/img/menu-3.svg" alt=""><div class="cate_tit">Lazer kursu<span>Müasir aparat texnologiyaları</span></div></a></li>
                    <li class="menu-link"><a href="#proqramlar"><img src="assets/img/menu-4.svg" alt=""><div class="cate_tit">Vizaj kursu<span>Peşəkar makiyaj sənəti</span></div></a></li>
                    <ul class="device_list">
                      <li><a href="#kurslar">necə öyrədirik</a></li>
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

    <!-- ===================== HERO SLAYDER ===================== -->
    <div id="shopify-section-hero" class="shopify-section shopify-section--bordered">
      <section class="show_all_devices">
        <div class="custom_wrap"></div>
        <div class="main-video main-video-wrap swiper-container normal-slide" role="region" aria-label="Karusel">
          <div class="swiper-wrapper"><?php render_hero(); ?>
          </div>
          <div class="swiper-button-next main-next" role="button" tabindex="0" aria-label="Növbəti slayd"></div>
          <div class="swiper-button-prev main-prev" role="button" tabindex="0" aria-label="Əvvəlki slayd"></div>
        </div>
      </section>
    </div>

    <!-- ===================== İKON SLAYDER ===================== -->
    <div id="shopify-section-icons" class="shopify-section index-section">
      <div data-section-type="section-slide-collection">
        <section class="section slide-icon-wrap">
          <div class="normal-icon">
            <div class="grid_con ">
              <div class="pc-slide-icon slide-icon swiper-container" role="navigation" aria-label="Bölmələr">
                <div class="swiper-wrapper">
                  <div class="swiper-slide"><a href="#kurslar" class="two" aria-label="Bütün kurslar"><span><img class="img-responsive" src="assets/img/ui/menu-tile.svg" alt="bütün kurslar"/></span><div class="txt-con"><p class="sub_tit">bütün kurslar</p></div></a></div>
                  <div class="swiper-slide"><a href="#kurslar" class="two"><span><img class="img-responsive" src="assets/img/icon-2.webp" alt=""/></span><div class="txt-con"><p class="sub_tit">kosmetologiya</p></div></a></div>
                  <div class="swiper-slide"><a href="#kurslar" class="two"><span><img class="img-responsive" src="assets/img/icon-3.webp" alt=""/></span><div class="txt-con"><p class="sub_tit">lazer</p></div></a></div>
                  <div class="swiper-slide"><a href="#proqramlar" class="two"><span><img class="img-responsive" src="assets/img/icon-4.webp" alt=""/></span><div class="txt-con"><p class="sub_tit">dırnaq</p></div></a></div>
                  <div class="swiper-slide"><a href="#proqramlar" class="two"><span><img class="img-responsive" src="assets/img/icon-5.webp" alt=""/></span><div class="txt-con"><p class="sub_tit">vizaj</p></div></a></div>
                  <div class="swiper-slide"><a href="#proqramlar" class="two"><span><img class="img-responsive" src="assets/img/icon-6.webp" alt=""/></span><div class="txt-con"><p class="sub_tit">saç</p></div></a></div>
                  <div class="swiper-slide"><a href="#proqramlar" class="two"><span><img class="img-responsive" src="assets/img/icon-7.webp" alt=""/></span><div class="txt-con"><p class="sub_tit">colorstika</p></div></a></div>
                  <div class="swiper-slide"><a href="#kurslar" class="two"><span><img class="img-responsive" src="assets/img/icon-8.webp" alt=""/></span><div class="txt-con"><p class="sub_tit">qaş-permanent</p></div></a></div>
                  <div class="swiper-slide"><a href="#praktika" class="two"><span><img class="img-responsive" src="assets/img/icon-9.webp" alt=""/></span><div class="txt-con"><p class="sub_tit">salon</p></div></a></div>
                  <div class="swiper-slide"><a href="#praktika" class="two"><span><img class="img-responsive" src="assets/img/icon-10.webp" alt=""/></span><div class="txt-con"><p class="sub_tit">praktika</p></div></a></div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>

    <!-- ===================== ÖNƏ ÇIXAN KURSLAR ===================== -->
    <div id="kurslar" class="shopify-section">
      <div class="main_device prd_slide grid_con">
        <div class="prd_wrap">
          <div class="fixed-slide desktop_device">
            <div class="txt-slide">
              <p class="tit">Estetika və dəri: <br>
                Peşəkar <span class="eb_font">kurslar</span>
              </p>
            </div>
            <div class="img-slide">
              <img src="assets/img/trend-fixed.webp" alt="Estetika və dəri kursları">
            </div>
            <a href="qeydiyyat.php" class="view_all go_link">qeydiyyat</a>
          </div>
          <div class="slide-collection swiper-container" role="region" aria-label="Karusel">
            <div class="swiper-wrapper">
              <!-- mobil üçün sabit banner -->
              <div class="swiper-slide mobile_device">
                <div class="txt-slide">
                  <p class="tit">Estetika və dəri: <br>
                    Peşəkar <span class="eb_font">kurslar</span></p>
                </div>
                <div class="img-slide">
                  <img src="assets/img/trend-fixed.webp" alt="Estetika və dəri kursları" class="default-img">
                </div>
                <a href="qeydiyyat.php" class="view_all go_link">qeydiyyat</a>
              </div>
              <div class="swiper-slide">
                <div class="txt-slide">
                  <p class="sub-tit">Dəri qulluğu və estetika</p>
                  <p class="tit">Kosmetologiya kursu</p>
                </div>
                <div class="img-slide">
                  <img src="assets/img/course-1.webp" alt="Kosmetologiya kursu" class="default-img">
                </div>
                <img src="assets/img/course-1-hover.webp" alt="Kosmetologiya kursu" class="hover-img">
                <a href="qeydiyyat.php" class="shop_now go_link">qeydiyyat</a>
              </div>
              <div class="swiper-slide">
                <div class="txt-slide">
                  <p class="sub-tit">Müasir aparat texnologiyaları</p>
                  <p class="tit">Lazer kursu</p>
                </div>
                <div class="img-slide mini">
                  <img src="assets/img/course-2.webp" alt="Lazer kursu" class="default-img">
                </div>
                <img src="assets/img/course-2-hover.webp" alt="Lazer kursu" class="hover-img">
                <a href="qeydiyyat.php" class="shop_now go_link">qeydiyyat</a>
              </div>
              <div class="swiper-slide">
                <div class="txt-slide">
                  <p class="sub-tit">Qaş dizaynı və permanent</p>
                  <p class="tit">Qaş-permanent kursu</p>
                </div>
                <div class="img-slide ultra">
                  <img src="assets/img/course-3.webp" alt="Qaş-permanent kursu" class="default-img">
                </div>
                <img src="assets/img/course-3-hover.webp" alt="Qaş-permanent kursu" class="hover-img">
                <a href="qeydiyyat.php" class="shop_now go_link">qeydiyyat</a>
              </div>
            </div>
            <div class="swiper-button-next swiper-btn next-btn" role="button" tabindex="0" aria-label="Növbəti slayd"></div>
            <div class="swiper-button-prev swiper-btn prev-btn" role="button" tabindex="0" aria-label="Əvvəlki slayd"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- ===================== VİDEO ===================== -->
    <div id="praktika" class="shopify-section">
      <div class="sir-john" style="max-width: 92%; margin: auto;">
        <div class="app_tit">
          ELLA-da bir gün:<br class="mobile-br"> dərs və salon təcrübəsi
        </div>
        <div class="ager-howtouse-video" style="position:relative;height:auto;padding:0;aspect-ratio:16/9;background:#000;">
          <?php render_intro_video(); ?>
        </div>
      </div>
    </div>

    <!-- ===================== MƏZUNLARIMIZ (şaquli videolar) ===================== -->
    <section id="icma" class="shopify-section section">
      <div class="app page-width scroll-trigger animate--slide-in">
        <div class="app_tit">Tələbə və məzunlarımızın işləri</div>
        <div class="community-embed">
          <div class="swiper community-swiper">
            <div class="swiper-wrapper"><?php render_works(); ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== KURS PROQRAMLARI ===================== -->
    <div id="proqramlar" class="shopify-section">
      <div class="main_skincare prd_slide grid_con">
        <div class="prd_wrap">
          <div class="fixed-slide desktop_device">
            <div class="txt-slide">
              <p class="tit">Bütün <span class="eb_font">təlimlərimiz</span> <br>
                real salon<br>
                təcrübəsinə əsaslanır.
              </p>
            </div>
            <div class="img-slide">
              <img src="assets/img/program-banner.webp" alt="Təlimlərimiz">
            </div>
            <a href="#kurslar" class="view_all go_link">bütün kurslar</a>
          </div>
          <div class="slide-collection2 slide-collection swiper-container" role="region" aria-label="Karusel">
            <div class="swiper-wrapper">
              <div class="swiper-slide mobile_device">
                <div class="txt-slide">
                  <p class="tit">Bütün <span class="eb_font">təlimlərimiz</span> <br>
                    real salon <br>
                    təcrübəsinə əsaslanır.
                  </p>
                </div>
                <div class="img-slide">
                  <img src="assets/img/program-banner.webp" alt="Təlimlərimiz">
                </div>
                <a href="#kurslar" class="view_all go_link">bütün kurslar</a>
              </div>
              <div class="swiper-slide">
                <div class="txt-slide">
                  <p class="sub-tit">Manikür, pedikür və dizayn</p>
                  <p class="tit">Dırnaq kursu</p>
                </div>
                <img src="assets/img/program-dirnaq.webp" class="default-img" alt="Dırnaq kursu">
                <a href="qeydiyyat.php" class="shop_now go_link">qeydiyyat</a>
              </div>
              <div class="swiper-slide">
                <div class="txt-slide">
                  <p class="sub-tit">Gündəlik və xüsusi gün makiyajı</p>
                  <p class="tit">Vizaj kursu</p>
                </div>
                <img src="assets/img/program-vizaj.webp" class="default-img" alt="Vizaj kursu">
                <a href="qeydiyyat.php" class="shop_now go_link">qeydiyyat</a>
              </div>
              <div class="swiper-slide">
                <div class="txt-slide">
                  <p class="sub-tit">Kəsim, düzüm və saç qulluğu</p>
                  <p class="tit">Saç kursu</p>
                </div>
                <img src="assets/img/program-sac.webp" class="default-img" alt="Saç kursu">
                <a href="qeydiyyat.php" class="shop_now go_link">qeydiyyat</a>
              </div>
              <div class="swiper-slide">
                <div class="txt-slide">
                  <p class="sub-tit">Rəng nəzəriyyəsi və boyama texnikaları</p>
                  <p class="tit">Colorstika kursu</p>
                </div>
                <img src="assets/img/program-colorstika.webp" class="default-img" alt="Colorstika kursu">
                <a href="qeydiyyat.php" class="shop_now go_link">qeydiyyat</a>
              </div>
              <div class="swiper-slide">
                <div class="txt-slide">
                  <p class="sub-tit">2020-ci ildən yüzlərlə xanımın etimadı</p>
                  <p class="tit">Salon xidmətləri</p>
                </div>
                <img src="assets/img/program-salon.webp" class="default-img" alt="Salon xidmətləri">
                <a href="#elaqe" class="shop_now go_link">əlaqə</a>
              </div>
            </div>
            <div class="swiper-button-next swiper-btn next-btn" role="button" tabindex="0" aria-label="Növbəti slayd"></div>
            <div class="swiper-button-prev swiper-btn prev-btn" role="button" tabindex="0" aria-label="Əvvəlki slayd"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- ===================== DƏRSLƏRDƏN GÖRÜNTÜLƏR ===================== -->
    <div id="section-reviews" class="shopify-section">
      <div class="shopify-section--bordered">
        <section id="reyler" class="Section Section--spacingNormal youtube_review">
          <div class="grid_con">
            <header class="SectionHeader SectionHeader--center">
              <h2 class="SectionHeader__Heading Heading u-h1"></h2>
            </header>
            <div class="featured_wrap">
              <div class="featured_tit">
                Dərslərimizdən
                <br class="mobile_device">
                görüntülər
              </div>
              <div class="swiper-container review_slide" role="region" aria-label="Video karuseli">
                <div class="swiper-wrapper"><?php render_videos(); ?>
                
                </div>
                <div class="swiper-button-next swiper-btn review-next" role="button" tabindex="0" aria-label="Növbəti slayd"></div>
                <div class="swiper-button-prev swiper-btn review-prev" role="button" tabindex="0" aria-label="Əvvəlki slayd"></div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>

    <!-- ===================== KATEQORİYALAR ===================== -->
    <div id="shopify-section-categorize" class="shopify-section">
      <div class="categorize_wrap">
        <div class="categorize_con"><?php render_categories(); ?>
        </div>
      </div>
    </div>
    <section class="shopify-section section">
      <div class="app page-width scroll-trigger animate--slide-in">
        <div class="app_tit">ELLA — 1000-dən çox məzun, yüzlərlə məmnun xanım</div>
      </div>
    </section>
  </main>

<?php include __DIR__ . '/inc/footer.php'; ?>

  <script src="assets/js/main.js?v=5" defer></script>
  <script src="assets/js/cert-check.js?v=7" defer></script>
  <script src="assets/js/site-ux.js?v=4" defer></script>
</body>
</html>
