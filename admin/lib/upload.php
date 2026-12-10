<?php
/* Admin: şəkil və video yükləmə (yoxlama ilə) */
if (!defined('ELLA_ADMIN')) { http_response_code(404); exit; }

const IMG_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
const VIDEO_TYPES = ['video/mp4' => 'mp4', 'video/webm' => 'webm', 'video/quicktime' => 'mp4'];
const IMG_MAX = 8 * 1024 * 1024;
const VIDEO_MAX = 200 * 1024 * 1024;

function ini_bytes(string $v): int
{
    $v = trim($v);
    if ($v === '') return 0;
    $n = (int) $v;
    switch (strtolower(substr($v, -1))) {
        case 'g': $n *= 1024;
        case 'm': $n *= 1024;
        case 'k': $n *= 1024;
    }
    return $n;
}

/* Serverin icazə verdiyi maksimum yükləmə ölçüsü (bayt) */
function server_upload_limit(): int
{
    $a = ini_bytes((string) ini_get('upload_max_filesize'));
    $b = ini_bytes((string) ini_get('post_max_size'));
    $vals = array_filter([$a, $b]);
    return $vals ? min($vals) : 0;
}

function mb_label(int $bytes): string
{
    return rtrim(rtrim(number_format($bytes / 1048576, 1, '.', ''), '0'), '.') . ' MB';
}

function file_was_sent(string $field): bool
{
    return isset($_FILES[$field]) && is_array($_FILES[$field]) && ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
}

/**
 * Yüklənmiş faylı yoxlayıb uploads/<qovluq>/ içinə yazır.
 * Uğurda nisbi yolu (uploads/...) qaytarır, xətada istisna atır.
 */
function store_upload(string $field, string $folder, string $kind = 'image'): string
{
    $f = $_FILES[$field];
    $err = (int) ($f['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
        throw new RuntimeException('Fayl çox böyükdür. Server ən çox ' . mb_label(server_upload_limit()) . ' qəbul edir.');
    }
    if ($err !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
        throw new RuntimeException('Fayl yüklənmədi. Yenidən cəhd edin.');
    }
    $types = $kind === 'video' ? VIDEO_TYPES : IMG_TYPES;
    $max = $kind === 'video' ? VIDEO_MAX : IMG_MAX;
    if ((int) $f['size'] > $max) throw new RuntimeException('Fayl çox böyükdür (ən çox ' . mb_label($max) . ').');

    $mime = '';
    if (function_exists('finfo_open')) {
        $fi = finfo_open(FILEINFO_MIME_TYPE);
        $mime = (string) finfo_file($fi, $f['tmp_name']);
        finfo_close($fi);
    }
    if ($kind === 'image') {
        $info = @getimagesize($f['tmp_name']);
        if (!$info || empty($info['mime'])) throw new RuntimeException('Bu fayl şəkil deyil. JPG, PNG və ya WEBP seçin.');
        $mime = $info['mime'];
    }
    if (!isset($types[$mime])) {
        throw new RuntimeException($kind === 'video' ? 'Yalnız MP4 və ya WEBM video yükləmək olar.' : 'Yalnız JPG, PNG, WEBP və ya GIF şəkil yükləmək olar.');
    }
    $dir = ELLA_UPLOADS . '/' . $folder;
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) throw new RuntimeException('uploads qovluğuna yazmaq olmur. Hostinqdə qovluğun icazələrini yoxlayın.');
    $name = date('Ymd') . '-' . bin2hex(random_bytes(6)) . '.' . $types[$mime];
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) throw new RuntimeException('Faylı yadda saxlamaq olmadı.');
    @chmod($dir . '/' . $name, 0644);
    return 'uploads/' . $folder . '/' . $name;
}

/* Yalnız uploads/ içindəki köhnə faylı silir (assets/ toxunulmur) */
function delete_upload(string $path): void
{
    if (!preg_match('~^uploads/[a-z_]+/[A-Za-z0-9._-]+$~', $path)) return;
    $full = ELLA_ROOT . '/' . $path;
    if (is_file($full)) @unlink($full);
}
