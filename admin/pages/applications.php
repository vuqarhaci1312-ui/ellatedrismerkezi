<?php
/* Müraciətlər — saytdakı qeydiyyat sorğusunu dolduranlar */
if (!defined('ELLA_ADMIN')) { http_response_code(404); exit; }

const APP_STATUS = [
    'new' => 'Yeni',
    'contacted' => 'Əlaqə saxlanıldı',
    'enrolled' => 'Kursa yazıldı',
    'rejected' => 'İmtina etdi',
];

function app_find(array $list, string $id): int
{
    foreach ($list as $i => $a) if (($a['id'] ?? '') === $id) return $i;
    return -1;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $do = (string) ($_POST['do'] ?? '');
    $id = (string) ($_POST['id'] ?? '');
    $back = ['p' => 'applications'];
    if (!empty($_POST['f']) && isset(APP_STATUS[$_POST['f']])) $back['f'] = $_POST['f'];

    if ($do === 'update') {
        $status = (string) ($_POST['status'] ?? 'new');
        if (!isset(APP_STATUS[$status])) $status = 'new';
        $note = post_text('note', 1000);
        $found = false;
        data_update('applications', function ($list) use ($id, $status, $note, &$found) {
            $i = app_find($list, $id);
            if ($i >= 0) { $list[$i]['status'] = $status; $list[$i]['note'] = $note; $found = true; }
            return $list;
        });
        redirect($back + ['open' => $id], $found ? ['ok', 'Müraciət yeniləndi.'] : ['err', 'Müraciət tapılmadı.']);
    }
    if ($do === 'delete') {
        data_update('applications', function ($list) use ($id) {
            $i = app_find($list, $id);
            if ($i >= 0) array_splice($list, $i, 1);
            return $list;
        });
        redirect($back, ['ok', 'Müraciət silindi.']);
    }
    redirect($back);
}

$apps = data_load('applications', []);

/* Excel üçün CSV */
if (($_GET['export'] ?? '') === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="ella-muracietler-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    /* Excel düsturu kimi açılmasın deyə (=, +, -, @ ilə başlayan) xanaların əvvəlinə görünməz TAB qoyulur */
    $cell = function ($v) { $v = (string) $v; return preg_match('/^[=+\-@]/', $v) ? "	" . $v : $v; };
    fputcsv($out, ['Tarix', 'Ad', 'Telefon', 'Kurs', 'Yaş', 'Təcrübə', 'Dərs vaxtı', 'Məqsəd', 'Status', 'Qeyd'], ';');
    foreach ($apps as $a) {
        fputcsv($out, array_map($cell, [$a['created'], $a['name'], $a['phone'], $a['course'], $a['age'], $a['experience'],
            implode(', ', (array) $a['times']), implode(', ', (array) $a['goals']), APP_STATUS[$a['status']] ?? '', $a['note'] ?? '']), ';');
    }
    fclose($out);
    exit;
}

$filter = is_string($_GET['f'] ?? null) && isset(APP_STATUS[$_GET['f']]) ? $_GET['f'] : '';
$open = is_string($_GET['open'] ?? null) ? $_GET['open'] : '';
$counts = array_fill_keys(array_keys(APP_STATUS), 0);
foreach ($apps as $a) $counts[$a['status'] ?? 'new'] = ($counts[$a['status'] ?? 'new'] ?? 0) + 1;
$shown = $filter ? array_values(array_filter($apps, function ($a) use ($filter) { return ($a['status'] ?? 'new') === $filter; })) : $apps;

layout_start('Müraciətlər', 'applications');
?>
      <div class="pagehead">
        <p class="pagehead__desc">Saytdakı "Qeydiyyat" sorğusunu dolduranlar. Hər müraciətə zəng edib statusunu dəyişin ki, kimlə danışdığınız qarışmasın.</p>
<?php if ($apps): ?>
        <div class="pagehead__actions"><a class="btn btn--ghost" href="<?= e(admin_url(['p' => 'applications', 'export' => 'csv'])) ?>"><?= icon('download') ?><span>Excel-ə yüklə</span></a></div>
<?php endif; ?>
      </div>

      <nav class="tabs" aria-label="Statusa görə süz">
        <a class="tabs__a<?= $filter === '' ? ' is-active' : '' ?>" href="<?= e(admin_url(['p' => 'applications'])) ?>">Hamısı <i><?= count($apps) ?></i></a>
<?php foreach (APP_STATUS as $k => $l): ?>
        <a class="tabs__a<?= $filter === $k ? ' is-active' : '' ?>" href="<?= e(admin_url(['p' => 'applications', 'f' => $k])) ?>"><?= e($l) ?> <i><?= (int) $counts[$k] ?></i></a>
