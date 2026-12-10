<?php
/* Admin: giriş, sessiya, CSRF və giriş cəhdlərinin limiti */
if (!defined('ELLA_ADMIN')) { http_response_code(404); exit; }

const LOGIN_MAX_FAILS = 5;      /* ardıcıl səhv cəhd */
const LOGIN_LOCK_SECONDS = 900; /* 15 dəqiqə bloklama */
const SESSION_IDLE = 4 * 3600;  /* 4 saat fəaliyyətsizlikdən sonra çıxış */

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443);
}

function admin_headers(): void
{
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https://img.youtube.com; style-src 'self' 'unsafe-inline'; script-src 'self'; frame-src https://www.youtube-nocookie.com; media-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'self'");
}

function admin_session_start(): void
{
    $path = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/admin/index.php'), '/\\') . '/';
    session_name('ella_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $path,
        'secure' => is_https(),
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_start();
    if (!empty($_SESSION['admin']) && (time() - (int) ($_SESSION['last'] ?? 0)) > SESSION_IDLE) {
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['flash'] = ['warn', 'Uzun müddət fəaliyyət olmadığı üçün sistemdən çıxdınız. Yenidən daxil olun.'];
    }
    $_SESSION['last'] = time();
}

function admin_account(): array
{
    return data_load('admin', []);
}

function admin_exists(): bool
{
    $a = admin_account();
    return !empty($a['user']) && !empty($a['hash']);
}

function admin_user(): ?string
{
    if (empty($_SESSION['admin'])) return null;
    $a = admin_account();
    if (($a['user'] ?? null) !== $_SESSION['admin'] || (int) ($a['v'] ?? 1) !== (int) ($_SESSION['v'] ?? 0)) return null;
    return $_SESSION['admin'];
}

function admin_set_account(string $user, string $password): bool
{
    $old = admin_account();
    return data_save('admin', [
        'user' => $user,
        'hash' => password_hash($password, PASSWORD_DEFAULT),
        'v' => (int) ($old['v'] ?? 0) + 1,
        'changed' => date('Y-m-d H:i'),
    ]);
}

function admin_sign_in(string $user): void
{
    session_regenerate_id(true);
    $_SESSION['admin'] = $user;
    $_SESSION['v'] = (int) (admin_account()['v'] ?? 1);
    $_SESSION['last'] = time();
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function admin_sign_out(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => $p['path'], 'secure' => $p['secure'], 'httponly' => true, 'samesite' => 'Strict']);
    }
    session_destroy();
}

/* ---------- Giriş cəhdlərinin limiti ---------- */
function login_key(): string
{
    return hash('sha256', client_ip());
}

function login_locked_for(): int
{
    $all = data_load('login_fails', []);
    $times = array_filter((array) ($all[login_key()] ?? []), function ($t) { return $t > time() - LOGIN_LOCK_SECONDS; });
    if (count($times) < LOGIN_MAX_FAILS) return 0;
    return max(1, (int) ceil((min($times) + LOGIN_LOCK_SECONDS - time()) / 60));
}

function login_fail(): void
{
    $key = login_key();
    data_update('login_fails', function ($all) use ($key) {
        foreach ($all as $k => $t) {
            $all[$k] = array_values(array_filter((array) $t, function ($x) { return $x > time() - LOGIN_LOCK_SECONDS; }));
            if (!$all[$k]) unset($all[$k]);
        }
        $all[$key][] = time();
        return $all;
    });
}

function login_clear(): void
{
    $key = login_key();
    data_update('login_fails', function ($all) use ($key) { unset($all[$key]); return $all; });
}

/* ---------- CSRF ---------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_ok(): bool
{
    return is_string($_POST['_csrf'] ?? null) && hash_equals(csrf_token(), $_POST['_csrf']);
}

/* POST çox böyük olanda PHP $_POST-u boşaldır — istifadəçiyə aydın xəbər verək */
function post_too_large(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && empty($_POST) && empty($_FILES)
        && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0;
}
