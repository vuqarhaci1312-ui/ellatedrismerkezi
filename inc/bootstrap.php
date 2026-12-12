<?php
/* ELLA — sayt və admin panel üçün ümumi funksiyalar (PHP 7.4+) */

if (defined('ELLA_ROOT')) return;
define('ELLA_ROOT', dirname(__DIR__));
define('ELLA_DATA', ELLA_ROOT . '/data');
define('ELLA_UPLOADS', ELLA_ROOT . '/uploads');
define('ELLA_GUARD', "<?php http_response_code(404); exit; ?>\n");

mb_internal_encoding('UTF-8');
date_default_timezone_set('Asia/Baku');

/* Kurs sahələri (filtr üçün) */
const ELLA_AREAS = [
    'estetika' => 'Estetika və dəri',
    'makiyaj'  => 'Makiyaj və saç',
    'dirnaq'   => 'Dırnaq',
];

function e($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/* Çox sətirli mətni <br> ilə çıxar */
function e_lines($s, string $br = '<br>'): string
{
    $lines = preg_split('/\r?\n/', trim((string) $s));
    return implode($br, array_map('e', $lines));
}

/* ---------------- Məlumat faylları (data/*.json.php) ---------------- */

function data_file(string $name): string
{
    if (!preg_match('/^[a-z_]+$/', $name)) throw new InvalidArgumentException('Bad data name');
    return ELLA_DATA . '/' . $name . '.json.php';
}

function data_load(string $name, $default = [])
{
    $f = data_file($name);
    if (!is_file($f)) return $default;
    $raw = (string) file_get_contents($f);
    if (strncmp($raw, '<?php', 5) === 0) {
        $nl = strpos($raw, "\n");
        $raw = $nl === false ? '' : substr($raw, $nl + 1);
    }
    $v = json_decode($raw, true);
    return is_array($v) ? $v : $default;
}

function data_save(string $name, $value): bool
{
    if (!is_dir(ELLA_DATA)) @mkdir(ELLA_DATA, 0755, true);
    $f = data_file($name);
    $json = json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) return false;
    $tmp = $f . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (file_put_contents($tmp, ELLA_GUARD . $json, LOCK_EX) === false) return false;
    if (!@rename($tmp, $f)) {
        $ok = file_put_contents($f, ELLA_GUARD . $json, LOCK_EX) !== false;
        @unlink($tmp);
        return $ok;
    }
    return true;
}

/* Kilidlə oxu-dəyiş-yaz (eyni anda iki sorğu bir-birini silməsin) */
function data_update(string $name, callable $fn, $default = [])
{
    if (!is_dir(ELLA_DATA)) @mkdir(ELLA_DATA, 0755, true);
    $lock = fopen(ELLA_DATA . '/.lock', 'c');
    if ($lock) flock($lock, LOCK_EX);
    try {
        $value = $fn(data_load($name, $default));
        data_save($name, $value);
        return $value;
    } finally {
        if ($lock) { flock($lock, LOCK_UN); fclose($lock); }
    }
}

/* Saytda görünən (gizlədilməmiş) siyahı elementləri */
function items(string $name): array
{
    return array_values(array_filter(data_load($name, []), function ($it) {
        return empty($it['hidden']);
    }));
}

function settings(): array
{
    static $s = null;
    if ($s === null) $s = data_load('settings', []);
    return $s;
}

function setting(string $key, string $default = ''): string
{
    $s = settings();
    return isset($s[$key]) && $s[$key] !== '' ? (string) $s[$key] : $default;
}

function new_id(): string
{
    return bin2hex(random_bytes(6));
}

/* ---------------- Köməkçilər ---------------- */

function slugify(string $s): string
{
    $map = ['ə' => 'e', 'Ə' => 'e', 'ı' => 'i', 'I' => 'i', 'İ' => 'i', 'ö' => 'o', 'Ö' => 'o', 'ü' => 'u', 'Ü' => 'u',
        'ç' => 'c', 'Ç' => 'c', 'ş' => 's', 'Ş' => 's', 'ğ' => 'g', 'Ğ' => 'g'];
    $s = strtr($s, $map);
    $s = strtolower($s);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim((string) $s, '-');
}

