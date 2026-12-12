<?php
/* Sayt footeri — əlaqə məlumatları və sosial şəbəkələr admin paneldəki "Parametrlər"dən gəlir */
$ft_courses = items('courses');
$ft_phone = setting('phone');
$ft_wa = setting('whatsapp');
$ft_email = setting('email');
$ft_address = setting('address');
$ft_hours = setting('hours');
$ft_map = setting('map');
$ft_map_embed = preg_match('~^https?://~i', $ft_map) ? map_embed_url($ft_map, $ft_address) : '';
$ft_social = array_filter([
    'instagram' => ['Instagram', setting('instagram')],
    'tiktok'    => ['TikTok', setting('tiktok')],
    'facebook'  => ['Facebook', setting('facebook')],
    'youtube'   => ['YouTube', setting('youtube')],
], function ($s) { return preg_match('~^https?://~i', $s[1]); });
?>
  <!-- ===================== FOOTER ===================== -->
  <div id="shopify-section-footer" class="shopify-section shopify-section-group-footer-group">
    <footer id="elaqe" class="footer color-background-1 gradient section-footer-padding">
      <div id="qeydiyyat" class="footer-block--newsletter scroll-trigger grid_con animate--slide-in" data-cascade>
        <div class="footer-block__newsletter footer_flex">
          <h2 class="footer-block__heading inline-richtext flex_inner flex60" role="heading" aria-level="4">
            PEŞƏYƏ İLK ADDIMI BU GÜN ATIN
            <span class="sub_richtext">Yeni qruplar mütəmadi açılır. Qısa formu doldurun — sizinlə əlaqə saxlayaq və sizə uyğun kursu birlikdə seçək.</span>
          </h2>
          <div class="flex_inner flex40 ft-cta">
            <a href="qeydiyyat.php" class="ft-btn ft-btn--fill">Qeydiyyatdan keç</a>
            <a href="#" class="ft-btn ft-btn--line js-cert-open">Sertifikatı yoxla</a>
          </div>
        </div>
      </div>

      <div class="footer__content-top grid_con">
        <div id="haqqimizda" class="logo flex_inner flex60">
          <div><img src="<?= e(site_img('logo_footer')) ?>" alt="ELLA Tədris Mərkəzi" class="footer_logo" width="558" height="606"/></div>
          <p class="ft-about"><?= e(setting('about')) ?></p>
          <ul class="ft-facts" role="list">
            <li><b><?= e(setting('stat_year', '2020')) ?></b><span>ildən salon</span></li>
            <li><b><?= e(setting('stat_years', '3 il')) ?></b><span>tədris</span></li>
            <li><b><?= e(setting('stat_grads', '1000+')) ?></b><span>məzun</span></li>
          </ul>
<?php if ($ft_social): ?>
          <ul class="list-unstyled list-social footer__list-social ft-social" role="list">
<?php foreach ($ft_social as $icon => $s): ?>
            <li class="list-social__item"><a href="<?= e($s[1]) ?>" class="link list-social__link" target="_blank" rel="noopener"><img src="assets/img/ui/<?= $icon ?>.svg" class="Icon" alt="" aria-hidden="true"><span class="visually-hidden"><?= e($s[0]) ?></span></a></li>
<?php endforeach; ?>
          </ul>
<?php endif; ?>
        </div>
        <div class="footer_flex flex40" role="navigation" aria-label="Footer menyu">
          <div class="footer-block footer-block--menu last-info scroll-trigger animate--slide-in" data-cascade style="--animation-order: 1;">
            <h2 class="footer-block__heading inline-richtext" role="heading" aria-level="5"><strong>KURSLAR</strong></h2>
            <ul class="footer-block__details-content list-unstyled">
<?php foreach ($ft_courses as $c): ?>
              <li><a href="kurs-proqramlari.php?kurs=<?= e(rawurlencode($c['slug'])) ?>" class="link link--text list-menu__item list-menu__item--link"><?= e($c['short'] ?: $c['name']) ?></a></li>
