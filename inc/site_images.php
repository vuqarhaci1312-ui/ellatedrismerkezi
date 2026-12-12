<?php
/*
 * Saytın sabit şəkilləri (loqo, menyu, bölmə şəkilləri və s.).
 * Hər yerin standart şəkli burada yazılıb; admin paneldəki "Saytın şəkilləri"
 * bölməsindən dəyişdirilən şəkil data/images.json.php faylında saxlanır.
 */

function site_image_groups(): array
{
    return [
        'Ümumi (bütün səhifələr)' => [
            'page' => 'index.php',
            'slots' => [
                'logo' => ['Loqo — yuxarı menyu', 'assets/img/ella-logo.png', 'Şəffaf fonlu PNG, təxminən kvadrat.'],
                'logo_footer' => ['Loqo — saytın aşağısı (footer)', 'assets/img/ella-logo-footer.png', 'Qara fonda görünür: ağ rəngli, şəffaf fonlu PNG.'],
                'favicon' => ['Brauzer nişanı (favicon)', 'assets/img/favicon.png', 'Kvadrat PNG — tövsiyə: 512×512 px.'],
                'menu_1' => ['"Kurslar" menyusu — Bütün kurslar', 'assets/img/menu-1.svg', 'Kiçik kvadrat şəkil və ya ikon.'],
                'menu_2' => ['"Kurslar" menyusu — Kosmetologiya', 'assets/img/menu-2.svg', 'Kiçik kvadrat şəkil və ya ikon.'],
                'menu_3' => ['"Kurslar" menyusu — Lazer', 'assets/img/menu-3.svg', 'Kiçik kvadrat şəkil və ya ikon.'],
                'menu_4' => ['"Kurslar" menyusu — Vizaj', 'assets/img/menu-4.svg', 'Kiçik kvadrat şəkil və ya ikon.'],
            ],
        ],
        'Ana səhifə — dairəvi ikonlar (slaydların altında)' => [
            'page' => 'index.php',
            'slots' => [
                'icon_kosmetologiya' => ['Kosmetologiya', 'assets/img/icon-2.webp', 'Kvadrat — tövsiyə: 300×300 px.'],
                'icon_lazer' => ['Lazer', 'assets/img/icon-3.webp', 'Kvadrat — tövsiyə: 300×300 px.'],
                'icon_dirnaq' => ['Dırnaq', 'assets/img/icon-4.webp', 'Kvadrat — tövsiyə: 300×300 px.'],
                'icon_vizaj' => ['Vizaj', 'assets/img/icon-5.webp', 'Kvadrat — tövsiyə: 300×300 px.'],
                'icon_sac' => ['Saç', 'assets/img/icon-6.webp', 'Kvadrat — tövsiyə: 300×300 px.'],
                'icon_colorstika' => ['Colorstika', 'assets/img/icon-7.webp', 'Kvadrat — tövsiyə: 300×300 px.'],
                'icon_qas' => ['Qaş-permanent', 'assets/img/icon-8.webp', 'Kvadrat — tövsiyə: 300×300 px.'],
                'icon_salon' => ['Salon', 'assets/img/icon-9.webp', 'Kvadrat — tövsiyə: 300×300 px.'],
                'icon_praktika' => ['Praktika', 'assets/img/icon-10.webp', 'Kvadrat — tövsiyə: 300×300 px.'],
            ],
        ],
        'Ana səhifə — "Estetika və dəri: peşəkar kurslar"' => [
            'page' => 'index.php#kurslar',
            'slots' => [
                'trend_banner' => ['Sol böyük şəkil', 'assets/img/trend-fixed.webp', 'Şaquli şəkil.'],
                'course_1' => ['Kosmetologiya kursu — şəkil', 'assets/img/course-1.webp', ''],
                'course_1_hover' => ['Kosmetologiya kursu — üzərinə gələndə', 'assets/img/course-1-hover.webp', 'Kompüterdə siçan şəklin üzərinə gələndə görünür.'],
                'course_2' => ['Lazer kursu — şəkil', 'assets/img/course-2.webp', ''],
                'course_2_hover' => ['Lazer kursu — üzərinə gələndə', 'assets/img/course-2-hover.webp', 'Kompüterdə siçan şəklin üzərinə gələndə görünür.'],
                'course_3' => ['Qaş-permanent kursu — şəkil', 'assets/img/course-3.webp', ''],
                'course_3_hover' => ['Qaş-permanent kursu — üzərinə gələndə', 'assets/img/course-3-hover.webp', 'Kompüterdə siçan şəklin üzərinə gələndə görünür.'],
            ],
        ],
        'Ana səhifə — "Bütün təlimlərimiz"' => [
            'page' => 'index.php#proqramlar',
            'slots' => [
                'program_banner' => ['Sol böyük şəkil', 'assets/img/program-banner.webp', 'Şaquli şəkil.'],
                'program_dirnaq' => ['Dırnaq kursu', 'assets/img/program-dirnaq.webp', ''],
                'program_vizaj' => ['Vizaj kursu', 'assets/img/program-vizaj.webp', ''],
                'program_sac' => ['Saç kursu', 'assets/img/program-sac.webp', ''],
                'program_colorstika' => ['Colorstika kursu', 'assets/img/program-colorstika.webp', ''],
                'program_salon' => ['Salon xidmətləri', 'assets/img/program-salon.webp', ''],
            ],
        ],
        'Bizim hekayəmiz' => [
            'page' => 'hekayemiz.php',
            'slots' => [
                'story_slide_1' => ['Yuxarı slayd — 1-ci şəkil', 'assets/img/kurs-1.jpg', ''],
                'story_slide_2' => ['Yuxarı slayd — 2-ci şəkil', 'assets/img/kurs-4.jpg', ''],
                'story_slide_3' => ['Yuxarı slayd — 3-cü şəkil', 'assets/img/kurs-3.jpg', ''],
                'story_slide_4' => ['Yuxarı slayd — 4-cü şəkil', 'assets/img/kurs-5.jpg', ''],
                'story_area_1' => ['İstiqamətlər — Kosmetologiya və lazer (fon)', 'assets/img/bs-area-1.jpg', 'Böyük üfüqi şəkil.'],
                'story_area_2' => ['İstiqamətlər — Vizaj və qaş-permanent (fon)', 'assets/img/bs-area-2.jpg', 'Böyük üfüqi şəkil.'],
                'story_area_3' => ['İstiqamətlər — Dırnaq dizaynı (fon)', 'assets/img/bs-area-3.jpg', 'Böyük üfüqi şəkil.'],
                'story_area_4' => ['İstiqamətlər — Saç və colorstika (fon)', 'assets/img/bs-area-4.jpg', 'Böyük üfüqi şəkil.'],
                'story_wide' => ['Geniş şəkil (salon interyeri)', 'assets/img/bs-wide.jpg', 'Çox geniş üfüqi şəkil.'],
                'story_tech_1' => ['"Tədris metodumuz" şəkli', 'assets/img/bs-tech-1.jpg', ''],
                'story_tech_2' => ['"Gigiyena və təhlükəsizlik" şəkli', 'assets/img/bs-tech-2.jpg', ''],
                'story_people_1' => ['"Bizim baxışımız" — 1-ci portret', 'assets/img/bs-people-1.jpg', ''],
                'story_people_2' => ['"Bizim baxışımız" — 2-ci portret', 'assets/img/bs-people-2.jpg', ''],
                'story_people_3' => ['"Bizim baxışımız" — 3-cü portret', 'assets/img/bs-people-3.jpg', ''],
            ],
        ],
        'Salon xidmətləri səhifəsi' => [
            'page' => 'salon.php',
            'slots' => [
                'salon_w1' => ['"Peşəkar ustalar" ikonu', 'assets/img/salon-w1.svg', 'Şəffaf fonlu kvadrat şəkil.'],
                'salon_w2' => ['"Keyfiyyətli məhsullar" ikonu', 'assets/img/salon-w2.svg', 'Şəffaf fonlu kvadrat şəkil.'],
                'salon_w3' => ['"Steril və təhlükəsiz" ikonu', 'assets/img/salon-w3.svg', 'Şəffaf fonlu kvadrat şəkil.'],
                'salon_model' => ['"Niyə ELLA Salon?" şəkli', 'assets/img/salon-model.jpg', ''],
                'salon_comm_1' => ['Aşağı bölmə — 1-ci şəkil', 'assets/img/community-1.jpg', ''],
                'salon_comm_2' => ['Aşağı bölmə — 2-ci şəkil', 'assets/img/community-2.jpg', ''],
                'salon_comm_3' => ['Aşağı bölmə — 3-cü şəkil', 'assets/img/community-3.jpg', ''],
                'salon_comm_4' => ['Aşağı bölmə — 4-cü şəkil', 'assets/img/community-5.jpg', ''],
            ],
        ],
    ];
}

function site_image_slot(string $key): ?array
{
    static $flat = null;
    if ($flat === null) {
        $flat = [];
        foreach (site_image_groups() as $g) foreach ($g['slots'] as $k => $s) $flat[$k] = $s;
    }
    return $flat[$key] ?? null;
}

/* Şəklin saytdakı ünvanı: admin paneldən dəyişdirilibsə o, yoxsa standart */
function site_img(string $key, string $prefix = ''): string
{
    static $over = null;
    if ($over === null) $over = data_load('images', []);
    $p = (string) ($over[$key] ?? '');
    if ($p === '' || !is_local_media($p)) {
        $slot = site_image_slot($key);
        $p = $slot ? $slot[1] : '';
    }
    return media_url($p, $prefix);
}
