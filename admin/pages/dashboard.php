<?php
/* Ümumi baxış */
if (!defined('ELLA_ADMIN')) { http_response_code(404); exit; }

$apps = data_load('applications', []);
$newApps = array_filter($apps, function ($a) { return ($a['status'] ?? 'new') === 'new'; });
$stats = [
    ['applications', 'Yeni müraciət', count($newApps), 'inbox'],
    ['courses', 'Kurs', count(data_load('courses', [])), 'book'],
    ['graduates', 'Məzun', count(data_load('graduates', [])), 'users'],
    ['certificates', 'Sertifikat', count(data_load('certificates', [])), 'award'],
];
$missing = [];
if (setting('phone') === '') $missing[] = 'telefon';
if (setting('whatsapp') === '') $missing[] = 'WhatsApp';
if (setting('address') === '') $missing[] = 'ünvan';
if (setting('instagram') === '') $missing[] = 'Instagram';

layout_start('Ümumi baxış', 'dashboard');
?>
      <h1 class="hello">Xoş gəlmisiniz, <?= e(admin_user()) ?> 👋</h1>
<?php if ($missing): ?>
      <a class="notice" href="<?= e(admin_url(['p' => 'settings'])) ?>"><?= icon('settings') ?><span>Saytda hələ <b><?= e(implode(', ', $missing)) ?></b> yazılmayıb. Ziyarətçilərin sizinlə əlaqə saxlaya bilməsi üçün <u>Əlaqə və parametrlər</u> bölməsini doldurun.</span></a>
<?php endif; ?>
      <div class="stats">
<?php foreach ($stats as [$key, $label, $n, $ic]): ?>
        <a class="stat<?= $key === 'applications' && $n ? ' stat--hot' : '' ?>" href="<?= e(admin_url(['p' => $key])) ?>"><?= icon($ic) ?><b><?= (int) $n ?></b><span><?= e($label) ?></span></a>
<?php endforeach; ?>
      </div>

      <div class="dash">
        <section class="card">
          <div class="card__head"><h2>Son müraciətlər</h2><a href="<?= e(admin_url(['p' => 'applications'])) ?>">Hamısı →</a></div>
<?php if (!$apps): ?>
          <p class="muted pad">Hələ müraciət yoxdur. Saytdakı qeydiyyat formasını dolduranlar burada görünəcək.</p>
<?php else: ?>
          <ul class="mini">
<?php foreach (array_slice($apps, 0, 6) as $a): ?>
            <li>
              <a href="<?= e(admin_url(['p' => 'applications', 'open' => $a['id']])) ?>">
                <b><?= e($a['name']) ?></b><?php if (($a['status'] ?? 'new') === 'new'): ?> <em class="tag tag--new">Yeni</em><?php endif; ?>
                <span><?= e($a['course'] ?: '—') ?> · <?= e($a['phone']) ?></span>
              </a>
              <time><?= e(fmt_date(substr($a['created'], 0, 10))) ?></time>
            </li>
<?php endforeach; ?>
          </ul>
<?php endif; ?>
        </section>

        <section class="card">
          <div class="card__head"><h2>Tez əməliyyatlar</h2></div>
          <div class="quick">
            <a class="quick__btn" href="<?= e(admin_url(['p' => 'certificates', 'edit' => 'new'])) ?>"><?= icon('award') ?><span>Sertifikat əlavə et</span></a>
            <a class="quick__btn" href="<?= e(admin_url(['p' => 'graduates', 'edit' => 'new'])) ?>"><?= icon('users') ?><span>Məzun əlavə et</span></a>
            <a class="quick__btn" href="<?= e(admin_url(['p' => 'courses', 'edit' => 'new'])) ?>"><?= icon('book') ?><span>Kurs əlavə et</span></a>
            <a class="quick__btn" href="<?= e(admin_url(['p' => 'announcements'])) ?>"><?= icon('megaphone') ?><span>Elanı dəyiş</span></a>
          </div>
        </section>
      </div>
<?php
layout_end();
