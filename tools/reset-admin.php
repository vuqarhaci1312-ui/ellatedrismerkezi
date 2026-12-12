<?php
/*
 * ELLA admin panelinin istifadəçi adını və şifrəsini serverdə yenidən təyin edir.
 * Yalnız SSH-dan işləyir (brauzerdən yox). Şifrəni siz özünüz yazırsınız, ekranda görünmür.
 *
 *   ssh -t ella-hosting "php ~/ella-reset-admin.php"
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

$root = $argv[1] ?? (getenv('HOME') . '/public_html');
if (!is_file($root . '/inc/bootstrap.php')) { fwrite(STDERR, "Sayt tapılmadı: $root\n"); exit(1); }
require $root . '/inc/bootstrap.php';

function ask(string $q, bool $hidden = false): string
{
    fwrite(STDOUT, $q);
    if ($hidden) @shell_exec('stty -echo 2>/dev/null');
    $v = fgets(STDIN);
    if ($hidden) { @shell_exec('stty echo 2>/dev/null'); fwrite(STDOUT, "\n"); }
    return $v === false ? '' : trim($v);
}

$old = data_load('admin', []);
$cur = (string) ($old['user'] ?? '');
$user = ask('İstifadəçi adı' . ($cur !== '' ? " [$cur]" : '') . ': ');
if ($user === '') $user = $cur;
if (!preg_match('/^[\p{L}0-9._-]{3,40}$/u', $user)) { fwrite(STDERR, "İstifadəçi adı 3-40 simvol olmalıdır (hərf, rəqəm, . _ -).\n"); exit(1); }

$p1 = ask('Yeni şifrə (ən azı 8 simvol): ', true);
if (mb_strlen($p1) < 8) { fwrite(STDERR, "Şifrə ən azı 8 simvol olmalıdır.\n"); exit(1); }
$p2 = ask('Yeni şifrəni təkrar yazın: ', true);
if ($p1 !== $p2) { fwrite(STDERR, "Şifrələr eyni deyil. Heç nə dəyişmədi.\n"); exit(1); }

$ok = data_save('admin', [
    'user' => $user,
    'hash' => password_hash($p1, PASSWORD_DEFAULT),
    'v' => (int) ($old['v'] ?? 0) + 1,
    'changed' => date('Y-m-d H:i'),
]);
@unlink(data_file('login_fails'));
fwrite(STDOUT, $ok ? "Hazırdır. İndi https://ella.az/admin ünvanında \"$user\" adı və yeni şifrə ilə daxil olun.\n" : "Yadda saxlanmadı.\n");
exit($ok ? 0 : 1);
