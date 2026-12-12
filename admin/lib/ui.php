<?php
/* Admin: səhifə şablonu, ikonlar, mesajlar və forma sahələri */
if (!defined('ELLA_ADMIN')) { http_response_code(404); exit; }

const ADMIN_ASSET_V = '3';

function icon(string $name, string $cls = 'ic'): string
{
    $p = [
        'home' => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M10 21v-6h4v6"/>',
        'inbox' => '<path d="M3 13h5l1.5 3h5L16 13h5"/><path d="M5 5h14l2 8v6H3v-6z"/>',
        'book' => '<path d="M4 4.5A1.5 1.5 0 0 1 5.5 3H20v15H5.5A1.5 1.5 0 0 0 4 19.5z"/><path d="M4 19.5A1.5 1.5 0 0 0 5.5 21H20v-3"/><path d="M8 7h8"/>',
        'scissors' => '<circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M8.1 8.1 20 20M8.1 15.9 20 4"/>',
        'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8M18 20a6.5 6.5 0 0 0-2.5-5.1"/>',
        'award' => '<circle cx="12" cy="9" r="6"/><path d="m8.5 14 -1.5 7 5-3 5 3-1.5-7"/><path d="m9.5 9 1.8 1.8L14.8 7.3"/>',
        'image' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m21 16-5-5-9 9"/>',
        'play' => '<rect x="2.5" y="5" width="19" height="14" rx="3"/><path d="m10 9 5 3-5 3z"/>',
        'grid' => '<rect x="3" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.5"/>',
        'heart' => '<path d="M12 20s-7.5-4.6-9.2-9.3C1.6 7.3 3.9 4 7.3 4c2 0 3.6 1.1 4.7 2.8C13.1 5.1 14.7 4 16.7 4c3.4 0 5.7 3.3 4.5 6.7C19.5 15.4 12 20 12 20z"/>',
        'megaphone' => '<path d="M3 10v4h4l7 4V6L7 10z"/><path d="M17.5 8.5a5 5 0 0 1 0 7"/><path d="M7 14l1.5 6h3L10 15"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/>',
        'external' => '<path d="M14 3h7v7"/><path d="M10 14 21 3"/><path d="M19 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'edit' => '<path d="M4 20h4L19 9l-4-4L4 16z"/><path d="m13.5 6.5 4 4"/>',
        'trash' => '<path d="M4 7h16"/><path d="M9 7V4h6v3"/><path d="M6 7l1 13h10l1-13"/>',
        'up' => '<path d="m6 15 6-6 6 6"/>',
        'down' => '<path d="m6 9 6 6 6-6"/>',
        'eye' => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'eyeoff' => '<path d="M3 3l18 18"/><path d="M10.6 5.1A10.6 10.6 0 0 1 12 5c6.4 0 10 7 10 7a17.6 17.6 0 0 1-3.2 4.2M6.6 6.6C3.8 8.4 2 12 2 12s3.6 7 10 7a9.8 9.8 0 0 0 5.4-1.6"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'phone' => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A17 17 0 0 1 3 5a2 2 0 0 1 2-2z"/>',
        'chat' => '<path d="M21 12a8.5 8.5 0 0 1-12.6 7.4L3 21l1.6-5.2A8.5 8.5 0 1 1 21 12z"/>',
        'download' => '<path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M5 21h14"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'back' => '<path d="m15 18-6-6 6-6"/>',
        'x' => '<path d="M6 6l12 12M18 6 6 18"/>',
    ];
    return '<svg class="' . $cls . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$name] ?? '') . '</svg>';
}

function az_ucfirst(string $s): string
{
    $f = mb_substr($s, 0, 1);
    $f = $f === 'i' ? 'İ' : mb_strtoupper($f);
    return $f . mb_substr($s, 1);
}

function admin_url(array $q = []): string
{
    return 'index.php' . ($q ? '?' . http_build_query($q) : '');
}

function redirect(array $q = [], ?array $flash = null): void
{
    if ($flash) $_SESSION['flash'] = $flash;
    header('Location: ' . admin_url($q), true, 303);
    exit;
}

