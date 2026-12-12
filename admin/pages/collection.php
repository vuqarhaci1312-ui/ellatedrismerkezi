<?php
/* Ümumi bölmə: siyahı + əlavə et / düzəlt / sil / sırala / gizlət */
if (!defined('ELLA_ADMIN')) { http_response_code(404); exit; }

/** @var array $col */
/** @var string $p */
$fields = $col['fields'];
$sortable = $col['sortable'] ?? true;
$hideable = $col['hideable'] ?? true;
$list = data_load($p, []);

/* Sertifikat kodlarını müqayisə üçün: boşluq/tire/nöqtə fərq etmir */
function code_key(string $s): string
{
    return mb_strtoupper((string) preg_replace('/[\s\x{2010}-\x{2015}._-]+/u', '', $s));
}

function find_index(array $list, string $id): int
{
    foreach ($list as $i => $it) if (($it['id'] ?? '') === $id) return $i;
    return -1;
}

/* Formadan elementi yığ və yoxla. Yüklənmiş faylları yalnız hər şey düzgün olanda saxla. */
function build_item(array $col, string $p, array $old, array $list, array &$errors): array
{
    $item = $old;
    foreach ($col['fields'] as $key => $f) {
        $type = $f['type'];
        $label = $f['label'];
        if (in_array($type, ['image', 'video'], true)) continue;
        if ($type === 'lines') {
            $lines = array_values(array_filter(array_map('trim', explode("\n", post_text($key, 5000))), 'strlen'));
            $item[$key] = array_slice($lines, 0, 30);
            if (!empty($f['required']) && !$lines) $errors[$key] = '"' . $label . '" boş ola bilməz.';
            continue;
        }
        $v = post_text($key, (int) ($f['max'] ?? 5000));
        if ($type === 'select') {
            $opts = field_options($f['options']);
            if ($v !== '' && !isset($opts[$v])) $v = (string) ($old[$key] ?? '');
        } elseif ($type === 'date') {
            if ($v !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) { $errors[$key] = 'Tarix düzgün deyil.'; }
        } elseif ($type === 'code') {
            $v = mb_strtoupper((string) preg_replace('/\s+/u', '', $v));
            if ($v !== '' && !preg_match('/^[A-Z0-9ƏÖÜÇŞĞİI._\/-]+$/u', $v)) $errors[$key] = 'Kodda yalnız hərf, rəqəm və tire ola bilər.';
        } elseif ($type === 'youtube') {
            if ($v !== '' && youtube_id($v) === '') $errors[$key] = 'Bu YouTube linki tanınmadı. Videonun linkini brauzerdən kopyalayın.';
        } elseif ($type === 'email') {
            if ($v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) $errors[$key] = 'E-poçt ünvanı düzgün deyil.';
        }
        if (!empty($f['required']) && $v === '' && !isset($errors[$key])) $errors[$key] = '"' . $label . '" boş ola bilməz.';
        $item[$key] = $v;
    }

    if (!empty($col['unique'])) {
        $u = $col['unique'];
        foreach ($list as $it) {
            if (($it['id'] ?? '') !== ($old['id'] ?? null) && code_key((string) ($it[$u] ?? '')) === code_key((string) $item[$u]) && $item[$u] !== '') {
                $errors[$u] = 'Bu kod artıq başqa sertifikatda istifadə olunub.';
            }
        }
    }

    /* Şəkil və videolar */
    $newFiles = [];
    $toDelete = [];
    foreach ($col['fields'] as $key => $f) {
        if ($f['type'] === 'image') {
            $cur = (string) ($old[$key] ?? '');
            if (!empty($_POST[$key . '__remove']) && empty($f['required'])) { $toDelete[] = $cur; $cur = ''; }
            if (!$errors && file_was_sent($key)) {
                try {
                    $path = store_upload($key, $col['folder'] ?? $p, 'image');
                    $newFiles[] = $path;
                    if ($cur !== '') $toDelete[] = $cur;
                    $cur = $path;
                } catch (RuntimeException $ex) {
                    $errors[$key] = $ex->getMessage();
                }
            }
            if (!empty($f['required']) && $cur === '' && !isset($errors[$key])) {
                $errors[$key] = file_was_sent($key) ? 'Formada səhv olduğu üçün şəkli yenidən seçin.' : 'Şəkil seçin.';
            }
            $item[$key] = $cur;
        } elseif ($f['type'] === 'video') {
            $cur = (string) ($old[$key] ?? '');
            $link = empty($f['mp4_only']) ? post_text($key, 300) : '';
            if (!empty($_POST[$key . '__remove'])) { $toDelete[] = $cur; $cur = ''; }
            if ($link !== '') {
                if (youtube_id($link) === '') $errors[$key] = 'Bu YouTube linki tanınmadı.';
                else { if (is_local_media($cur)) $toDelete[] = $cur; $cur = $link; }
            } elseif (!is_local_media($cur)) {
                $cur = '';
            }
            if (!$errors && file_was_sent($key . '__file')) {
                try {
                    $path = store_upload($key . '__file', $col['folder'] ?? $p, 'video');
                    $newFiles[] = $path;
                    if (is_local_media($cur)) $toDelete[] = $cur;
                    $cur = $path;
                } catch (RuntimeException $ex) {
                    $errors[$key] = $ex->getMessage();
                }
            }
            $item[$key] = $cur;
        }
    }

    /* Bəzi bölmələrdə şəkil və ya videodan biri mütləqdir */
    if (!$errors && !empty($col['require_one'])) {
        $any = false;
        foreach ($col['require_one'] as $k) if ((string) ($item[$k] ?? '') !== '') $any = true;
        if (!$any) $errors[$col['require_one'][0]] = $col['require_one_msg'] ?? 'Ən azı bir sahəni doldurun.';
    }

    if ($errors) {
        foreach ($newFiles as $nf) delete_upload($nf);
        return $item;
    }
    foreach ($toDelete as $d) delete_upload($d);

    if (!empty($col['slug']) && empty($item['slug'])) {
        $base = slugify($item['short'] ?? '') ?: slugify($item['name'] ?? '') ?: 'kurs';
        $slug = $base;
        $n = 2;
        $taken = array_column($list, 'slug');
        while (in_array($slug, $taken, true)) $slug = $base . '-' . $n++;
        $item['slug'] = $slug;
    }
    if (!isset($item['hidden'])) $item['hidden'] = false;
    return $item;
}