function digits(string $s): string
{
    return (string) preg_replace('/\D+/', '', $s);
}

function tel_href(string $phone): string
{
    $d = digits($phone);
    return $d === '' ? '' : 'tel:+' . ltrim($d, '+');
}

function wa_href(string $num, string $text = ''): string
{
    $d = digits($num);
    if ($d === '') return '';
    return 'https://wa.me/' . $d . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}

function youtube_id(string $s): string
{
    $s = trim($s);
    if ($s === '') return '';
    if (preg_match('~^[A-Za-z0-9_-]{11}$~', $s)) return $s;
    if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/))([A-Za-z0-9_-]{11})~', $s, $m)) return $m[1];
    return '';
}

function is_local_media(string $path): bool
{
    return (bool) preg_match('~^(assets|uploads)/[A-Za-z0-9_./-]+$~', $path) && strpos($path, '..') === false;
}

/* Google Maps linkindən footer xəritəsi üçün embed ünvanı (açar tələb etmir) */
function map_embed_url(string $link, string $address = ''): string
{
    if ($link === '') return '';
    $ll = null;
    if (preg_match('~!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)~', $link, $m)) $ll = [$m[1], $m[2]];
    elseif (preg_match('~@(-?\d+\.\d+),(-?\d+\.\d+)~', $link, $m)) $ll = [$m[1], $m[2]];
    elseif (preg_match('~[?&](?:q|query|ll)=(-?\d+\.\d+),\s*(-?\d+\.\d+)~', urldecode($link), $m)) $ll = [$m[1], $m[2]];
    if ($ll) $q = round((float) $ll[0], 6) . ',' . round((float) $ll[1], 6);
    elseif ($address !== '') $q = $address;
    else return '';
    return 'https://maps.google.com/maps?q=' . rawurlencode($q) . '&z=17&hl=az&output=embed';
}

/* Sayt kökündən nisbi yolu verilən prefikslə qaytar (admin üçün "../") */
function media_url(string $path, string $prefix = ''): string
{
    if ($path === '') return '';
    if (preg_match('~^https?://~i', $path)) return $path;
    return $prefix . ltrim($path, '/');
}

/* Sayt linki: daxili səhifələr, #anker və ya http(s) */
function safe_link(string $link, string $fallback = '#'): string
{
    $link = trim($link);
    if ($link === '') return $fallback;
    if (preg_match('~^(https?://|mailto:|tel:|#)~i', $link)) return $link;
    if (preg_match('~^[a-z0-9-]+\.php([?#][^\s"\'<>]*)?$~i', $link)) return $link;
    return $fallback;
}

function fmt_date(string $ymd): string
{
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $ymd, $m)) return $m[3] . '.' . $m[2] . '.' . $m[1];
    return $ymd;
}

function course_by_slug(string $slug, string $kind = 'courses'): ?array
{
    foreach (data_load($kind, []) as $c) if (($c['slug'] ?? '') === $slug) return $c;
    return null;
}

function client_ip(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

/* Sadə sorğu limiti (IP üzrə): $max cəhd / $window saniyə */
function rate_limited(string $bucket, int $max, int $window): bool
{
    $key = $bucket . ':' . hash('sha256', client_ip());
    $now = time();
    $limited = false;
    data_update('ratelimit', function ($all) use ($key, $now, $max, $window, &$limited) {
        foreach ($all as $k => $times) {
            $w = $k === $key ? $window : 86400;
            $all[$k] = array_values(array_filter((array) $times, function ($t) use ($now, $w) { return $t > $now - $w; }));
            if (!$all[$k]) unset($all[$k]);
        }
        $hits = $all[$key] ?? [];
        if (count($hits) >= $max) { $limited = true; return $all; }
        $hits[] = $now;
        $all[$key] = $hits;
        return $all;
    });
    return $limited;
}

require __DIR__ . '/site_images.php';