<?php endforeach; ?>
            </ul>
          </div>
          <div class="footer-block footer-block--menu last-info scroll-trigger animate--slide-in" data-cascade style="--animation-order: 2;">
            <h2 class="footer-block__heading inline-richtext" role="heading" aria-level="5"><strong>ELLA</strong></h2>
            <ul class="footer-block__details-content list-unstyled">
              <li><a href="hekayemiz.php" class="link link--text list-menu__item list-menu__item--link">Bizim hekayəmiz</a></li>
              <li><a href="mezunlarimiz.php" class="link link--text list-menu__item list-menu__item--link">Məzunlarımız</a></li>
              <li><a href="salonda-praktika.php" class="link link--text list-menu__item list-menu__item--link">Salonda praktika</a></li>
              <li><a href="salon.php" class="link link--text list-menu__item list-menu__item--link">Salon xidmətləri</a></li>
              <li><a href="qalereya.php" class="link link--text list-menu__item list-menu__item--link">Qalereya</a></li>
              <li><a href="#" class="link link--text list-menu__item list-menu__item--link js-cert-open">Sertifikatı yoxla</a></li>
            </ul>
          </div>
          <div class="footer-block footer-block--menu last-info scroll-trigger animate--slide-in" data-cascade style="--animation-order: 3;">
            <h2 class="footer-block__heading inline-richtext" role="heading" aria-level="5"><strong>ƏLAQƏ</strong></h2>
            <ul class="footer-block__details-content list-unstyled ft-contact">
<?php if ($ft_phone !== ''): ?>
              <li><a href="<?= e(tel_href($ft_phone)) ?>" class="link link--text list-menu__item list-menu__item--link"><?= e($ft_phone) ?></a></li>
<?php endif; if ($ft_wa !== ''): ?>
              <li><a href="<?= e(wa_href($ft_wa)) ?>" target="_blank" rel="noopener" class="link link--text list-menu__item list-menu__item--link">WhatsApp</a></li>
<?php endif; if ($ft_email !== ''): ?>
              <li><a href="mailto:<?= e($ft_email) ?>" class="link link--text list-menu__item list-menu__item--link"><?= e($ft_email) ?></a></li>
<?php endif; if ($ft_address !== ''): ?>
              <li><?php if (preg_match('~^https?://~i', setting('map'))): ?><a href="<?= e(setting('map')) ?>" target="_blank" rel="noopener" class="link link--text list-menu__item list-menu__item--link"><?= e($ft_address) ?></a><?php else: ?><span class="list-menu__item ft-plain"><?= e($ft_address) ?></span><?php endif; ?></li>
<?php endif; if ($ft_hours !== ''): ?>
              <li><span class="list-menu__item ft-plain"><?= e($ft_hours) ?></span></li>
<?php endif; ?>
              <li><a href="qeydiyyat.php" class="link link--text list-menu__item list-menu__item--link">Kursa yazıl</a></li>
              <li><a href="salon.php" class="link link--text list-menu__item list-menu__item--link">Salona qeydiyyat</a></li>
            </ul>
          </div>
        </div>
      </div>

<?php if ($ft_map_embed !== ''): ?>
      <div class="ft-map grid_con">
        <div class="ft-map__info">
          <h2 class="ft-map__title">Bizi ziyarət edin</h2>
<?php if ($ft_address !== ''): ?>
          <p class="ft-map__addr"><?= e($ft_address) ?></p>
<?php endif; if ($ft_hours !== ''): ?>
          <p class="ft-map__hours"><?= e($ft_hours) ?></p>
<?php endif; if ($ft_phone !== ''): ?>
          <p class="ft-map__hours"><a href="<?= e(tel_href($ft_phone)) ?>"><?= e($ft_phone) ?></a></p>
<?php endif; ?>
          <a class="ft-map__btn" href="<?= e($ft_map) ?>" target="_blank" rel="noopener">Xəritədə aç</a>
        </div>
        <div class="ft-map__frame">
          <iframe src="<?= e($ft_map_embed) ?>" title="ELLA Tədris Mərkəzi xəritədə" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
      </div>
<?php endif; ?>

      <div class="copy_wrap grid_con footer_flex">
        <div class="flex60 address">ELLA — Gələcəyə bir addım</div>
        <div class="flex40">
          <ul class="copy_list">
            <li>© <?= date('Y') ?> ELLA Tədris Mərkəzi. Bütün hüquqlar qorunur.</li>
          </ul>
        </div>
      </div>
    </footer>
  </div>
<?php
/* Axtarış, qeydiyyat sorğusu və s. üçün saytın cari məlumatları */
$ella_js = [
    'courses' => array_map(function ($c) {
        return ['id' => $c['slug'], 'name' => $c['name'], 'short' => $c['short'] ?: $c['name'], 'img' => $c['image'],
            'area' => $c['area'], 'desc' => $c['desc'], 'about' => $c['about'] ?? ''];
    }, $ft_courses),
    'practices' => array_map(function ($c) {
        return ['id' => $c['slug'], 'name' => $c['name'], 'desc' => $c['desc']];
    }, items('practices')),
    'whatsapp' => digits($ft_wa),
    'phone' => $ft_phone,
];
?>
  <script>window.ELLA_DATA = <?= json_encode($ella_js, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;</script>
