<?php
/* Admin panelə giriş */
if (!defined('ELLA_ADMIN')) { http_response_code(404); exit; }

$error = '';
$user = '';
$locked = login_locked_for();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = post_text('user', 40);
    $pass = (string) ($_POST['pass'] ?? '');
    if (!csrf_ok()) {
        $error = 'Səhifənin vaxtı keçib. Yenidən cəhd edin.';
    } elseif ($locked) {
        $error = '';
    } else {
        $acc = admin_account();
        $ok = hash_equals((string) $acc['user'], $user) & password_verify($pass, (string) $acc['hash']);
        if ($ok) {
            login_clear();
            if (password_needs_rehash($acc['hash'], PASSWORD_DEFAULT)) {
                $acc['hash'] = password_hash($pass, PASSWORD_DEFAULT);
                data_save('admin', $acc);
            }
            admin_sign_in($user);
            redirect([]);
        }
        login_fail();
        $locked = login_locked_for();
        $error = 'İstifadəçi adı və ya şifrə yanlışdır.';
    }
}

auth_page_start('Giriş');
?>
    <h1 class="auth__title">Admin panelə giriş</h1>
    <p class="auth__sub">ELLA Tədris Mərkəzi saytının idarəetmə paneli</p>
<?php if ($locked): ?>
    <div class="flash flash--err"><?= icon('x') ?><span>Çox sayda yanlış cəhd edildi. Təhlükəsizlik üçün giriş <?= (int) $locked ?> dəqiqəlik bağlandı.</span></div>
<?php elseif ($error): ?>
    <div class="flash flash--err" role="alert"><?= icon('x') ?><span><?= e($error) ?></span></div>
<?php endif; ?>
    <form method="post" class="auth__form">
      <?= csrf_field() ?>
      <div class="fl">
        <label class="fl__label" for="user">İstifadəçi adı</label>
        <input id="user" name="user" type="text" value="<?= e($user) ?>" autocomplete="username" autocapitalize="none" spellcheck="false" required <?= $user === '' ? 'autofocus' : '' ?>>
      </div>
      <div class="fl">
        <label class="fl__label" for="pass">Şifrə</label>
        <div class="pw"><input id="pass" name="pass" type="password" autocomplete="current-password" required <?= $user !== '' ? 'autofocus' : '' ?>><button type="button" class="pw__eye" data-pw aria-label="Şifrəni göstər"><?= icon('eye') ?></button></div>
      </div>
      <button type="submit" class="btn btn--primary btn--block"<?= $locked ? ' disabled' : '' ?>>Daxil ol</button>
    </form>
    <a class="auth__back" href="../index.php"><?= icon('back') ?> Sayta qayıt</a>
<?php
auth_page_end();
