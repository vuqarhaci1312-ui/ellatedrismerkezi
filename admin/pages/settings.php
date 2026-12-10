<?php
/* Əlaqə məlumatları, sosial şəbəkələr, tanıtım videosu və footer mətni */
if (!defined('ELLA_ADMIN')) { http_response_code(404); exit; }

$groups = [
    'Əlaqə' => [
        'desc' => 'Footerdə, salon səhifəsində və qeydiyyat sorğusunun sonunda görünür. Boş qalan sahə saytda göstərilmir.',
        'fields' => [
            'phone' => ['type' => 'text', 'label' => 'Telefon', 'max' => 30, 'placeholder' => '+994 50 123 45 67', 'half' => true],
            'whatsapp' => ['type' => 'text', 'label' => 'WhatsApp nömrəsi', 'max' => 30, 'placeholder' => '+994 50 123 45 67', 'half' => true,
                'help' => 'Qeydiyyat sorğusu bitəndə "WhatsApp ilə göndər" düyməsi bu nömrəyə yazır.'],
            'email' => ['type' => 'email', 'label' => 'E-poçt', 'max' => 100, 'placeholder' => 'info@ella.az', 'half' => true],
            'hours' => ['type' => 'text', 'label' => 'İş saatları', 'max' => 80, 'placeholder' => 'Hər gün 10:00–20:00', 'half' => true],
            'address' => ['type' => 'text', 'label' => 'Ünvan', 'max' => 150, 'placeholder' => 'Bakı şəhəri, ... küçəsi 12'],
            'map' => ['type' => 'url', 'label' => 'Google Maps linki', 'max' => 2000, 'placeholder' => 'https://maps.google.com/...',
                'help' => 'Google Maps-də ünvanınızı açıb linkini bura yapışdırın — saytın aşağısında xəritə avtomatik görünəcək. Boş qoysanız, xəritə göstərilmir.'],
        ],
    ],
    'Sosial şəbəkələr' => [
        'desc' => 'Footerdə ikon kimi görünür. Yalnız doldurulanlar göstərilir.',
        'fields' => [
            'instagram' => ['type' => 'url', 'label' => 'Instagram', 'max' => 300, 'placeholder' => 'https://instagram.com/...', 'half' => true],
            'tiktok' => ['type' => 'url', 'label' => 'TikTok', 'max' => 300, 'placeholder' => 'https://tiktok.com/@...', 'half' => true],
            'facebook' => ['type' => 'url', 'label' => 'Facebook', 'max' => 300, 'placeholder' => 'https://facebook.com/...', 'half' => true],
            'youtube' => ['type' => 'url', 'label' => 'YouTube kanalı', 'max' => 300, 'placeholder' => 'https://youtube.com/@...', 'half' => true],
        ],
    ],
    'Ana səhifə videosu' => [
        'desc' => 'Ana səhifədəki "ELLA-da bir gün" bölməsindəki böyük video.',
        'fields' => [
            'intro_video' => ['type' => 'video', 'label' => 'Tanıtım videosu'],
        ],
    ],
    'Footer' => [
        'desc' => 'Saytın ən aşağısında, loqonun altında görünən mətn və rəqəmlər.',
        'fields' => [
            'about' => ['type' => 'textarea', 'label' => 'Haqqımızda qısa mətn', 'rows' => 3, 'max' => 500],
            'stat_year' => ['type' => 'text', 'label' => 'Rəqəm 1 — "ildən salon"', 'max' => 10, 'placeholder' => '2020', 'third' => true],
            'stat_years' => ['type' => 'text', 'label' => 'Rəqəm 2 — "tədris"', 'max' => 10, 'placeholder' => '3 il', 'third' => true],
            'stat_grads' => ['type' => 'text', 'label' => 'Rəqəm 3 — "məzun"', 'max' => 10, 'placeholder' => '1000+', 'third' => true],
        ],
    ],
];

$settings = data_load('settings', []);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new = $settings;
    foreach ($groups as $g) {
        foreach ($g['fields'] as $key => $f) {
            if ($f['type'] === 'video') continue;
            $v = post_text($key, (int) ($f['max'] ?? 500));
            if ($v !== '' && $f['type'] === 'email' && !filter_var($v, FILTER_VALIDATE_EMAIL)) $errors[$key] = 'E-poçt ünvanı düzgün deyil.';
            if ($v !== '' && $f['type'] === 'url') {
                if (!preg_match('~^https?://~i', $v)) $v = 'https://' . $v;
                if (!filter_var($v, FILTER_VALIDATE_URL)) $errors[$key] = 'Link düzgün deyil.';
            }
            if ($v !== '' && in_array($key, ['phone', 'whatsapp'], true) && strlen(digits($v)) < 7) $errors[$key] = 'Nömrə düzgün deyil.';
            $new[$key] = $v;
        }
    }
    /* Tanıtım videosu: YouTube linki və ya MP4 */
    $cur = (string) ($settings['intro_video'] ?? '');
    $link = post_text('intro_video', 300);
    $del = [];
    if (!empty($_POST['intro_video__remove'])) { $del[] = $cur; $cur = ''; }
    if ($link !== '') {
        if (youtube_id($link) === '') $errors['intro_video'] = 'Bu YouTube linki tanınmadı.';
        else { if (is_local_media($cur)) $del[] = $cur; $cur = $link; }
    } elseif (!is_local_media($cur)) {
        $cur = '';
    }
    if (!$errors && file_was_sent('intro_video__file')) {
        try {
            $path = store_upload('intro_video__file', 'video', 'video');
            if (is_local_media($cur)) $del[] = $cur;
            $cur = $path;
        } catch (RuntimeException $ex) {
            $errors['intro_video'] = $ex->getMessage();
        }
    }
    $new['intro_video'] = $cur;

    if ($errors) {
        $_SESSION['form'] = ['item' => $new, 'errors' => $errors];
        redirect(['p' => 'settings'], ['err', 'Yadda saxlanmadı — qırmızı ilə göstərilən sahələri düzəldin.']);
    }
    foreach ($del as $d) delete_upload($d);
    data_save('settings', $new);
    redirect(['p' => 'settings'], ['ok', 'Parametrlər yadda saxlanıldı.']);
}

if (!empty($_SESSION['form'])) {
    $settings = array_merge($settings, $_SESSION['form']['item']);
    $errors = $_SESSION['form']['errors'];
    unset($_SESSION['form']);
}

layout_start('Əlaqə və parametrlər', 'settings');
?>
      <form method="post" enctype="multipart/form-data" class="settings" data-dirty-guard>
        <?= csrf_field() ?>
<?php foreach ($groups as $title => $g): ?>
        <section class="card form">
          <h2 class="form__title"><?= e($title) ?></h2>
          <p class="muted"><?= e($g['desc']) ?></p>
          <div class="form__grid">
<?php foreach ($g['fields'] as $key => $f) {
    $html = field_html($key, $f, $settings[$key] ?? '', $errors);
    if (!empty($f['third'])) $html = str_replace('<div class="fl', '<div class="fl fl--third', $html);
    echo $html;
} ?>
          </div>
        </section>
<?php endforeach; ?>
        <div class="form__bar form__bar--sticky">
          <button type="submit" class="btn btn--primary"><?= icon('check') ?><span>Yadda saxla</span></button>
        </div>
      </form>
<?php
layout_end();
