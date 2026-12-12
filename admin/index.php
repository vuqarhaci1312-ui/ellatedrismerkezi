<?php
/* ELLA Tədris Mərkəzi — admin panel (sayt.az/admin) */
define('ELLA_ADMIN', true);
require dirname(__DIR__) . '/inc/bootstrap.php';
require __DIR__ . '/lib/auth.php';
require __DIR__ . '/lib/upload.php';
require __DIR__ . '/lib/schema.php';
require __DIR__ . '/lib/ui.php';

ini_set('display_errors', '0');
admin_headers();
admin_session_start();

$p = is_string($_GET['p'] ?? null) ? $_GET['p'] : 'dashboard';

/* 1) Hələ hesab yoxdursa — ilk quraşdırma */
if (!admin_exists()) {
    require __DIR__ . '/pages/setup.php';
    exit;
}

/* 2) Çıxış */
if ($p === 'logout') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) admin_sign_out();
    header('Location: index.php', true, 303);
    exit;
}

/* 3) Daxil olmayıbsa — giriş səhifəsi */
if (!admin_user()) {
    require __DIR__ . '/pages/login.php';
    exit;
}

/* 4) Bütün POST sorğuları CSRF ilə qorunur */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post_too_large()) {
        redirect($_GET, ['err', 'Göndərilən fayl çox böyükdür. Server ən çox ' . mb_label(server_upload_limit()) . ' qəbul edir.']);
    }
    if (!csrf_ok()) redirect($_GET, ['err', 'Səhifənin vaxtı keçib. Səhifəni yeniləyib yenidən cəhd edin.']);
}

switch ($p) {
    case 'dashboard':
        require __DIR__ . '/pages/dashboard.php';
        break;
    case 'applications':
        require __DIR__ . '/pages/applications.php';
        break;
    case 'settings':
        require __DIR__ . '/pages/settings.php';
        break;
    case 'account':
        require __DIR__ . '/pages/account.php';
        break;
    case 'images':
        require __DIR__ . '/pages/images.php';
        break;
    default:
        $col = collection($p);
        if (!$col) redirect([], ['err', 'Belə bölmə yoxdur.']);
        require __DIR__ . '/pages/collection.php';
}
