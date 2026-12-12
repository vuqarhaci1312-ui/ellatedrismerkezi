<?php
/* Saytın sabit şəkilləri: loqo, menyu, bölmə şəkilləri — dəyiş / standarta qaytar */
if (!defined('ELLA_ADMIN')) { http_response_code(404); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $key = (string) ($_POST['key'] ?? '');
    $do = (string) ($_POST['do'] ?? '');
    $slot = site_image_slot($key);
    if (!$slot) redirect(['p' => 'images'], ['err', 'Belə şəkil yeri yoxdur.']);
    $back = ['p' => 'images', 'm' => $key];
    $cur = (string) (data_load('images', [])[$key] ?? '');

    if ($do === 'upload') {
        if (!file_was_sent('file')) redirect($back, ['err', 'Şəkil seçilməyib.']);
        try {
            $path = store_upload('file', 'sayt', 'image');
        } catch (RuntimeException $ex) {
            redirect($back, ['err', '"' . $slot[0] . '": ' . $ex->getMessage()]);
        }
        data_update('images', function ($all) use ($key, $path) { $all[$key] = $path; return $all; });
        if ($cur !== '') delete_upload($cur);
        redirect($back, ['ok', '"' . $slot[0] . '" şəkli dəyişdirildi.']);
    }
    if ($do === 'reset') {
        data_update('images', function ($all) use ($key) { unset($all[$key]); return $all; });
        if ($cur !== '') delete_upload($cur);
        redirect($back, ['ok', '"' . $slot[0] . '" standart şəklə qaytarıldı.']);
    }
    redirect(['p' => 'images']);
}

$over = data_load('images', []);
$moved = is_string($_GET['m'] ?? null) ? $_GET['m'] : '';
layout_start('Saytın şəkilləri', 'images');
?>
      <div class="pagehead">
        <p class="pagehead__desc">Saytdakı loqo, menyu və bölmə şəkilləri. "Şəkli dəyiş" düyməsini basıb yeni şəkil seçin — dərhal saytda görünəcək. İstədiyiniz vaxt "Standarta qaytar" ilə əvvəlki şəklə qayıda bilərsiniz.</p>
      </div>
      <p class="muted small">Slaydlar, kurslar, məzunlar, qalereya, videolar və digər siyahılar öz bölmələrindən idarə olunur (sol menyu).</p>
<?php foreach (site_image_groups() as $gTitle => $g): ?>
      <section class="imgs card">
        <div class="imgs__head">
          <h2 class="imgs__title"><?= e($gTitle) ?></h2>
          <a class="btn btn--ghost btn--sm" href="../<?= e($g['page']) ?>" target="_blank" rel="noopener"><?= icon('external') ?><span>Saytda bax</span></a>
        </div>
        <ul class="imgs__grid">
<?php foreach ($g['slots'] as $key => [$label, $default, $hint]):
    $isOver = !empty($over[$key]) && is_local_media((string) $over[$key]);
?>
          <li class="imgs__item<?= $moved === $key ? ' is-moved' : '' ?>" id="img-<?= e($key) ?>">
            <a class="imgs__thumb<?= $key === 'logo_footer' ? ' imgs__thumb--dark' : '' ?>" href="<?= e(site_img($key, '../')) ?>" target="_blank" rel="noopener" title="Böyük bax"><img src="<?= e(site_img($key, '../')) ?>" alt="" loading="lazy"></a>
            <div class="imgs__body">
              <b class="imgs__label"><?= e($label) ?></b>
              <span class="muted small"><?= $isOver ? 'Dəyişdirilib' : 'Standart şəkil' ?><?= $hint !== '' ? ' · ' . e($hint) : '' ?></span>
              <div class="imgs__actions">
                <form method="post" enctype="multipart/form-data">
                  <?= csrf_field() ?><input type="hidden" name="do" value="upload"><input type="hidden" name="key" value="<?= e($key) ?>">
                  <label class="btn btn--primary btn--sm"><?= icon('image') ?><span>Şəkli dəyiş</span><input type="file" name="file" accept="image/jpeg,image/png,image/webp,image/gif" data-autosubmit hidden></label>
                </form>
<?php if ($isOver): ?>
                <form method="post" data-confirm="Standart şəklə qaytarılsın? Yüklədiyiniz şəkil silinəcək.">
                  <?= csrf_field() ?><input type="hidden" name="do" value="reset"><input type="hidden" name="key" value="<?= e($key) ?>">
                  <button class="btn btn--ghost btn--sm">Standarta qaytar</button>
                </form>
<?php endif; ?>
              </div>
            </div>
          </li>
<?php endforeach; ?>
        </ul>
      </section>
<?php endforeach;
layout_end();
