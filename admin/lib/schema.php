<?php
/* Admin: idarə olunan bölmələrin təsviri (sahələr, siyahı görünüşü) */
if (!defined('ELLA_ADMIN')) { http_response_code(404); exit; }

function link_options(): array
{
    return [
        'qeydiyyat.php' => 'Qeydiyyat səhifəsi',
        'kurs-proqramlari.php' => 'Kurs proqramları',
        'salonda-praktika.php' => 'Salonda praktika',
        'mezunlarimiz.php' => 'Məzunlarımız',
        'salon.php' => 'Salon xidmətləri',
        'hekayemiz.php' => 'Bizim hekayəmiz',
        'index.php' => 'Ana səhifə',
        'index.php#kurslar' => 'Ana səhifə — kurslar bölməsi',
        '#elaqe' => 'Əlaqə (footer)',
    ];
}

function course_options(): array
{
    $o = [];
    foreach (data_load('courses', []) as $c) $o[$c['slug']] = $c['name'];
    return $o;
}

function course_name_list(): array
{
    return array_values(course_options());
}

function collections(): array
{
    static $c = null;
    if ($c !== null) return $c;

    $courseFields = function (string $kind) {
        $isP = $kind === 'practices';
        return [
            'name' => ['type' => 'text', 'label' => $isP ? 'Praktikanın adı' : 'Kursun adı', 'required' => true, 'max' => 80,
                'placeholder' => $isP ? 'Məs.: Kirpik praktikası' : 'Məs.: Kirpik kursu'],
            'short' => ['type' => 'text', 'label' => 'Qısa ad', 'max' => 40, 'placeholder' => 'Məs.: Kirpik',
                'help' => 'Filtrlərdə, footerdə və məzun kartlarında görünür. Boş qalsa, tam ad yazılır.'],
            'area' => ['type' => 'select', 'label' => 'Sahə', 'required' => true, 'options' => ELLA_AREAS,
                'help' => 'Səhifədəki "Sahə" filtrində hansı qrupa düşəcəyi.'],
            'image' => ['type' => 'image', 'label' => 'Şəkil', 'required' => true, 'help' => 'Kvadrat şəkil — tövsiyə: 600×600 px və ya daha böyük.'],
            'desc' => ['type' => 'textarea', 'label' => 'Kartda qısa təsvir', 'required' => true, 'rows' => 2, 'max' => 200,
                'help' => 'Kartın altında görünən 1 cümlə.'],
            'about' => ['type' => 'textarea', 'label' => 'Ətraflı məlumat', 'rows' => 5, 'max' => 3000,
                'help' => 'Kursa klikləyəndə açılan pəncərədə görünür. Yeni abzas üçün Enter basın.'],
            'topics' => ['type' => 'lines', 'label' => $isP ? 'Praktikada nə edəcəklər' : 'Nə öyrənəcəklər', 'rows' => 5,
                'help' => 'Hər sətrə bir maddə yazın.'],
            'who' => ['type' => 'text', 'label' => 'Kimlər üçündür', 'max' => 200, 'placeholder' => 'Məs.: Sıfırdan başlayanlar üçün.'],
            'duration' => ['type' => 'text', 'label' => 'Müddət', 'max' => 60, 'placeholder' => 'Məs.: 2 ay, həftədə 3 dərs', 'half' => true],
            'price' => ['type' => 'text', 'label' => 'Qiymət', 'max' => 60, 'placeholder' => 'Məs.: 450 AZN', 'half' => true,
                'help' => $isP ? 'Boş qalsa kartda "Mütəxəssis nəzarəti ilə" yazılır.' : 'Boş qalsa kartda "Qiymət üçün əlaqə" yazılır.'],
            'label' => ['type' => 'text', 'label' => 'Nişan (istəyə görə)', 'max' => 20, 'placeholder' => 'Məs.: Yeni', 'half' => true,
                'help' => 'Şəklin küncündə kiçik nişan kimi görünür.'],
        ];
    };

    $c = [
        'courses' => [
            'title' => 'Kurslar', 'singular' => 'kurs', 'new' => 'Yeni kurs', 'icon' => 'book',
            'desc' => 'Kurs proqramları səhifəsində, footerdə, axtarışda və qeydiyyat sorğusunda görünür.',
            'page' => 'kurs-proqramlari.php', 'folder' => 'kurslar', 'slug' => true,
            'fields' => $courseFields('courses'),
            'list' => ['image' => 'image', 'title' => 'name', 'sub' => 'desc', 'meta' => 'price'],
        ],
        'practices' => [
            'title' => 'Salonda praktika', 'singular' => 'praktika', 'new' => 'Yeni praktika', 'icon' => 'scissors',
            'desc' => 'Salonda praktika səhifəsindəki kartlar.',
            'page' => 'salonda-praktika.php', 'folder' => 'praktika', 'slug' => true,
            'fields' => $courseFields('practices'),
            'list' => ['image' => 'image', 'title' => 'name', 'sub' => 'desc', 'meta' => 'price'],
        ],
        'graduates' => [
            'title' => 'Məzunlar', 'singular' => 'məzun', 'new' => 'Yeni məzun', 'icon' => 'users',
            'desc' => 'Məzunlarımız səhifəsindəki şəkillər. Şəklə klikləyəndə məlumat pəncərəsi açılır.',
            'page' => 'mezunlarimiz.php', 'folder' => 'mezunlar',
            'fields' => [
                'name' => ['type' => 'text', 'label' => 'Adı Soyadı', 'max' => 80, 'placeholder' => 'Məs.: Aysel Məmmədova',
                    'help' => 'İstəyə görə. Boş qalsa, pəncərədə yalnız kursun adı görünür.'],
                'course' => ['type' => 'select', 'label' => 'Bitirdiyi kurs', 'required' => true, 'options' => 'course_options'],
                'image' => ['type' => 'image', 'label' => 'Şəkil', 'required' => true, 'help' => 'Şaquli şəkil — tövsiyə: 720×960 px (3:4).'],
                'about' => ['type' => 'textarea', 'label' => 'Haqqında', 'rows' => 4, 'max' => 2000],
                'topics' => ['type' => 'lines', 'label' => 'Öyrəndikləri', 'rows' => 3, 'help' => 'Hər sətrə bir maddə yazın.'],
            ],
            'list' => ['image' => 'image', 'title' => 'name', 'title_fallback' => 'Adsız məzun', 'sub' => 'course:course_options'],
        ],
        'certificates' => [
            'title' => 'Sertifikatlar', 'singular' => 'sertifikat', 'new' => 'Yeni sertifikat', 'icon' => 'award',
            'desc' => 'Saytda "Sertifikatı yoxla" bölməsində kod ilə axtarılır. Tapılanda "Verified" yazılır.',
            'folder' => 'sertifikatlar', 'unique' => 'code', 'sortable' => false, 'hideable' => false, 'newest_first' => true,
            'fields' => [
                'code' => ['type' => 'code', 'label' => 'Sertifikat kodu', 'required' => true, 'max' => 40, 'placeholder' => 'ELLA-2026-0001',
                    'help' => 'Sertifikatın üzərində yazılan kod. Kiçik/böyük hərf və boşluq fərq etmir.'],
                'name' => ['type' => 'text', 'label' => 'Adı Soyadı', 'required' => true, 'max' => 80],
                'course' => ['type' => 'text', 'label' => 'Kurs', 'required' => true, 'max' => 80, 'datalist' => 'course_name_list',
                    'help' => 'Siyahıdan seçin və ya özünüz yazın.'],
                'date' => ['type' => 'date', 'label' => 'Verilmə tarixi', 'required' => true, 'half' => true],
                'image' => ['type' => 'image', 'label' => 'Sertifikatın şəkli (istəyə görə)',
                    'help' => 'Skan və ya foto. Yükləməsəniz, sayt ad, kurs və tarixlə sertifikatı özü çəkir.'],
            ],
            'list' => ['image' => 'image', 'title' => 'name', 'sub' => 'course', 'meta' => 'date:date', 'badge' => 'code'],
        ],
        'hero' => [
            'title' => 'Ana səhifə slaydları', 'singular' => 'slayd', 'new' => 'Yeni slayd', 'icon' => 'image',
            'desc' => 'Ana səhifənin ən yuxarısındakı böyük şəkilli slaydlar.',
            'page' => 'index.php', 'folder' => 'slaydlar',
            'fields' => [
                'title' => ['type' => 'textarea', 'label' => 'Başlıq', 'required' => true, 'rows' => 2, 'max' => 120,
                    'help' => 'Yeni sətrə keçmək üçün Enter basın.'],
                'subtitle' => ['type' => 'textarea', 'label' => 'Alt mətn', 'rows' => 2, 'max' => 250],
                'button' => ['type' => 'text', 'label' => 'Düymənin yazısı', 'max' => 30, 'placeholder' => 'Məs.: qeydiyyat', 'half' => true,
                    'help' => 'Boş qalsa düymə göstərilmir.'],
                'link' => ['type' => 'select', 'label' => 'Düymə hara aparsın', 'options' => 'link_options', 'half' => true],
                'image' => ['type' => 'image', 'label' => 'Şəkil', 'required' => true, 'help' => 'Üfüqi şəkil — tövsiyə: 1625×968 px.'],
                'video' => ['type' => 'video', 'label' => 'Video (istəyə görə)', 'mp4_only' => true,
                    'help' => 'MP4 video yükləsəniz, şəklin yerində səssiz, dövri video oynayacaq (şəkil video yüklənənə qədər görünür). Qısa (10–20 saniyəlik) və yüngül video seçin.'],
                'focus' => ['type' => 'select', 'label' => 'Telefonda şəklin hansı hissəsi görünsün', 'default' => '50',
                    'options' => ['10' => 'Sol tərəf', '28' => 'Sol-orta', '50' => 'Orta', '72' => 'Sağ-orta', '90' => 'Sağ tərəf'],
                    'help' => 'Telefonda şəkil daralır — üzün/əsas hissənin göründüyü tərəfi seçin.'],
            ],
            'list' => ['image' => 'image', 'title' => 'title', 'sub' => 'subtitle'],
        ],
        'videos' => [
            'title' => 'Dərslərdən videolar', 'singular' => 'video', 'new' => 'Yeni video', 'icon' => 'play',
            'desc' => 'Ana səhifədəki "Dərslərimizdən görüntülər" bölməsi. Videolar YouTube-dan göstərilir.',
            'page' => 'index.php#reyler', 'folder' => 'videolar',
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Başlıq', 'required' => true, 'max' => 100],
                'desc' => ['type' => 'textarea', 'label' => 'Qısa təsvir', 'rows' => 2, 'max' => 250],
                'youtube' => ['type' => 'youtube', 'label' => 'YouTube linki', 'placeholder' => 'https://www.youtube.com/watch?v=...',
                    'help' => 'Videonun YouTube linkini yapışdırın. Örtük şəkli YouTube-dan avtomatik götürülür.'],
                'image' => ['type' => 'image', 'label' => 'Örtük şəkli (istəyə görə)',
                    'help' => 'Yalnız YouTube linki olmayanda görünür.'],
            ],
            'list' => ['image' => 'image', 'yt' => 'youtube', 'title' => 'title', 'sub' => 'desc'],
        ],
        'works' => [
            'title' => 'Tələbə işləri', 'singular' => 'iş', 'new' => 'Yeni iş', 'icon' => 'grid',
            'desc' => 'Ana səhifədəki "Tələbə və məzunlarımızın işləri" bölməsi (şaquli şəkillər/videolar).',
            'page' => 'index.php#icma', 'folder' => 'isler',
            'fields' => [
                'image' => ['type' => 'image', 'label' => 'Şəkil (örtük)', 'required' => true, 'help' => 'Şaquli şəkil — tövsiyə: 460×818 px (9:16).'],
                'video' => ['type' => 'video', 'label' => 'Video (istəyə görə)',
                    'help' => 'YouTube linki yazın və ya MP4 video yükləyin. Video olanda şəkildə "oynat" düyməsi görünür.'],
                'title' => ['type' => 'text', 'label' => 'Qısa təsvir (istəyə görə)', 'max' => 80, 'placeholder' => 'Məs.: Gəlin makiyajı'],
            ],
            'list' => ['image' => 'image', 'title' => 'title', 'title_fallback' => 'Tələbə işi', 'sub' => 'video'],
        ],
        'categories' => [
            'title' => 'Kateqoriya kartları', 'singular' => 'kart', 'new' => 'Yeni kart', 'icon' => 'grid',
            'desc' => 'Ana səhifənin aşağısındakı 4 böyük kvadrat şəkilli keçid (kurslar, salon, məzunlar, qeydiyyat).',
            'page' => 'index.php#shopify-section-categorize', 'folder' => 'kateqoriya',
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Başlıq', 'required' => true, 'max' => 40, 'placeholder' => 'Məs.: salon xidmətləri'],
                'link' => ['type' => 'select', 'label' => 'Hara aparsın', 'options' => 'link_options'],
                'image' => ['type' => 'image', 'label' => 'Şəkil', 'required' => true, 'help' => 'Kvadrat şəkil — tövsiyə: 960×960 px.'],
            ],
            'list' => ['image' => 'image', 'title' => 'title', 'sub' => 'link:link_options'],
        ],
        'gallery' => [
            'title' => 'Qalereya', 'singular' => 'qalereya elementi', 'new' => 'Şəkil və ya video əlavə et', 'icon' => 'image',
            'desc' => 'Saytdakı "Qalereya" səhifəsi. Şəkil yükləyin, ya da video (YouTube linki və ya MP4) əlavə edin. Yeni əlavə olunan ən başda görünür.',
            'page' => 'qalereya.php', 'folder' => 'qalereya', 'newest_first' => true, 'bulk' => true,
            'require_one' => ['image', 'video'],
            'require_one_msg' => 'Şəkil seçin və ya video əlavə edin.',
            'fields' => [
                'image' => ['type' => 'image', 'label' => 'Şəkil', 'help' => 'Video əlavə edirsinizsə, bu şəkil videonun örtüyü olur (istəyə görə). YouTube videosunda örtük avtomatik götürülür.'],
                'video' => ['type' => 'video', 'label' => 'Video (istəyə görə)', 'help' => 'YouTube linki yazın və ya MP4 video yükləyin.'],
                'title' => ['type' => 'text', 'label' => 'Qısa təsvir (istəyə görə)', 'max' => 100, 'placeholder' => 'Məs.: Vizaj kursu — buraxılış günü'],
            ],
            'list' => ['image' => 'image', 'yt' => 'video', 'title' => 'title', 'title_fallback' => 'Adsız', 'sub' => 'video'],
        ],
        'salon' => [
            'title' => 'Salon xidmətləri', 'singular' => 'xidmət', 'new' => 'Yeni xidmət', 'icon' => 'heart',
            'desc' => 'Salon səhifəsindəki xidmət bölmələri (yuxarıdakı düymələr və şəkilli slaydlar).',
            'page' => 'salon.php', 'folder' => 'salon',
            'fields' => [
                'title' => ['type' => 'text', 'label' => 'Xidmətin adı', 'required' => true, 'max' => 40, 'placeholder' => 'Məs.: Kirpik və qaş'],
                'desc' => ['type' => 'textarea', 'label' => 'Təsvir', 'required' => true, 'rows' => 3, 'max' => 300],
                'image' => ['type' => 'image', 'label' => 'Şəkil', 'required' => true, 'help' => 'Üfüqi şəkil — tövsiyə: 1152×864 px (4:3).'],
            ],
            'list' => ['image' => 'image', 'title' => 'title', 'sub' => 'desc'],
        ],
        'announcements' => [
            'title' => 'Elan zolağı', 'singular' => 'elan', 'new' => 'Yeni elan', 'icon' => 'megaphone',
            'desc' => 'Saytın ən yuxarısında növbə ilə dəyişən qısa elanlar.',
            'page' => 'index.php',
            'fields' => [
                'text' => ['type' => 'text', 'label' => 'Elanın mətni', 'required' => true, 'max' => 120,
                    'placeholder' => 'Məs.: Yeni qrup 15 sentyabrda başlayır!'],
                'link' => ['type' => 'select', 'label' => 'Klikləyəndə hara aparsın', 'options' => 'link_options', 'half' => true],
                'color' => ['type' => 'select', 'label' => 'Fon rəngi', 'half' => true, 'default' => '#2b2626',
                    'options' => ['#2b2626' => 'Tünd', '#333333' => 'Boz', '#2447c4' => 'Mavi', '#000000' => 'Qara']],
            ],
            'list' => ['title' => 'text', 'sub' => 'link:link_options', 'swatch' => 'color'],
        ],
    ];
    return $c;
}

function collection(string $key): ?array
{
    $all = collections();
    return $all[$key] ?? null;
}

function field_options($opts): array
{
    if (is_string($opts) && function_exists($opts)) return $opts();
    return (array) $opts;
}