function flash_html(): string
{
    if (empty($_SESSION['flash'])) return '';
    [$type, $msg] = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return '<div class="flash flash--' . e($type) . '" role="status">' . icon($type === 'ok' ? 'check' : 'x') . '<span>' . e($msg) . '</span><button type="button" class="flash__x" aria-label="Bağla">' . icon('x') . '</button></div>';
}

function new_app_count(): int
{
    return count(array_filter(data_load('applications', []), function ($a) { return ($a['status'] ?? 'new') === 'new'; }));
}

function nav_items(): array
{
    return [
        'Əsas' => [
            'dashboard' => ['Ümumi baxış', 'home'],
            'applications' => ['Müraciətlər', 'inbox'],
        ],
        'Kurslar və tələbələr' => [
            'courses' => ['Kurslar', 'book'],
            'practices' => ['Salonda praktika', 'scissors'],
            'graduates' => ['Məzunlar', 'users'],
            'certificates' => ['Sertifikatlar', 'award'],
        ],
        'Ana səhifə' => [
            'hero' => ['Slaydlar', 'image'],
            'videos' => ['Dərslərdən videolar', 'play'],
            'works' => ['Tələbə işləri', 'grid'],
            'categories' => ['Kateqoriya kartları', 'image'],
            'announcements' => ['Elan zolağı', 'megaphone'],
        ],
        'Bütün sayt' => [
            'images' => ['Saytın şəkilləri', 'image'],
        ],
        'Salon və sayt' => [
            'gallery' => ['Qalereya', 'image'],
            'salon' => ['Salon xidmətləri', 'heart'],
            'settings' => ['Əlaqə və parametrlər', 'settings'],
            'account' => ['Hesab və şifrə', 'user'],
        ],
    ];
}

function layout_start(string $title, string $active): void
{
    $newApps = new_app_count();
    ?><!doctype html>
<html lang="az">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title><?= e($title) ?> — ELLA Admin</title>
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <link rel="stylesheet" href="assets/admin.css?v=<?= ADMIN_ASSET_V ?>">
  <script src="assets/admin.js?v=<?= ADMIN_ASSET_V ?>" defer></script>
</head>
<body class="adm">
  <aside class="sb" id="sb" aria-label="Admin menyu">
    <a class="sb__brand" href="index.php"><img src="../assets/img/ella-logo-64.png" alt="" width="36" height="36"><span><b>ELLA</b> Admin</span></a>
    <nav class="sb__nav">
<?php foreach (nav_items() as $group => $links): ?>
      <div class="sb__group"><?= e($group) ?></div>
<?php foreach ($links as $key => [$label, $ic]): ?>
      <a class="sb__link<?= $key === $active ? ' is-active' : '' ?>" href="<?= e(admin_url(['p' => $key])) ?>"<?= $key === $active ? ' aria-current="page"' : '' ?>><?= icon($ic) ?><span><?= e($label) ?></span><?php if ($key === 'applications' && $newApps): ?><em class="sb__badge" title="Yeni müraciət"><?= $newApps ?></em><?php endif; ?></a>
<?php endforeach; endforeach; ?>
    </nav>
    <form class="sb__out" method="post" action="<?= e(admin_url(['p' => 'logout'])) ?>"><?= csrf_field() ?><button type="submit"><?= icon('logout') ?><span>Çıxış</span></button></form>
  </aside>
  <div class="sb-overlay" data-sb-close></div>
  <div class="main">
    <header class="top">
      <button type="button" class="top__menu" data-sb-open aria-label="Menyunu aç" aria-controls="sb"><?= icon('menu') ?></button>
      <div class="top__title"><?= e($title) ?></div>
      <a class="top__site" href="../index.php" target="_blank" rel="noopener"><?= icon('external') ?><span>Saytı aç</span></a>
    </header>
    <main class="content" id="content">
<?= flash_html() ?>
<?php
}

function layout_end(): void
{
    ?>
    </main>
  </div>
</body>
</html>
<?php
}

