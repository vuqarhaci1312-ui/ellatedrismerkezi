<?php
/* Ana səhifə, məzunlar və salon səhifələrinin admin paneldən idarə olunan hissələri */

const YT_PLAY = '<svg aria-hidden="true" focusable="false" height="100%" version="1.1" viewBox="0 0 68 48" width="100%"><path class="ytp-large-play-button-bg" d="M66.52,7.74c-0.78-2.93-2.49-5.41-5.42-6.19C55.79,.13,34,0,34,0S12.21,.13,6.9,1.55 C3.97,2.33,2.27,4.81,1.48,7.74C0.06,13.05,0,24,0,24s0.06,10.95,1.48,16.26c0.78,2.93,2.49,5.41,5.42,6.19 C12.21,47.87,34,48,34,48s21.79-0.13,27.1-1.55c2.93-0.78,4.64-3.26,5.42-6.19C67.94,34.95,68,24,68,24S67.94,13.05,66.52,7.74z" fill="#f00"></path><path class="ytp-play" d="M 45,24 27,14 27,34" fill="#fff"></path></svg>';

/* ---------- Ana səhifə: hero slaydları ---------- */
function render_hero(): void
{
    foreach (items('hero') as $h) {
        $img = e(media_url($h['image'] ?? ''));
        $alt = e(str_replace("\n", ' ', $h['title'] ?? ''));
        $focus = (int) ($h['focus'] ?? 50);
        $btn = trim((string) ($h['button'] ?? ''));
        $vid = (string) ($h['video'] ?? '');
        $pos = 'object-position:' . max(0, min(100, $focus)) . '% center';
        if ($vid !== '' && is_local_media($vid)) {
            $v = e(media_url($vid));
            $media = '<video src="' . $v . '" poster="' . $img . '" class="desktop_device hero-video" autoplay muted loop playsinline preload="metadata" aria-label="' . $alt . '"></video>
                <video src="' . $v . '" poster="' . $img . '" class="mobile_device hero-video" autoplay muted loop playsinline preload="metadata" aria-label="' . $alt . '" style="' . $pos . '"></video>';
        } else {
            $media = '<img src="' . $img . '" class="desktop_device" alt="' . $alt . '">
                <img src="' . $img . '" class="mobile_device" alt="' . $alt . '" style="' . $pos . '">';
        }
        echo '
            <div class="swiper-slide">
              <div class="txt-con">
                <div class="tit">' . e_lines($h['title'] ?? '') . '</div>
                <p class="sub_tit">' . e_lines($h['subtitle'] ?? '', '<br class="desktop_device"> ') . '</p>'
            . ($btn !== '' ? '
                <p class="go_link"><a href="' . e(safe_link($h['link'] ?? '', 'qeydiyyat.php')) . '" class="video_link">' . e($btn) . '</a></p>' : '') . '
              </div>
              <div class="right-side">
                ' . $media . '
              </div>
            </div>';
    }
}

/* ---------- Ana səhifə: kateqoriya kartları ---------- */
function render_categories(): void
{
    foreach (items('categories') as $c) {
        echo '
          <div>
            <div class="tit">' . e($c['title'] ?? '') . '</div>
            <div class="img"><a href="' . e(safe_link($c['link'] ?? '', 'index.php')) . '"><img src="' . e(media_url($c['image'] ?? '')) . '" alt="' . e($c['title'] ?? '') . '" loading="lazy"></a></div>
          </div>';
    }
}

/* ---------- Ana səhifə: tanıtım videosu ---------- */
function render_intro_video(): void
{
    $v = setting('intro_video');
    $yt = youtube_id($v);
    if ($yt !== '') {
        echo '<iframe src="https://www.youtube-nocookie.com/embed/' . e($yt) . '?rel=0" title="ELLA Tədris Mərkəzi tanıtım videosu" allow="accelerometer; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen loading="lazy" style="position:absolute;inset:0;display:block;width:100%;height:100%;border:0;"></iframe>';
        return;
    }
    $src = is_local_media($v) ? '<source src="' . e($v) . '" type="video/mp4">' : '';
    echo '<video controls playsinline preload="metadata" poster="assets/img/video-poster.svg" aria-label="ELLA Tədris Mərkəzi tanıtım videosu" style="position:absolute;inset:0;display:block;width:100%;height:100%;object-fit:contain;">' . $src . '</video>';
}

/* ---------- Ana səhifə: tələbə işləri ---------- */
function render_works(): void
{
    foreach (items('works') as $w) {
        $video = trim((string) ($w['video'] ?? ''));
        $yt = youtube_id($video);
        $attr = $yt !== '' ? ' data-yt="' . e($yt) . '"' : (is_local_media($video) ? ' data-video="' . e($video) . '"' : '');
        $btn = $attr !== '' ? '<button type="button" class="play-btn" aria-label="Videonu oynat"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.5v15l12.5-7.5z"/></svg></button>' : '';
        echo '
              <div class="swiper-slide"' . $attr . '><img src="' . e(media_url($w['image'] ?? '')) . '" alt="' . e($w['title'] ?? '') . '" loading="lazy">' . $btn . '</div>';
    }
}

/* ---------- Ana səhifə: dərslərdən görüntülər (YouTube) ---------- */
function render_videos(): void
{
    foreach (items('videos') as $v) {
        $yt = youtube_id((string) ($v['youtube'] ?? ''));
        $thumb = e(media_url($v['image'] ?? ''));
        echo '
                  <div class="swiper-slide">
                    <div class="txt_go_link"><a href="kurs-proqramlari.php"><img src="assets/img/ella-logo-64.png" alt="">ELLA Tədris Mərkəzi</a></div>
                    <div class="ytube vplayer" data-v="' . e($yt) . '" data-thumb="' . $thumb . '">' . ($yt !== '' ? '<button type="button" class="plybtn" aria-label="Videonu oynat">' . YT_PLAY . '</button>' : '') . '</div>
                    <div class="txt_con"><div class="txt_desc"><a href="kurs-proqramlari.php"><div class="ytube_tit">' . e($v['title'] ?? '') . '</div><div class="ytube_desc">' . e($v['desc'] ?? '') . '</div></a></div></div>
                  </div>';
    }
}

/* ---------- Məzunlar ---------- */
function render_graduates(): void
{
    $grads = items('graduates');
    $courses = data_load('courses', []);
    $bySlug = [];
    foreach ($courses as $c) $bySlug[$c['slug']] = $c;
    $used = [];
    foreach ($grads as $g) $used[$g['course'] ?? ''] = true;

    echo '
          <div class="grad-tabs" role="group" aria-label="Kursa görə süz">
            <button type="button" class="grad-tab is-active" aria-pressed="true" data-filter="all">Hamısı</button>';
    foreach ($courses as $c) {
        if (!empty($c['hidden']) && empty($used[$c['slug']])) continue;
        echo '
            <button type="button" class="grad-tab" aria-pressed="false" data-filter="' . e($c['slug']) . '">' . e($c['short'] ?: $c['name']) . '</button>';
    }
    echo '
          </div>
          <ul class="grad-grid">';
    foreach ($grads as $g) {
        $c = $bySlug[$g['course'] ?? ''] ?? null;
        $short = $c ? ($c['short'] ?: $c['name']) : 'ELLA';
        $topics = '';
        foreach ((array) ($g['topics'] ?? []) as $t) if (trim($t) !== '') $topics .= '<li>' . e($t) . '</li>';
        $about = '';
        foreach (preg_split('/\r?\n/', trim((string) ($g['about'] ?? ''))) as $p) if (trim($p) !== '') $about .= '<p>' . e($p) . '</p>';
        $alt = trim((string) ($g['name'] ?? '')) !== '' ? $g['name'] . ' — ' . $short . ' məzunu' : $short . ' kursunun məzunu';
        echo '
            <li class="grad-card" data-area="' . e($g['course'] ?? '') . '">
              <button type="button" class="grad-card__btn" aria-haspopup="dialog">
                <img src="' . e(media_url($g['image'] ?? '')) . '" alt="' . e($alt) . '" loading="lazy" width="720" height="960">
                <span class="grad-card__label"><b>' . e($short) . '</b>məzunu</span>
              </button>
              <template class="grad-card__info" data-name="' . e($g['name'] ?? '') . '" data-course="' . e($short) . '" data-course-id="' . e($g['course'] ?? '') . '">'
            . $about . ($topics ? '<ul>' . $topics . '</ul>' : '') . '</template>
            </li>';
    }
    echo '
          </ul>
          <p class="grad-empty"' . ($grads ? ' hidden' : '') . '>Bu kurs üzrə məzun şəkilləri tezliklə əlavə olunacaq.</p>';
}

/* ---------- Salon xidmətləri ---------- */
function render_salon_tabs(): void
{
    foreach (items('salon') as $i => $s) {
        echo '
                <button type="button" class="apply_tab_btn' . ($i === 0 ? ' is-active' : '') . '" data-index="' . $i . '">' . e($s['title'] ?? '') . '</button>';
    }
}

function render_salon_slides(): void
{
    foreach (items('salon') as $s) {
        $img = e(media_url($s['image'] ?? ''));
        $alt = e(($s['title'] ?? '') . ' xidməti');
        echo '
               <div class="swiper-slide">
                   <div class="apply_txt">
                          <div class="a_tit">' . e($s['title'] ?? '') . '</div>
                          <div class="a_desc line">' . e($s['desc'] ?? '') . '</div>
                   </div>
                   <div class="apply_img desktop_device"><img src="' . $img . '" alt="' . $alt . '"></div>
                   <div class="apply_img mobile_device"><img src="' . $img . '" alt="' . $alt . '"></div>
               </div>';
    }
}

function salon_contact_links(): void
{
    $wa = wa_href(setting('whatsapp'), 'Salam! ELLA salonunda xidmət üçün vaxt təyin etmək istəyirəm.');
    $tel = tel_href(setting('phone'));
    echo '<a href="' . e($wa !== '' ? $wa : '#elaqe') . '"' . ($wa !== '' ? ' target="_blank" rel="noopener"' : '') . '><img src="assets/img/salon-badge-wa.svg" alt="WhatsApp ilə yazın"></a>
            <a href="' . e($tel !== '' ? $tel : '#elaqe') . '"><img src="assets/img/salon-badge-tel.svg" alt="Telefonla zəng edin"></a>';
}

/* ---------- Qalereya səhifəsi ---------- */
function render_gallery(): void
{
    $list = items('gallery');
    $hasImg = $hasVid = false;
    foreach ($list as $g) { if ((string) ($g['video'] ?? '') !== '') $hasVid = true; else $hasImg = true; }
    if (!$list) {
        echo '
          <p class="gal-empty">Qalereya tezliklə yenilənəcək.</p>';
        return;
    }
    if ($hasImg && $hasVid) {
        echo '
          <div class="grad-tabs" role="group" aria-label="Növə görə süz">
            <button type="button" class="grad-tab is-active" aria-pressed="true" data-filter="all">Hamısı</button>
            <button type="button" class="grad-tab" aria-pressed="false" data-filter="image">Şəkillər</button>
            <button type="button" class="grad-tab" aria-pressed="false" data-filter="video">Videolar</button>
          </div>';
    }
    echo '
          <ul class="gal-grid">';
    foreach ($list as $g) {
        $img = (string) ($g['image'] ?? '');
        $vid = (string) ($g['video'] ?? '');
        $title = trim((string) ($g['title'] ?? ''));
        $yt = $vid !== '' ? youtube_id($vid) : '';
        $local = $vid !== '' && $yt === '' && is_local_media($vid);
        if ($vid !== '' && $yt === '' && !$local) $vid = '';
        $type = $vid !== '' ? 'video' : 'image';
        if ($type === 'image' && $img === '') continue;
        $attrs = ' data-type="' . $type . '"';
        if ($yt !== '') $attrs .= ' data-yt="' . e($yt) . '"';
        elseif ($local) $attrs .= ' data-video="' . e(media_url($vid)) . '"';
        if ($img !== '') $attrs .= ' data-full="' . e(media_url($img)) . '"';
        $alt = $title !== '' ? $title : ($type === 'video' ? 'ELLA Tədris Mərkəzi — video' : 'ELLA Tədris Mərkəzi — şəkil');
        if ($img !== '') $thumb = '<img src="' . e(media_url($img)) . '" alt="' . e($alt) . '" loading="lazy">';
        elseif ($yt !== '') $thumb = '<img src="https://img.youtube.com/vi/' . e($yt) . '/hqdefault.jpg" alt="' . e($alt) . '" loading="lazy">';
        else $thumb = '<video src="' . e(media_url($vid)) . '#t=0.1" muted playsinline preload="metadata" aria-hidden="true"></video>';
        echo '
            <li class="gal-item"' . $attrs . ' data-title="' . e($title) . '">
              <button type="button" class="gal-item__btn" aria-haspopup="dialog" aria-label="' . e(($type === 'video' ? 'Videonu oynat: ' : 'Şəkli böyüt: ') . $alt) . '">
                ' . $thumb . ($type === 'video' ? '
                <span class="gal-item__play" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>' : '') . ($title !== '' ? '
                <span class="gal-item__cap">' . e($title) . '</span>' : '') . '
              </button>
            </li>';
    }
    echo '
          </ul>';
}
