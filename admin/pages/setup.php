<?php
/* İlk quraşdırma: admin hesabı hələ yoxdursa istifadəçi adı və şifrə yaradılır */
if (!defined('ELLA_ADMIN')) { http_response_code(404); exit; }

$errors = [];
$user = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $errors['form'] = 'Səhifənin vaxtı keçib. Yenidən cəhd edin.';
    } else {
        $user = post_text('user', 40);
        $pass = (string) ($_POST['pass'] ?? '');
        $pass2 = (string) ($_POST['pass2'] ?? '');
        if (!preg_match('/^[A-Za-z0-9._-]{3,40}$/', $user)) $errors['user'] = 'İstifadəçi adı 3–40 simvol olmalıdır: latın hərfləri, rəqəm, nöqtə, tire.';
        if (mb_strlen($pass) < 8) $errors['pass'] = 'Şifrə ən azı 8 simvol olmalıdır.';
        elseif ($pass !== $pass2) $errors['pass2'] = 'Şifrələr eyni deyil.';
        if (!$errors) {
            if (admin_exists()) redirect(); /* başqası artıq yaradıbsa */
            if (!admin_set_account($user, $pass)) {
                $errors['form'] = 'Hesabı yadda saxlamaq olmadı: "data" qovluğuna yazmaq icazəsi yoxdur.';
            } else {
                admin_sign_in($user);
                redirect([], ['ok', 'Hesab yaradıldı. Admin panelə xoş gəldiniz!']);
            }
        }
    }
}

$writable = is_dir(ELLA_DATA) ? is_writable(ELLA_DATA) : is_writable(ELLA_ROOT);
auth_page_start('İlk quraşdırma');
?>
    <h1 class="auth__title">Admin hesabını yaradın</h1>
    <p class="auth__sub">Bu, bir dəfəlik addımdır. Yaratdığınız istifadəçi adı və şifrə ilə sonra admin panelə daxil olacaqsınız.</p>
<?php if (!$writable): ?>
    <div class="flash flash--err"><?= icon('x') ?><span>Serverdə "data" qovluğuna yazmaq icazəsi yoxdur. Hostinq panelində qovluğa yazma icazəsi verin (755).</span></div>
<?php endif; if (!empty($errors['form'])): ?>
    <div class="flash flash--err"><?= icon('x') ?><span><?= e($errors['form']) ?></span></div>
<?php endif; ?>
    <form method="post" class="auth__form" novalidate>
      <?= csrf_field() ?>
      <div class="fl<?= isset($errors['user']) ? ' has-err' : '' ?>">
        <label class="fl__label" for="user">İstifadəçi adı</label>
        <input id="user" name="user" type="text" value="<?= e($user) ?>" autocomplete="username" autocapitalize="none" spellcheck="false" required>
        <?php if (isset($errors['user'])): ?><p class="fl__err"><?= e($errors['user']) ?></p><?php endif; ?>
      </div>
      <div class="fl<?= isset($errors['pass']) ? ' has-err' : '' ?>">
        <label class="fl__label" for="pass">Şifrə</label>
        <div class="pw"><input id="pass" name="pass" type="password" autocomplete="new-password" minlength="8" required><button type="button" class="pw__eye" data-pw aria-label="Şifrəni göstər"><?= icon('eye') ?></button></div>
        <?php if (isset($errors['pass'])): ?><p class="fl__err"><?= e($errors['pass']) ?></p><?php endif; ?>
        <p class="fl__help">Ən azı 8 simvol. Hərf və rəqəm qarışığı tövsiyə olunur.</p>
      </div>
      <div class="fl<?= isset($errors['pass2']) ? ' has-err' : '' ?>">
        <label class="fl__label" for="pass2">Şifrəni təkrar yazın</label>
        <input id="pass2" name="pass2" type="password" autocomplete="new-password" required>
        <?php if (isset($errors['pass2'])): ?><p class="fl__err"><?= e($errors['pass2']) ?></p><?php endif; ?>
      </div>
      <button type="submit" class="btn btn--primary btn--block">Hesabı yarat və daxil ol</button>
    </form>
<?php
auth_page_end();