/* ---------------- POST əməliyyatları ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $do = (string) ($_POST['do'] ?? '');
    $id = (string) ($_POST['id'] ?? '');

    if ($do === 'save') {
        $i = $id !== '' ? find_index($list, $id) : -1;
        if ($id !== '' && $i < 0) redirect(['p' => $p], ['err', 'Bu qeyd artıq silinib.']);
        $old = $i >= 0 ? $list[$i] : ['id' => new_id()];
        $errors = [];
        $item = build_item($col, $p, $old, $list, $errors);
        if ($errors) {
            $_SESSION['form'] = ['item' => $item, 'errors' => $errors];
            redirect(['p' => $p, 'edit' => $i >= 0 ? $id : 'new'], ['err', 'Yadda saxlanmadı — qırmızı ilə göstərilən sahələri düzəldin.']);
        }
        $saved = data_update($p, function ($cur) use ($item, $col) {
            $j = find_index($cur, $item['id']);
            if ($j >= 0) $cur[$j] = $item;
            elseif (!empty($col['newest_first'])) array_unshift($cur, $item);
            else $cur[] = $item;
            return $cur;
        });
        redirect(['p' => $p], ['ok', $i >= 0 ? 'Dəyişikliklər yadda saxlanıldı.' : az_ucfirst($col['singular']) . ' əlavə olundu.']);
    }

    /* Bir neçə şəkli birdən yükləmək (məs. Qalereya) */
    if ($do === 'bulk' && !empty($col['bulk'])) {
        $F = $_FILES['files'] ?? null;
        $names = ($F && is_array($F['name'] ?? null)) ? $F['name'] : [];
        $added = [];
        $fails = [];
        foreach ($names as $k => $nm) {
            if ((int) $F['error'][$k] === UPLOAD_ERR_NO_FILE) continue;
            if (count($added) + count($fails) >= 50) { $fails[] = 'bir dəfəyə ən çox 50 şəkil'; break; }
            $_FILES['__one'] = ['name' => $nm, 'type' => $F['type'][$k], 'tmp_name' => $F['tmp_name'][$k], 'error' => $F['error'][$k], 'size' => $F['size'][$k]];
            try {
                $path = store_upload('__one', $col['folder'] ?? $p, 'image');
                $added[] = ['id' => new_id(), 'image' => $path, 'video' => '', 'title' => '', 'hidden' => false];
            } catch (RuntimeException $ex) {
                $fails[] = mb_strimwidth((string) $nm, 0, 40, '…') . ' — ' . $ex->getMessage();
            }
        }
        unset($_FILES['__one']);
        if ($added) {
            data_update($p, function ($cur) use ($added, $col) {
                return !empty($col['newest_first']) ? array_merge(array_reverse($added), $cur) : array_merge($cur, $added);
            });
        }
        if (!$added && !$fails) redirect(['p' => $p], ['err', 'Heç bir şəkil seçilməyib.']);
        $msg = $added ? count($added) . ' şəkil əlavə olundu.' : 'Şəkillər əlavə olunmadı.';
        if ($fails) $msg .= ' Alınmayanlar: ' . implode('; ', array_slice($fails, 0, 5)) . (count($fails) > 5 ? ' …' : '');
        redirect(['p' => $p], [$fails ? 'err' : 'ok', $msg]);
    }

    if ($do === 'delete') {
        $removed = null;
        data_update($p, function ($cur) use ($id, &$removed) {
            $j = find_index($cur, $id);
            if ($j >= 0) { $removed = $cur[$j]; array_splice($cur, $j, 1); }
            return $cur;
        });
        if ($removed) {
            foreach ($fields as $key => $f) {
                if (in_array($f['type'], ['image', 'video'], true)) delete_upload((string) ($removed[$key] ?? ''));
            }
        }
        redirect(['p' => $p], $removed ? ['ok', az_ucfirst($col['singular']) . ' silindi.'] : ['err', 'Qeyd tapılmadı.']);
    }

    if ($do === 'move' && $sortable) {
        $dir = ($_POST['dir'] ?? '') === 'up' ? -1 : 1;
        data_update($p, function ($cur) use ($id, $dir) {
            $j = find_index($cur, $id);
            $k = $j + $dir;
            if ($j >= 0 && $k >= 0 && $k < count($cur)) { $t = $cur[$j]; $cur[$j] = $cur[$k]; $cur[$k] = $t; }
            return $cur;
        });
        redirect(['p' => $p, 'm' => $id]);
    }

    if ($do === 'toggle' && $hideable) {
        $nowHidden = false;
        data_update($p, function ($cur) use ($id, &$nowHidden) {
            $j = find_index($cur, $id);
            if ($j >= 0) { $cur[$j]['hidden'] = empty($cur[$j]['hidden']); $nowHidden = $cur[$j]['hidden']; }
            return $cur;
        });
        redirect(['p' => $p], ['ok', $nowHidden ? 'Saytda gizlədildi.' : 'Saytda yenidən göstərilir.']);
    }
    redirect(['p' => $p]);
}

