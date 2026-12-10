<?php
require __DIR__ . '/inc/bootstrap.php';
?>
<!doctype html>
<html class="js" lang="az">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="theme-color" content="">
  <title>Bizim hekayəmiz | ELLA Tədris Mərkəzi</title>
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
  <link href="assets/css/hekayemiz.css?v=6" rel="stylesheet">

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
    <h1 class="visually-hidden">Bizim hekayəmiz — ELLA Tədris Mərkəzi</h1>
    <div class="brandstory_wrap">

      <div class="brand_video section01">
        <div class="hero_img" role="img" aria-label="Kosmetoloq müştərinin üzünə qulluq edir"></div>
        <div class="hero_txt" aria-hidden="true"><span>Gözəlliyi</span><span>peşəyə çevir.</span></div>
      </div>

      <div class="section02">
        <div class="slide_wrap">
          <div class="slides slide-left">
            <ul>
              <li>
                <span>
                  ELLA-da biz sadəcə <br class="mobile_device2">gözəllik xidməti göstərmirik.<br class="mobile_device2">
                  Biz hər gün qadınların <br class="mobile_device2">özünə inamını artıran peşəkar nəticələr yaradırıq.
                </span>
              </li>
              <li>
                <span>
                  2020-ci ildən bəri salonda qazandığımız təcrübəni indi tələbələrimizə ötürürük — nəzəriyyə, real praktika və mentor dəstəyi ilə.<br class="mobile_device2">
                  <br class="mobile_device2">
                  Təcrübə ilə qurulub. Nəticə ilə təsdiqlənib.
                </span>
              </li>
            </ul>
          </div>
          <div class="slides slide-right" aria-hidden="true">
            <ul>
              <li></li>
              <li></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="section03">
        <h2 class="txt_top txtColor">
          ELLA — 2020-ci ildən <span>gözəllik sahəsində</span> güvənilən ad, <br>
          peşəkar ustaların yetişdiyi məkan.
        </h2>
        <div class="txt_bottom txtColor">
          Kosmetologiyadan saç dizaynına, vizajdan permanent makiyaja qədər — ELLA Tədris Mərkəzi gözəllik sənətini sıfırdan öyrənmək və ya biliklərini yeni səviyyəyə qaldırmaq istəyənlər üçün qurulub.
        </div>
        <div class="logo_wrap">
          <div class="stat_badge">7 il<small>təcrübə</small></div>
          <div class="stat_badge">1000+<small>məzun</small></div>
          <div class="stat_badge">7<small>kurs</small></div>
        </div>
      </div>

      <div class="section04">
        <div class="sub_txt">
          *ELLA Tədris Mərkəzinin öz göstəriciləri:<br>
          2020-ci ildən qadın gözəllik xidmətləri, 3 illik tədris təcrübəsi, 1000-dən çox məzun
        </div>
        <div class="main_txt">
          <div class="txt_show">Gözəlliyin peşəyə çevrildiyi yerdə yarandıq — missiyamız</div>
          <div class="txt_show">hər tələbəyə real salon təcrübəsi ilə peşəkar bilik verməkdir.</div>
          <br class="mobile_device2">
          <div class="txt_show last">Ustalar tərəfindən öyrədilir. Məzunlar tərəfindən sevilir. Nəticə ilə sübut olunur.</div>
        </div>
        <div class="bg_box"></div>
      </div>

      <div class="section05">
        <div class="prd_bg"></div>
        <div class="prd_trigger_wrap" aria-hidden="true">
          <div class="trigger_item" data-bg="0"></div>
        </div>
        <div class="section05_inner">
          <div>
            <div class="move_wrap move_wrap1">
              <div class="txt_flex txt_none">
                <h2 class="left_txt">Real praktika,</h2>
              </div>
            </div>
            <div class="move_wrap move_wrap2">
              <div class="txt_flex txt_none">
                <div class="left_txt">Peşəkar nəticə</div>
              </div>
            </div>
          </div>
          <div class="prd_visual" aria-hidden="true">
            <img src="assets/img/kurs-1.jpg" alt="" class="active">
            <img src="assets/img/kurs-4.jpg" alt="">
            <img src="assets/img/kurs-3.jpg" alt="">
            <img src="assets/img/kurs-5.jpg" alt="">
          </div>
          <div class="prd_wrap">
            <div class="prd_item active" role="button" tabindex="0" data-bg="assets/img/bs-area-1.jpg">
              <div class="prd_tit">Kosmetologiya və lazer</div>
            </div>
            <div class="prd_item" role="button" tabindex="0" data-bg="assets/img/bs-area-2.jpg">
              <div class="prd_tit">Vizaj və qaş-permanent</div>
            </div>
            <div class="prd_item" role="button" tabindex="0" data-bg="assets/img/bs-area-3.jpg">
              <div class="prd_tit">Dırnaq dizaynı</div>
            </div>
            <div class="prd_item" role="button" tabindex="0" data-bg="assets/img/bs-area-4.jpg">
              <div class="prd_tit">Saç və colorstika</div>
            </div>
          </div>
        </div>
      </div>

      <div class="section06">
        <div class="move_wrap">
          <div class="txt_flex">
            <h2 class="left_txt txt_none">Gözəllik sənəti</h2>
            <div class="right_txt txt_none desktop_device2">ELLA üsulu ilə öyrədilir</div>
            <div class="right_txt txt_none mobile_device2">ELLA üsulu ilə</div>
            <div class="txt3 txt_none mobile_device2">öyrədilir</div>
          </div>
          <div class="txt_desc">
            Hər kurs proqramı illərlə salonda çalışmış təlimçilərimizin rəhbərliyi ilə hazırlanıb<br class="desktop_device2">
            və real müştəri işi əsasında qurulub.<br>
            <br class="mobile_device2">
            Hər mövzu əvvəlcə nümayiş olunur, sonra tələbə tərəfindən <br class="desktop_device2">
            mütəxəssis nəzarəti altında təkrarlanır.
          </div>
        </div>
        <div class="bg_pin_wrap mobile_device2"></div>
      </div>

      <div class="section06-2">
        <div class="full_video_wrap">
          <div class="dim_overlay"></div>
          <div class="video_wrap">
            <img class="full_video" src="assets/img/bs-wide.jpg" alt="Müasir gözəllik salonunun interyeri">
          </div>
        </div>
        <div class="video_txt">
          “Üç ildə 1000-dən çox məzun yetişdirdik — <br class="mobile_device2">hər birinə<br class="desktop_device2"> öz salonumuzda işlədiyimiz<br>
          eyni standartları öyrətdik.”
          <span>ELLA Tədris Mərkəzi, təlim komandası</span>
        </div>
      </div>

      <div class="section07 fixed_right scroll_area">
        <div class="fixed_wrap">
          <div class="fixed_txt">
            <h2 class="txt_tit fontStyle_1">
              Nəticə üçün qurulub,<br>
              təhlükəsizliklə öyrədilir
            </h2>
            <div class="txt_desc fontStyle_1">
              Bütün praktiki dərslər ELLA salonunda, <br class="desktop_device2">
              real iş mühitində keçirilir.
            </div>
          </div>
          <div class="tech_gif">
            <div class="tech_bg tech_bg1" role="img" aria-label="Kosmetoloq aparatla üz proseduru edir"></div>
            <div class="tech_txt_wrap">
              <h3 class="tech_tit fontStyle_1">Tədris metodumuz</h3>
              <div class="tech_desc fontStyle_1">
                Hər kurs nəzəriyyə, nümayiş və praktika mərhələlərindən ibarətdir. Tələbələr ilk dərslərdən <br class="desktop_device2">
                alətlərlə və model üzərində işləməyə başlayır.<br>
                <br>
                Kursun sonunda real müştəri ilə işləyərək öyrəndiklərini <br class="desktop_device2">
                salon şəraitində tətbiq edirlər.
              </div>
            </div>
            <div class="tech_bg tech_bg2" role="img" aria-label="Saç ustasının alətləri"></div>
            <div class="tech_txt_wrap">
              <h3 class="tech_tit">Gigiyena və təhlükəsizlik</h3>
              <div class="tech_desc tech_line">
                ELLA-da təhlükəsizlik hər mərhələyə daxildir. Alətlərin sterilizasiyası, dəri tipinin <br class="desktop_device2">
                düzgün təyini və prosedur qaydaları hər kursun əsas hissəsidir.<br>
                <br>
                Tələbələr müştəri ilə ünsiyyəti, prosedurdan əvvəlki məsləhəti və sonrakı <br class="desktop_device2">
                qulluq tövsiyələrini də öyrənir.
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="section08 scroll_area">
        <div class="comments_inner">
          <div class="comments_txt">
            <h2 class="com_tit fontStyle_1">Bizim baxışımız</h2>
            <div class="com_desc">
              ELLA-da gözəlliyi trendlərə deyil, biliyə əsaslandırırıq.<br>
              Hər tələbənin güclü tərəfini görür və onu inamlı ustaya çevirmək üçün addım-addım yol göstəririk. <br class="desktop_device2">
              İnanırıq ki, peşəkar gözəllik doğru təhsil və real təcrübə ilə başlayır.
            </div>
          </div>
          <div class="comments_wrap desktop_device2">
            <div class="com_flex flex1">
              <div class="people"><img src="assets/img/bs-people-1.jpg" alt="Makiyajlı qadın portreti" loading="lazy"></div>
              <div class="comment comment1">
                <div class="sirJohn_com fontStyle_1">
                  “Bizim üçün əsas məqsəd sertifikat vermək deyil — tələbənin kursdan sonra öz işini inamla görə bilməsidir.”
                </div>
                <div class="sirJohn_com_desc fontStyle_1">
                  <p>- ELLA Tədris Mərkəzi</p>
                  <span>Təlim komandası</span>
                </div>
              </div>
            </div>
            <div class="com_flex flex2">
              <div class="comment comment2">
                “Hər dərsdə tələbə əvvəl izləyir, sonra öz əli ilə təkrarlayır. Bacarıq yalnız praktika ilə möhkəmlənir.”
                <p class="fontStyle_1">- Tədris prinsipimiz</p>
                <span class="fontStyle_1">Nəzəriyyə + praktika</span>
              </div>
              <div class="people"><img src="assets/img/bs-people-2.jpg" alt="Gözəllik məhsulu tutan qadın" loading="lazy"></div>
              <div class="comment comment3">
                “Kurs bitəndən sonra da yanınızdayıq: suallarınız üçün mentor dəstəyi davam edir.”
                <p class="fontStyle_1">- Məzun dəstəyi</p>
                <span class="fontStyle_1">Kursdan sonra</span>
              </div>
            </div>
            <div class="com_flex flex3">
              <div class="com_flex_tit">
                <div class="delay_txt delay1">Təcrübə ilə öyrədilir.</div>
                <div class="delay_txt delay2">Nəticə ilə təsdiqlənir.</div>
              </div>
              <div class="people"><img src="assets/img/bs-people-3.jpg" alt="Dodaq makiyajı" loading="lazy"></div>
            </div>
          </div>
          <div class="comments_wrap mobile_device2">
            <div class="com_flex flex1">
              <div class="people"></div>
              <div class="comment comment1">
                <div class="sirJohn_com fontStyle_1">
                  “Bizim üçün əsas məqsəd sertifikat vermək deyil — tələbənin kursdan sonra öz işini inamla görə bilməsidir.”
                </div>
                <div class="sirJohn_com_desc fontStyle_1">
                  <p>- ELLA Tədris Mərkəzi</p>
                  <span>Təlim komandası</span>
                </div>
              </div>
            </div>
            <div class="com_flex flex2">
              <div class="people"></div>
              <div class="comment comment2">
                “Hər dərsdə tələbə əvvəl izləyir, sonra öz əli ilə təkrarlayır. Bacarıq yalnız praktika ilə möhkəmlənir.”
                <p class="fontStyle_1">- Tədris prinsipimiz</p>
                <span class="fontStyle_1">Nəzəriyyə + praktika</span>
              </div>
            </div>
            <div class="com_flex flex3">
              <div class="people"></div>
              <div class="comment comment3">
                “Kurs bitəndən sonra da yanınızdayıq: suallarınız üçün mentor dəstəyi davam edir.”
                <p class="fontStyle_1">- Məzun dəstəyi</p>
                <span class="fontStyle_1">Kursdan sonra</span>
              </div>
            </div>
            <div class="marquee-slide" aria-hidden="true">
              <div class="swiper-wrapper">
                <div class="swiper-slide">Təcrübə ilə öyrədilir. </div>
                <div class="swiper-slide">Nəticə ilə təsdiqlənir. </div>
                <div class="swiper-slide">Təcrübə ilə öyrədilir. </div>
                <div class="swiper-slide">Nəticə ilə təsdiqlənir. </div>
                <div class="swiper-slide">Təcrübə ilə öyrədilir. </div>
                <div class="swiper-slide">Nəticə ilə təsdiqlənir. </div>
                <div class="swiper-slide">Təcrübə ilə öyrədilir. </div>
                <div class="swiper-slide">Nəticə ilə təsdiqlənir. </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="section09">
        <div class="eco_inner">
          <h2 class="eco_tit fontStyle_1">Dəyərlərimiz</h2>
          <div class="eco_flex fontStyle_1">
            <div>
              <h3 class="eco_flex_tit fontStyle_1">Keyfiyyətli materiallar</h3>
              <div class="eco_flex_desc fontStyle_1">
                Dərslərdə peşəkar istifadə üçün nəzərdə tutulmuş məhsul və alətlərlə işləyirik. Tələbələr hər prosedur üçün düzgün materialı seçməyi də öyrənir.
              </div>
            </div>
            <div>
              <h3 class="eco_flex_tit fontStyle_1">Fərdi diqqət</h3>
              <div class="eco_flex_desc fontStyle_1">
                Praktika zamanı təlimçi hər tələbənin işini şəxsən izləyir, səhvləri yerində düzəldir və hər kəsin öz tempində irəliləməsinə kömək edir.
              </div>
            </div>
            <div>
              <h3 class="eco_flex_tit fontStyle_1">Bir dəfə öyrən, ömürlük istifadə et</h3>
              <div class="eco_flex_desc fontStyle_1">
                Kursda qazandığınız bacarıq həm salonda işləmək, həm də öz işinizi qurmaq üçün davamlı gəlir mənbəyinə çevrilir.
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="section10">
        <div class="banner_inner">
          <div class="banner_txt">
            <h2 class="banner_tit">Kurs proqramları</h2>
            <a href="kurs-proqramlari.php" class="banner_link">kurslara bax</a>
          </div>
        </div>
      </div>
    </div>

  </main>

<?php include __DIR__ . '/inc/footer.php'; ?>

  <script src="assets/js/main.js?v=5" defer></script>
  <script src="assets/js/cert-check.js?v=7" defer></script>
  <script src="assets/js/site-ux.js?v=4" defer></script>
  <script src="assets/js/gsap.min.js" defer></script>
  <script src="assets/js/ScrollTrigger.min.js" defer></script>
  <script src="assets/js/hekayemiz.js?v=4" defer></script>
</body>
</html>