<?php endforeach; ?>
      </nav>

<?php if (!$shown): ?>
      <div class="card empty"><p><?= $apps ? 'Bu statusda müraciət yoxdur.' : 'Hələ müraciət yoxdur. Saytdakı qeydiyyat sorğusunu sona qədər dolduranlar burada görünəcək.' ?></p></div>
<?php else: ?>
<?php if (count($shown) > 6): ?>
      <label class="search"><?= icon('search') ?><input type="search" placeholder="Ad, telefon və ya kurs axtar…" data-filter-list="#apps" aria-label="Müraciətlərdə axtar"></label>
<?php endif; ?>
      <div class="apps" id="apps">
<?php foreach ($shown as $a):
    $st = $a['status'] ?? 'new';
    $wa = wa_href($a['phone'], 'Salam, ' . $a['name'] . '! ELLA Tədris Mərkəzindən yazırıq. ' . ($a['course'] ? $a['course'] . ' üçün ' : '') . 'müraciətinizi aldıq.');
?>
        <details class="app card<?= $st === 'new' ? ' app--new' : '' ?>"<?= $open === $a['id'] ? ' open' : '' ?> data-search="<?= e(mb_strtolower($a['name'] . ' ' . $a['phone'] . ' ' . $a['course'])) ?>">
          <summary>
            <span class="app__who"><b><?= e($a['name']) ?></b><span><?= e($a['course'] ?: '—') ?></span></span>
            <span class="app__tel"><?= e($a['phone']) ?></span>
            <span class="st st--<?= e($st) ?>"><?= e(APP_STATUS[$st] ?? $st) ?></span>
            <time><?= e(fmt_date(substr($a['created'], 0, 10)) . ' ' . substr($a['created'], 11, 5)) ?></time>
          </summary>
          <div class="app__body">
            <div class="app__call">
              <a class="btn btn--primary" href="<?= e(tel_href($a['phone'])) ?>"><?= icon('phone') ?><span>Zəng et</span></a>
<?php if ($wa !== ''): ?>
              <a class="btn btn--wa" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('chat') ?><span>WhatsApp</span></a>
<?php endif; ?>
            </div>
            <dl class="app__info">
              <div><dt>Kurs</dt><dd><?= e($a['course'] ?: '—') ?></dd></div>
              <div><dt>Yaş</dt><dd><?= e($a['age'] ?: '—') ?></dd></div>
              <div><dt>Təcrübə</dt><dd><?= e($a['experience'] ?: '—') ?></dd></div>
              <div><dt>Dərs vaxtı</dt><dd><?= e(implode(', ', (array) $a['times']) ?: '—') ?></dd></div>
              <div><dt>Məqsəd</dt><dd><?= e(implode(', ', (array) $a['goals']) ?: '—') ?></dd></div>
            </dl>
            <form method="post" class="app__form">
              <?= csrf_field() ?>
              <input type="hidden" name="do" value="update">
              <input type="hidden" name="id" value="<?= e($a['id']) ?>">
              <input type="hidden" name="f" value="<?= e($filter) ?>">
              <div class="fl fl--half">
                <label class="fl__label" for="st_<?= e($a['id']) ?>">Status</label>
                <select id="st_<?= e($a['id']) ?>" name="status">
<?php foreach (APP_STATUS as $k => $l): ?>
                  <option value="<?= e($k) ?>"<?= $k === $st ? ' selected' : '' ?>><?= e($l) ?></option>
<?php endforeach; ?>
                </select>
              </div>
              <div class="fl">
                <label class="fl__label" for="nt_<?= e($a['id']) ?>">Qeyd (yalnız siz görürsünüz)</label>
                <textarea id="nt_<?= e($a['id']) ?>" name="note" rows="2" maxlength="1000" placeholder="Məs.: 15-i zəng et, axşam qrupunu istəyir"><?= e($a['note'] ?? '') ?></textarea>
              </div>
              <div class="form__bar">
                <button type="submit" class="btn btn--primary"><?= icon('check') ?><span>Yadda saxla</span></button>
              </div>
            </form>
            <form method="post" class="app__del" data-confirm="<?= e($a['name'] . ' adlı müraciət silinsin? Bu əməliyyat geri qaytarılmır.') ?>">
              <?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= e($a['id']) ?>"><input type="hidden" name="f" value="<?= e($filter) ?>">
              <button type="submit" class="linkbtn linkbtn--danger"><?= icon('trash') ?> Müraciəti sil</button>
            </form>
          </div>
        </details>
<?php endforeach; ?>
      </div>
      <p class="list__empty muted" hidden>Axtarışa uyğun nəticə yoxdur.</p>
<?php endif;
layout_end();