/* ---------------- Forma (əlavə et / düzəlt) ---------------- */
$edit = is_string($_GET['edit'] ?? null) ? $_GET['edit'] : null;
if ($edit !== null) {
    $isNew = $edit === 'new';
    $i = $isNew ? -1 : find_index($list, $edit);
    if (!$isNew && $i < 0) redirect(['p' => $p], ['err', 'Bu qeyd tapılmadı.']);
    $item = $isNew ? [] : $list[$i];
    $errors = [];
    if (!empty($_SESSION['form'])) {
        $item = array_merge($item, $_SESSION['form']['item']);
        $errors = $_SESSION['form']['errors'];
        unset($_SESSION['form']);
    }
    layout_start(($isNew ? $col['new'] : az_ucfirst($col['singular']) . ' redaktəsi'), $p);
    ?>
      <a class="back" href="<?= e(admin_url(['p' => $p])) ?>"><?= icon('back') ?> <?= e($col['title']) ?></a>
      <form method="post" enctype="multipart/form-data" class="card form" data-dirty-guard>
        <?= csrf_field() ?>
        <input type="hidden" name="do" value="save">
        <input type="hidden" name="id" value="<?= e($isNew ? '' : $item['id']) ?>">
        <div class="form__grid">
<?php foreach ($fields as $key => $f) echo field_html($key, $f, $item[$key] ?? ($f['type'] === 'lines' ? [] : ($f['default'] ?? '')), $errors); ?>
        </div>
        <div class="form__bar">
          <button type="submit" class="btn btn--primary"><?= icon('check') ?><span><?= $isNew ? 'Əlavə et' : 'Yadda saxla' ?></span></button>
          <a class="btn btn--ghost" href="<?= e(admin_url(['p' => $p])) ?>">Ləğv et</a>
<?php if (!$isNew && !empty($item['hidden'])): ?>
          <span class="muted">Bu qeyd hazırda saytda gizlidir.</span>
<?php endif; ?>
        </div>
      </form>
<?php
    layout_end();
    return;
}

