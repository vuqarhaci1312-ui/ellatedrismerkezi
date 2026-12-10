<?php
/* "Kurs proqramları" və "Salonda praktika" səhifələrinin kataloqu */

function catalog_config(string $kind): array
{
    if ($kind === 'practices') {
        return ['title' => 'SALONDA PRAKTİKA', 'unit' => 'praktika', 'facet2' => 'İstiqamət',
            'caption' => 'Real müştəri ilə iş', 'price' => 'Mütəxəssis nəzarəti ilə', 'badge' => 'Salonda praktika',
            'topics_title' => 'Praktikada nə edəcəksiniz'];
    }
    return ['title' => 'KURS PROQRAMLARI', 'unit' => 'kurs', 'facet2' => 'Kurs',
        'caption' => 'Nəzəriyyə + praktika', 'price' => 'Qiymət üçün əlaqə', 'badge' => 'Kurs',
        'topics_title' => 'Nə öyrənəcəksiniz'];
}

const CAT_CARET = '<svg aria-hidden="true" focusable="false" class="icon icon-caret" viewBox="0 0 10 6"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.354.646a.5.5 0 00-.708 0L5 4.293 1.354.646a.5.5 0 00-.708.708l4 4a.5.5 0 00.708 0l4-4a.5.5 0 000-.708z" fill="currentColor"></path></svg>';
const CAT_BOX = '<svg width="1.6rem" height="1.6rem" viewBox="0 0 16 16" aria-hidden="true" focusable="false"><rect width="16" height="16" stroke="currentColor" fill="none" stroke-width="1"></rect></svg>';
const CAT_CHECK = '<svg aria-hidden="true" class="icon icon-checkmark" width="1.1rem" height="0.7rem" viewBox="0 0 11 7" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false"><path d="M1.5 3.5L2.83333 4.75L4.16667 6L9.5 1" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"></path></svg>';
const CAT_FILTER = '<svg class="icon icon-filter" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none"><path fill-rule="evenodd" d="M4.833 6.5a1.667 1.667 0 1 1 3.334 0 1.667 1.667 0 0 1-3.334 0ZM4.05 7H2.5a.5.5 0 0 1 0-1h1.55a2.5 2.5 0 0 1 4.9 0h8.55a.5.5 0 0 1 0 1H8.95a2.5 2.5 0 0 1-4.9 0Zm11.117 6.5a1.667 1.667 0 1 0-3.334 0 1.667 1.667 0 0 0 3.334 0ZM13.5 11a2.5 2.5 0 0 1 2.45 2h1.55a.5.5 0 0 1 0 1h-1.55a2.5 2.5 0 0 1-4.9 0H2.5a.5.5 0 0 1 0-1h8.55a2.5 2.5 0 0 1 2.45-2Z" fill="currentColor"></path></svg>';
const CAT_CLOSE = '<svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" class="icon icon-close" fill="none" viewBox="0 0 18 17"><path d="M.865 15.978a.5.5 0 00.707.707l7.433-7.431 7.579 7.282a.501.501 0 00.846-.37.5.5 0 00-.153-.351L9.712 8.546l7.417-7.416a.5.5 0 10-.707-.708L8.991 7.853 1.413.573a.5.5 0 10-.693.72l7.563 7.268-7.418 7.417z" fill="currentColor"></path></svg>';
const CAT_ARROW = '<svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" width="23" height="9" viewBox="0 0 23 9" fill="none"><path d="M22.3536 4.85355C22.5488 4.65829 22.5488 4.34171 22.3536 4.14644L19.1716 0.964464C18.9763 0.769202 18.6597 0.769202 18.4645 0.964464C18.2692 1.15973 18.2692 1.47631 18.4645 1.67157L21.2929 4.5L18.4645 7.32843C18.2692 7.52369 18.2692 7.84027 18.4645 8.03553C18.6597 8.23079 18.9763 8.23079 19.1716 8.03553L22.3536 4.85355ZM4.37114e-08 5L22 5L22 4L-4.37114e-08 4L4.37114e-08 5Z" fill="currentColor"></path></svg>';

function catalog_facets(array $list, string $key): array
{
    if ($key === 'area') {
        $out = [];
        foreach (ELLA_AREAS as $v => $l) {
            $n = count(array_filter($list, function ($it) use ($v) { return ($it['area'] ?? '') === $v; }));
            if ($n) $out[] = [$v, $l, $n];
        }
        return $out;
    }
    $out = [];
    foreach ($list as $it) $out[] = [$it['slug'], $it['short'] ?: $it['name'], 1];
    return $out;
}

