<?php
/* Hesab: istifadəçi adı və şifrəni dəyişmək */
if (!defined('ELLA_ADMIN')) { http_response_code(404); exit; }

$acc = admin_account();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = post_text('user', 40);
    $cur = (string) ($_POST['current'] ?? '');
    $pass = (string) ($_POST['pass'] ?? '');
    $pass2 = (string) ($_POST['pass2'] ?? '');

    if (!password_verify($cur, (string) $acc['hash'])) $errors['current'] = 'Hazırkı şifrə yanlışdır.';
    if (!preg_match('/^[A-Za-z0-9._-]{3,40}$/', $user)) $errors['user'] = 'İstifadəçi adı 3–40 simvol olmalıdır: latın hərfləri, rəqəm, nöqtə, tire.';
    if ($pass !== '' && mb_strlen($pass) < 8) $errors['pass'] = 'Yeni şifrə ən azı 8 simvol olmalıdır.';
    elseif ($pass !== $pass2) $errors['pass2'] = 'Yeni şifrələr eyni deyil.';
    if ($user === $acc['user'] && $pass === '' && !$errors) $errors['user'] = 'Heç nə dəyişməyib.';

    if ($errors) {
        $_SESSION['form'] = ['user' => $user, 'errors' => $errors];
        redirect(['p' => 'account'], ['err', 'Dəyişiklik edilmədi — qırmızı ilə göstərilən sahələrə baxın.']);
    }
    admin_set_account($user, $pass !== '' ? $pass : $cur);
    admin_sign_in($user);
    redirect(['p' => 'account'], ['ok', 'Hesab yeniləndi. Digər cihazlardakı girişlər bağlandı.']);
}

$formUser = $acc['user'];
if (!empty($_SESSION['form'])) {
    $formUser = $_SESSION['form']['user'];
    $errors = $_SESSION['form']['errors'];
    unset($_SESSION['form']);
}
$err = function ($k) use ($errors) { return isset($errors[$k]) ? '<p class="fl__err">' . e($errors[$k]) . '</p>' : ''; };

layout_start('Hesab və şifrə', 'account');
?>
      <form method="post" class="card form narrow" data-dirty-guard>
        <?= csrf_field() ?>
        <h2 class="form__title">Giriş məlumatları</h2>
        <p class="muted">Şifrəni dəyişmək istəmirsinizsə, "Yeni şifrə" sahələrini boş saxlayın.<?php if (!empty($acc['changed'])): ?> Son dəyişiklik: <?= e(fmt_date(substr($acc['changed'], 0, 10))) ?>.<?php endif; ?></p>
        <div class="fl<?= isset($errors['user']) ? ' has-err' : '' ?>">
          <label class="fl__label" for="user">İstifadəçi adı</label>
          <input id="user" name="user" type="text" value="<?= e($formUser) ?>" autocomplete="username" autocapitalize="none" spellcheck="false" required>
          <?= $err('user') ?>
        </div>
        <div class="fl<?= isset($errors['pass']) ? ' has-err' : '' ?>">
          <label class="fl__label" for="pass">Yeni şifrə</label>
          <div class="pw"><input id="pass" name="pass" type="password" autocomplete="new-password" minlength="8"><button type="button" class="pw__eye" data-pw aria-label="Şifrəni göstər"><?= icon('eye') ?></button></div>
          <?= $err('pass') ?>
          <p class="fl__help">Ən azı 8 simvol.</p>
        </div>
        <div class="fl<?= isset($errors['pass2']) ? ' has-err' : '' ?>">
          <label class="fl__label" for="pass2">Yeni şifrəni təkrar yazın</label>
          <input id="pass2" name="pass2" type="password" autocomplete="new-password">
          <?= $err('pass2') ?>
        </div>
        <div class="fl<?= isset($errors['current']) ? ' has-err' : '' ?>">
          <label class="fl__label" for="current">Hazırkı şifrə <i class="req">*</i></label>
          <input id="current" name="current" type="password" autocomplete="current-password" required>
          <?= $err('current') ?>
          <p class="fl__help">Dəyişikliyi təsdiqləmək üçün.</p>
        </div>
        <div class="form__bar">
          <button type="submit" class="btn btn--primary"><?= icon('check') ?><span>Yadda saxla</span></button>
        </div>
      </form>
<?php
layout_end();