/* ---------------- Siyahı ---------------- */
$L = $col['list'];
$moved = is_string($_GET['m'] ?? null) ? $_GET['m'] : '';
layout_start($col['title'], $p);

function list_value(array $it, string $spec): string
{
    $parts = explode(':', $spec, 2);
    $v = $it[$parts[0]] ?? '';
    if (is_array($v)) $v = implode(', ', $v);
    $v = (string) $v;
    if (isset($parts[1])) {
        if ($parts[1] === 'date') return fmt_date($v);
        $opts = field_options($parts[1]);
        return (string) ($opts[$v] ?? $v);
    }
    return $v;
}
?>
      <div class="pagehead">
        <p class="pagehead__desc"><?= e($col['desc']) ?></p>
        <div class="pagehead__actions">
<?php if (!empty($col['page'])): ?>
          <a class="btn btn--ghost" href="../<?= e($col['page']) ?>" target="_blank" rel="noopener"><?= icon('external') ?><span>Saytda bax</span></a>
<?php endif; ?>
          <a class="btn btn--primary" href="<?= e(admin_url(['p' => $p, 'edit' => 'new'])) ?>"><?= icon('plus') ?><span><?= e($col['new']) ?></span></a>
        </div>
      </div>

<?php if (!empty($col['bulk'])): ?>
      <form method="post" enctype="multipart/form-data" class="card bulk">
        <?= csrf_field() ?>
        <input type="hidden" name="do" value="bulk">
        <div class="bulk__text">
          <b>Bir neçə şəkli birdən yükləyin</b>
          <span class="muted small">Telefonda və ya kompüterdə bir neçə şəkli birlikdə seçin — hamısı qalereyaya əlavə olunacaq. Video üçün yuxarıdakı düymədən istifadə edin.</span>
        </div>
        <label class="btn btn--ghost bulk__pick"><?= icon('image') ?><span data-bulk-label>Şəkilləri seçin</span><input type="file" name="files[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple data-bulk-input hidden></label>
        <button type="submit" class="btn btn--primary" data-bulk-submit disabled><?= icon('plus') ?><span>Yüklə</span></button>
      </form>
<?php endif; ?>
<?php if (!$list): ?>
      <div class="card empty">
        <p>Hələ heç nə əlavə olunmayıb.</p>
        <a class="btn btn--primary" href="<?= e(admin_url(['p' => $p, 'edit' => 'new'])) ?>"><?= icon('plus') ?><span><?= e($col['new']) ?></span></a>
      </div>
<?php else: ?>
<?php if (count($list) > 6): ?>
      <label class="search"><?= icon('search') ?><input type="search" placeholder="Axtar…" data-filter-list="#list" aria-label="Siyahıda axtar"></label>
<?php endif; ?>
      <ul class="list card" id="list">
<?php foreach ($list as $n => $it):
    $title = list_value($it, $L['title']);
    if ($title === '') $title = $L['title_fallback'] ?? '—';
    $sub = isset($L['sub']) ? list_value($it, $L['sub']) : '';
    if (isset($L['sub']) && $L['sub'] === 'video') $sub = $sub === '' ? 'Videosuz' : (is_local_media($sub) ? 'MP4 video' : 'YouTube video');
    $img = isset($L['image']) ? (string) ($it[$L['image']] ?? '') : '';
    $yt = isset($L['yt']) ? youtube_id((string) ($it[$L['yt']] ?? '')) : '';
    $hidden = !empty($it['hidden']);
    $editUrl = admin_url(['p' => $p, 'edit' => $it['id']]);
?>
        <li class="row<?= $hidden ? ' is-hidden' : '' ?><?= $moved === $it['id'] ? ' is-moved' : '' ?>" data-search="<?= e(mb_strtolower($title . ' ' . $sub . ' ' . (isset($L['badge']) ? ($it[$L['badge']] ?? '') : ''))) ?>">