function catalog_desktop_facet(array $list, array $cfg, int $idx, string $key, string $label): string
{
    $lis = '';
    foreach (catalog_facets($list, $key) as [$v, $l, $n]) {
        $fid = 'Filter-' . $key . '-' . e($v);
        $lis .= '
                    <li class="list-menu__item facets__item">
                      <label for="' . $fid . '" class="facets__label facet-checkbox">
                        <input type="checkbox" class="js-facet-input" name="' . $key . '" value="' . e($v) . '" id="' . $fid . '" data-label="' . e($l) . '">
                        ' . CAT_BOX . '
                        ' . CAT_CHECK . '
                        <span class="facet-checkbox__text" aria-hidden="true">' . e($l) . ' (' . $n . ')</span>
                        <span class="visually-hidden">' . e($l) . ' (' . $n . ' ' . $cfg['unit'] . ')</span>
                      </label>
                    </li>';
    }
    return '
              <details id="Details-' . $idx . '" class="disclosure-has-popup facets__disclosure js-filter" data-index="' . $idx . '">
                <summary class="facets__summary caption-large focus-offset" aria-label="' . e($label) . '">
                  <div>
                    <span class="facets__summary-label">' . e($label) . '<span class="js-summary-count" data-name="' . $key . '"></span> </span>' . CAT_CARET . '
                  </div>
                </summary>
                <div id="Facet-' . $idx . '" class="parent-display facets__display">
                  <div class="facets__header">
                    <div><span class="facets__selected js-selected-count" data-name="' . $key . '">0 seçilib</span></div>
                    <facet-remove><a href="#" class="facets__reset link underlined-link js-reset" role="button" data-name="' . $key . '"> Sıfırla </a></facet-remove>
                  </div>
                  <fieldset class="facets-wrap parent-wrap">
                    <legend class="visually-hidden">' . e($label) . '</legend>
                    <ul class="facets-layout-list facets__list list-unstyled" role="list">' . $lis . '
                    </ul>
                  </fieldset>
                </div>
              </details>';
}

function catalog_mobile_facet(array $list, array $cfg, int $idx, string $key, string $label): string
{
    $lis = '';
    foreach (catalog_facets($list, $key) as [$v, $l, $n]) {
        $fid = 'Filter-' . $key . '-mobile-' . e($v);
        $lis .= '
                      <li class="mobile-facets__item list-menu__item">
                        <label for="' . $fid . '" class="facets__label mobile-facets__label">
                          <input class="mobile-facets__checkbox js-facet-input" type="checkbox" name="' . $key . '" value="' . e($v) . '" id="' . $fid . '" data-label="' . e($l) . '">
                          <span class="mobile-facets__highlight"></span>
                          ' . CAT_BOX . '
                          ' . CAT_CHECK . '
                          <span class="facet-checkbox__text" aria-hidden="true">' . e($l) . ' (' . $n . ')</span>
                          <span class="visually-hidden">' . e($l) . ' (' . $n . ' ' . $cfg['unit'] . ')</span>
                        </label>
                      </li>';
    }
    $back = str_replace('<svg ', '<svg style="transform:rotate(180deg)" ', CAT_ARROW);
    return '
                  <details id="Details-Mobile-' . $idx . '" class="mobile-facets__details js-filter" data-index="mobile-' . $idx . '">
                    <summary class="mobile-facets__summary focus-inset">
                      <div>
                        <span>' . e($label) . '</span>
                        <span class="mobile-facets__arrow">' . CAT_ARROW . '</span>
                      </div>
                    </summary>
                    <div id="FacetMobile-' . $idx . '" class="mobile-facets__submenu gradient">
                      <button class="mobile-facets__close-button link link--text focus-inset" aria-expanded="true" type="button">
                        ' . $back . '
                        <span>' . e($label) . '</span></button>
                      <ul class="facets-layout-list mobile-facets__list list-unstyled" role="list">' . $lis . '
                      </ul>
                      <div class="mobile-facets__footer gradient">
                        <facet-remove class="mobile-facets__clear-wrapper">
                          <a href="#" class="mobile-facets__clear underlined-link js-reset" role="button" data-name="' . $key . '">Təmizlə</a>
                        </facet-remove>
                        <button type="button" class="button button--primary js-apply">Tətbiq et</button>
                      </div>
                    </div>
                  </details>';
}