/* Giriş və ilk quraşdırma səhifələri üçün sadə şablon */
function auth_page_start(string $title): void
{
    ?><!doctype html>
<html lang="az">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title><?= e($title) ?> — ELLA Admin</title>
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <link rel="stylesheet" href="assets/admin.css?v=<?= ADMIN_ASSET_V ?>">
  <script src="assets/admin.js?v=<?= ADMIN_ASSET_V ?>" defer></script>
</head>
<body class="auth">
  <main class="auth__box">
    <img class="auth__logo" src="<?= e(site_img('logo', '../')) ?>" alt="ELLA Tədris Mərkəzi" width="86" height="93">
<?= flash_html() ?>
<?php
}

function auth_page_end(): void
{
    ?>
  </main>
</body>
</html>
<?php
}

/* ---------------- Forma sahələri ---------------- */

function field_html(string $key, array $f, $value, array $errors): string
{
    $id = 'f_' . $key;
    $type = $f['type'];
    $req = !empty($f['required']);
    $err = $errors[$key] ?? '';
    $label = '<label class="fl__label" for="' . $id . '">' . e($f['label']) . ($req ? ' <i class="req" aria-hidden="true">*</i>' : '') . '</label>';
    $help = !empty($f['help']) ? '<p class="fl__help">' . e($f['help']) . '</p>' : '';
    $aria = $err ? ' aria-invalid="true" aria-describedby="' . $id . '_err"' : '';
    $max = !empty($f['max']) ? ' maxlength="' . (int) $f['max'] . '"' : '';
    $ph = !empty($f['placeholder']) ? ' placeholder="' . e($f['placeholder']) . '"' : '';
    $rq = $req && !in_array($type, ['image', 'video'], true) ? ' required' : '';
    $in = '';

    switch ($type) {
        case 'textarea':
        case 'lines':
            $v = $type === 'lines' ? implode("\n", (array) $value) : (string) $value;
            $in = '<textarea id="' . $id . '" name="' . $key . '" rows="' . (int) ($f['rows'] ?? 3) . '"' . $max . $ph . $rq . $aria . '>' . e($v) . '</textarea>';
            break;
        case 'select':
            $opts = field_options($f['options']);
            $cur = (string) ($value ?? ($f['default'] ?? ''));
            $in = '<select id="' . $id . '" name="' . $key . '"' . $rq . $aria . '>';
            if ($req && !isset($opts[$cur])) $in .= '<option value="">— Seçin —</option>';
            foreach ($opts as $k => $l) $in .= '<option value="' . e($k) . '"' . ((string) $k === $cur ? ' selected' : '') . '>' . e($l) . '</option>';
            if (!$req && $cur !== '' && !isset($opts[$cur])) $in .= '<option value="' . e($cur) . '" selected>' . e($cur) . '</option>';
            $in .= '</select>';
            break;
        case 'date':
            $v = (string) ($value ?: date('Y-m-d'));
            $in = '<input id="' . $id . '" name="' . $key . '" type="date" value="' . e($v) . '"' . $rq . $aria . '>';
            break;
        case 'code':
            $in = '<div class="fl__row"><input id="' . $id . '" name="' . $key . '" type="text" value="' . e((string) $value) . '" autocapitalize="characters" spellcheck="false" class="mono"' . $max . $ph . $rq . $aria . '>'
                . (empty($value) ? '<button type="button" class="btn btn--ghost" data-fill="#' . $id . '" data-value="' . e(next_cert_code()) . '">Avtomatik kod</button>' : '') . '</div>';
            break;
        case 'youtube':
            $yt = youtube_id((string) $value);
            $in = '<input id="' . $id . '" name="' . $key . '" type="url" value="' . e((string) $value) . '" data-yt-input inputmode="url"' . $ph . $aria . '>'
                . '<div class="yt-prev" data-yt-preview' . ($yt === '' ? ' hidden' : '') . '>' . ($yt !== '' ? '<img src="https://img.youtube.com/vi/' . e($yt) . '/mqdefault.jpg" alt="">' : '') . '</div>';
            break;
        case 'image':
            $v = (string) $value;
            $in = '<div class="up" data-upload>'
                . '<div class="up__prev"' . ($v === '' ? ' hidden' : '') . '><img src="' . e($v !== '' ? media_url($v, '../') : '') . '" alt=""></div>'
                . '<label class="up__btn btn btn--ghost">' . icon('image') . '<span>' . ($v === '' ? 'Şəkil seçin' : 'Şəkli dəyişin') . '</span>'
                . '<input type="file" id="' . $id . '" name="' . $key . '" accept="image/jpeg,image/png,image/webp,image/gif"' . $aria . '></label>'
                . '<span class="up__name" data-upload-name></span>';
            if (!$req && $v !== '') $in .= '<label class="chk"><input type="checkbox" name="' . $key . '__remove" value="1"> Şəkli sil</label>';
            $in .= '</div>';
            break;
        case 'video':
            $v = (string) $value;
            $isFile = is_local_media($v);
            $mp4 = !empty($f['mp4_only']);
            $in = ($mp4 ? '' : '<input id="' . $id . '" name="' . $key . '" type="url" inputmode="url" placeholder="YouTube linki: https://www.youtube.com/..." value="' . e($isFile ? '' : $v) . '"' . $aria . '>')
                . '<div class="up up--video">' . ($mp4 ? '' : '<span class="or">və ya</span>')
                . '<label class="up__btn btn btn--ghost">' . icon('play') . '<span>MP4 video yükləyin</span>'
                . '<input type="file" name="' . $key . '__file" accept="video/mp4,video/webm"></label><span class="up__name" data-upload-name></span></div>';
            if ($isFile) $in .= '<p class="fl__cur">Hazırkı video: <a href="' . e(media_url($v, '../')) . '" target="_blank" rel="noopener">' . e(basename($v)) . '</a> <label class="chk"><input type="checkbox" name="' . $key . '__remove" value="1"> Videonu sil</label></p>';
            $limit = server_upload_limit();
            if ($limit) $help .= '<p class="fl__help">Server ən çox ' . e(mb_label($limit)) . ' fayl qəbul edir.' . ($mp4 ? '' : ' Böyük videolar üçün YouTube linki daha rahatdır.') . '</p>';
            break;
        default:
            $dl = '';
            if (!empty($f['datalist'])) {
                $dl = '<datalist id="' . $id . '_dl">';
                foreach (field_options($f['datalist']) as $o) $dl .= '<option value="' . e($o) . '">';
                $dl .= '</datalist>';
            }
            $in = '<input id="' . $id . '" name="' . $key . '" type="' . ($type === 'email' ? 'email' : ($type === 'url' ? 'url' : 'text')) . '" value="' . e((string) $value) . '"'
                . ($dl ? ' list="' . $id . '_dl" autocomplete="off"' : '') . $max . $ph . $rq . $aria . '>' . $dl;
    }
    $errHtml = $err ? '<p class="fl__err" id="' . $id . '_err">' . e($err) . '</p>' : '';
    return '<div class="fl' . (!empty($f['half']) ? ' fl--half' : '') . ($err ? ' has-err' : '') . '">' . $label . $in . $errHtml . $help . '</div>';
}

function next_cert_code(): string
{
    $year = date('Y');
    $max = 0;
    foreach (data_load('certificates', []) as $c) {
        if (preg_match('/^ELLA-' . $year . '-(\d+)$/i', (string) ($c['code'] ?? ''), $m)) $max = max($max, (int) $m[1]);
    }
    return sprintf('ELLA-%s-%04d', $year, $max + 1);
}

/* Formadan gələn mətn dəyərini təmizlə */
function post_text(string $key, int $max = 5000): string
{
    $v = $_POST[$key] ?? '';
    if (!is_string($v)) return '';
    $v = str_replace(["\r\n", "\r"], "\n", $v);
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v);
    $v = trim((string) $v);
    return mb_substr($v, 0, $max);
}