<?php if (isset($L['image'])): ?>
          <a class="row__thumb" href="<?= e($editUrl) ?>" tabindex="-1" aria-hidden="true"><?php if ($yt !== ''): ?><img src="https://img.youtube.com/vi/<?= e($yt) ?>/mqdefault.jpg" alt="" loading="lazy"><?php elseif ($img !== ''): ?><img src="<?= e(media_url($img, '../')) ?>" alt="" loading="lazy"><?php elseif (is_local_media((string) ($it['video'] ?? '')) && $p === 'gallery'): ?><video src="<?= e(media_url((string) $it['video'], '../')) ?>#t=0.1" muted preload="metadata"></video><?php else: ?><span><?= icon('award') ?></span><?php endif; ?></a>
<?php elseif (isset($L['swatch'])): ?>
          <span class="row__swatch" style="background:<?= preg_match('/^#[0-9a-f]{6}$/i', $it[$L['swatch']] ?? '') ? $it[$L['swatch']] : '#333' ?>"></span>
<?php endif; ?>
          <a class="row__main" href="<?= e($editUrl) ?>">
            <span class="row__title"><?= e(mb_strimwidth(str_replace("\n", ' ', $title), 0, 90, '…')) ?><?php if (isset($L['badge'])): ?> <code class="tag"><?= e($it[$L['badge']] ?? '') ?></code><?php endif; ?><?php if ($hidden): ?> <em class="tag tag--muted">Gizli</em><?php endif; ?></span>
            <span class="row__sub"><?= e(mb_strimwidth(str_replace("\n", ' ', $sub), 0, 120, '…')) ?><?php if (isset($L['meta']) && list_value($it, $L['meta']) !== ''): ?> · <b><?= e(list_value($it, $L['meta'])) ?></b><?php endif; ?></span>
          </a>
          <div class="row__actions">
<?php if ($sortable): ?>
            <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="move"><input type="hidden" name="id" value="<?= e($it['id']) ?>"><input type="hidden" name="dir" value="up"><button class="iconbtn" title="Yuxarı" aria-label="Yuxarı daşı"<?= $n === 0 ? ' disabled' : '' ?>><?= icon('up') ?></button></form>
            <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="move"><input type="hidden" name="id" value="<?= e($it['id']) ?>"><input type="hidden" name="dir" value="down"><button class="iconbtn" title="Aşağı" aria-label="Aşağı daşı"<?= $n === count($list) - 1 ? ' disabled' : '' ?>><?= icon('down') ?></button></form>
<?php endif; ?>
<?php if ($hideable): ?>
            <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="toggle"><input type="hidden" name="id" value="<?= e($it['id']) ?>"><button class="iconbtn" title="<?= $hidden ? 'Saytda göstər' : 'Saytda gizlət' ?>" aria-label="<?= $hidden ? 'Saytda göstər' : 'Saytda gizlət' ?>"><?= icon($hidden ? 'eyeoff' : 'eye') ?></button></form>
<?php endif; ?>
<?php if ($p === 'certificates'): ?>
            <a class="iconbtn" href="../index.php?sertifikat=<?= e(rawurlencode((string) $it['code'])) ?>" target="_blank" rel="noopener" title="Saytda yoxla" aria-label="Saytda yoxla"><?= icon('external') ?></a>
<?php endif; ?>
            <a class="iconbtn" href="<?= e($editUrl) ?>" title="Düzəlt" aria-label="Düzəlt"><?= icon('edit') ?></a>
            <form method="post" data-confirm="<?= e('"' . mb_strimwidth(str_replace("\n", ' ', $title), 0, 60, '…') . '" silinsin? Bu əməliyyat geri qaytarılmır.') ?>"><?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= e($it['id']) ?>"><button class="iconbtn iconbtn--danger" title="Sil" aria-label="Sil"><?= icon('trash') ?></button></form>
          </div>
        </li>
<?php endforeach; ?>
      </ul>
      <p class="list__empty muted" hidden>Axtarışa uyğun nəticə yoxdur.</p>
      <p class="muted small"><?= count($list) ?> qeyd<?= $sortable ? ' · Sıra saytdakı sıra ilə eynidir, oxlarla dəyişə bilərsiniz.' : '' ?><?= $hideable ? ' · Göz ikonu ilə qeydi silmədən saytda gizlədə bilərsiniz.' : '' ?></p>
<?php endif;
layout_end();
