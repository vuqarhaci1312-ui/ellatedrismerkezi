<?php
/* Elan zolağı — admin paneldə "Elan zolağı" bölməsindən idarə olunur */
$ella_ann = items('announcements');
if ($ella_ann): ?>
  <!-- ===================== ELAN ZOLAĞI ===================== -->
  <div id="announcement-bar-with-slider" class="ab-slider announcement-bar-with-slider0" role="region" aria-label="Elanlar">
<?php foreach ($ella_ann as $a): ?>
    <div class="ab-slide" style="background:<?= preg_match('/^#[0-9a-f]{6}$/i', $a['color'] ?? '') ? $a['color'] : '#333333' ?>;">
      <a class="ab-slide-link" href="<?= e(safe_link($a['link'] ?? '')) ?>"><div class="ab-slide-content"><div class="ab-slide-text"><h4><p><?= e($a['text'] ?? '') ?></p></h4></div></div></a>
    </div>
<?php endforeach; ?>
  </div>
<?php endif;