function catalog_card(array $it, array $cfg, int $i): string
{
    $name = e($it['name']);
    $link = 'qeydiyyat.php?kurs=' . e(rawurlencode($it['slug']));
    $label = !empty($it['label']) ? '<span class="ProductItem__Label label2">' . e($it['label']) . '</span>' : '';
    $price = trim((string) ($it['price'] ?? '')) !== '' ? $it['price'] : $cfg['price'];
    $topics = '';
    foreach ((array) ($it['topics'] ?? []) as $t) if (trim($t) !== '') $topics .= '<li>' . e($t) . '</li>';
    $about = '';
    foreach (preg_split('/\r?\n\s*\r?\n|\r?\n/', trim((string) ($it['about'] ?? ''))) as $p) if (trim($p) !== '') $about .= '<p>' . e($p) . '</p>';
    $meta = [];
    if (trim((string) ($it['duration'] ?? '')) !== '') $meta[] = '<b>Müddət:</b> ' . e($it['duration']);
    if (trim((string) ($it['price'] ?? '')) !== '') $meta[] = '<b>Qiymət:</b> ' . e($it['price']);
    $metaHtml = $meta ? '<p class="crs-meta">' . implode(' &nbsp;·&nbsp; ', $meta) . '</p>' : '';
    $tpl = '<template class="crs-info" data-badge="' . e($cfg['badge']) . '" data-who="' . e($it['who'] ?? '') . '">' . $about . $metaHtml
        . ($topics ? '<h3>' . e($cfg['topics_title']) . '</h3><ul>' . $topics . '</ul>' : '') . '</template>';
    return '
            <li class="grid__item scroll-trigger animate--slide-in" data-cascade style="--animation-order: ' . $i . ';" data-area="' . e($it['area']) . '" data-course="' . e($it['slug']) . '" data-title="' . $name . '">
              <div class="card-wrapper product-card-wrapper underline-links-hover">
                <div class="card card--standard card--media">
                  <div class="card__inner color-background-2 gradient ratio" style="--ratio-percent: 100%;">
                    <a href="' . $link . '" class="prd_thumb_link js-crs-open" aria-label="' . $name . '"></a>
                    <div class="card__media">
                      <div class="media media--transparent media--hover-effect">
                        <img src="' . e(media_url($it['image'] ?? '')) . '" alt="' . $name . '" width="600" height="600" loading="' . ($i < 4 ? 'eager' : 'lazy') . '">
                      </div>
                    </div>
                    <div class="card__content">
                      <div class="ProductItem__LabelList">' . $label . '</div>
                    </div>
                  </div>
                  <div class="card__content">
                    <div class="card__information">
                      <div class="card_info_wrap">
                        <div class="card_prd_name">
                          <h3 class="card__heading h5" role="heading" aria-level="2">
                            <a href="' . $link . '" class="full-unstyled-link js-crs-open">' . $name . '</a>
                          </h3>
                          <div class="subtitle">' . e($it['desc'] ?? '') . '</div>
                        </div>
                        <div class="card-information">
                          <span class="stamped-product-reviews-badge" style="display:block;"><span class="stamped-badge"><span class="stamped-badge-caption">' . e($cfg['caption']) . '</span></span></span>
                          <div class="price price--on-sale">
                            <div class="price__container">
                              <div class="price__sale">
                                <span class="price-item price-item--sale price-item--last">' . e($price) . '</span>
                              </div>
                            </div>
                          </div>
                          <div class="card_add_cart_form">
                            <a href="' . $link . '" class="product-variant-submit-button">QEYDİYYAT</a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              ' . $tpl . '
            </li>';
}

function render_catalog(string $kind): void
{
    $cfg = catalog_config($kind);
    $list = items($kind);
    $n = count($list);
    $facets = [['area', 'Sahə'], ['course', $cfg['facet2']]];
    $desk = $mob = '';
    foreach ($facets as $i => [$k, $l]) {
        $desk .= catalog_desktop_facet($list, $cfg, $i + 1, $k, $l);
        $mob .= catalog_mobile_facet($list, $cfg, $i + 1, $k, $l);
    }
    $cards = '';
    foreach ($list as $i => $it) $cards .= catalog_card($it, $cfg, $i);
    $sorts = '<option value="manual" selected="selected">Seçilmiş</option><option value="title-asc">Əlifba sırası, A-Z</option><option value="title-desc">Əlifba sırası, Z-A</option>';
    $unit = $cfg['unit'];
    echo '
    <div class="shopify-section section">
      <div class="collection-hero color-background-1 gradient">
        <div class="collection-hero__inner page-width scroll-trigger animate--fade-in">
          <div class="collection-hero__text-wrapper">
            <h1 class="collection-hero__title"><span class="visually-hidden">Bölmə: </span>' . e($cfg['title']) . '</h1>
            <div class="collection-hero__description rte"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="shopify-section section">
      <div class="gradient color-background-1">
        <div>
          <aside aria-label="Filtrlər" class="facets-wrapper" id="main-collection-filters">
            <div class="facets-container scroll-trigger animate--fade-in">
              <div class="facets small-hide">
                <form id="FacetFiltersForm" class="facets__form" onsubmit="return false;">
                  <div id="FacetsWrapperDesktop" class="facets__wrapper">' . $desk . '
                  </div>
                  <div class="active-facets active-facets-desktop js-active-facets">
                    <facet-remove class="active-facets__button-wrapper">
                      <a href="#" class="active-facets__button-remove underlined-link js-reset" role="button"><span>Hamısını sil</span></a>
                    </facet-remove>
                  </div>
                  <div class="facet-filters sorting caption">
                    <div class="facet-filters__field">
                      <div class="select">
                        <select name="sort_by" class="facet-filters__sort select__select caption-large js-sort" id="SortBy" aria-label="Sırala">' . $sorts . '</select>
                        ' . CAT_CARET . '
                      </div>
                    </div>
                  </div>
                </form>
              </div>

              <menu-drawer class="mobile-facets__wrapper medium-hide large-up-hide" data-breakpoint="mobile">
                <details class="mobile-facets__disclosure disclosure-has-popup">
                  <summary class="mobile-facets__open-wrapper focus-offset">
                    <span class="mobile-facets__open">
                      ' . CAT_FILTER . '
                      <span class="mobile-facets__open-label button-label medium-hide large-up-hide">Filtr və sıralama </span>
                      <span class="mobile-facets__open-label button-label small-hide">Filtr </span>
                    </span>
                    <span tabindex="0" class="mobile-facets__close mobile-facets__close--no-js">' . CAT_CLOSE . '</span>
                  </summary>
                  <form id="FacetFiltersFormMobile" class="mobile-facets" onsubmit="return false;">
                    <div class="mobile-facets__inner gradient">
                      <div class="mobile-facets__header">
                        <div class="mobile-facets__header-inner">
                          <h2 class="mobile-facets__heading medium-hide large-up-hide">Filtr və sıralama </h2>
                          <h2 class="mobile-facets__heading small-hide">Filtr </h2>
                          <p class="mobile-facets__count js-count">' . $n . ' ' . $unit . '</p>
                        </div>
                      </div>
                      <div class="mobile-facets__main has-submenu gradient">' . $mob . '
                        <div class="mobile-facets__details js-filter" data-index="mobile-">
                          <div class="mobile-facets__summary">
                            <div class="mobile-facets__sort">
                              <label for="SortBy-mobile">Sırala:</label>
                              <div class="select">
                                <select name="sort_by" class="select__select js-sort" id="SortBy-mobile">' . $sorts . '</select>
                                ' . CAT_CARET . '
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="mobile-facets__footer">
                          <facet-remove class="mobile-facets__clear-wrapper">
                            <a href="#" class="mobile-facets__clear underlined-link js-reset" role="button">Hamısını sil</a>
                          </facet-remove>
                          <button type="button" class="button button--primary js-apply">Tətbiq et</button>
                        </div>
                      </div>
                    </div>
                  </form>
                </details>
              </menu-drawer>

              <div class="product-count light medium-hide large-up-hide" role="status">
                <h2 class="product-count__text text-body"><span id="ProductCount" class="js-count">' . $n . ' ' . $unit . '</span></h2>
              </div>
            </div>
          </aside>

          <div id="ProductGridContainer" class="product-grid-container scroll-trigger animate--slide-in">
            <div class="collection">
              <ul id="product-grid" data-unit="' . $unit . '" class="grid product-grid grid--2-col-tablet-down grid--4-col-desktop">' . $cards . '
              </ul>
              <p class="collection-empty js-empty"' . ($n ? ' hidden' : '') . '>' . ($n ? 'Seçilmiş filtrlərə uyğun ' . $unit . ' tapılmadı. <a href="#" class="underlined-link js-reset">Filtrləri sıfırla</a>' : 'Hazırda burada ' . $unit . ' yoxdur. Tezliklə əlavə olunacaq.') . '</p>
            </div>
          </div>
        </div>
      </div>
    </div>
';
}
