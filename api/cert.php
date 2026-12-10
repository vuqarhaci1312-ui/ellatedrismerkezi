<?php
/* Sertifikat yoxlaması: GET api/cert.php?code=ELLA-2025-0001 */
require dirname(__DIR__) . '/inc/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function cert_norm(string $s): string
{
    /* Boşluq, tire və nöqtə fərq etmir: "ella 2026 0001" = "ELLA-2026-0001" */
    return mb_strtoupper((string) preg_replace('/[\s\x{2010}-\x{2015}._-]+/u', '', $s));
}

$code = cert_norm((string) ($_GET['code'] ?? ''));
if ($code === '' || mb_strlen($code) > 64) {
    http_response_code(400);
    echo json_encode(['found' => false, 'error' => 'Kod daxil edilməyib']);
    exit;
}
/* Kod təxmin etməyin qarşısını almaq üçün limit: 30 yoxlama / 10 dəqiqə */
if (rate_limited('cert', 30, 600)) {
    http_response_code(429);
    echo json_encode(['found' => false, 'error' => 'Çox sayda sorğu. Bir neçə dəqiqə sonra yenidən yoxlayın.']);
    exit;
}

foreach (data_load('certificates', []) as $c) {
    if (cert_norm((string) ($c['code'] ?? '')) === $code) {
        $img = (string) ($c['image'] ?? '');
        echo json_encode(['found' => true, 'cert' => [
            'code' => $c['code'],
            'name' => $c['name'] ?? '',
            'course' => $c['course'] ?? '',
            'date' => fmt_date((string) ($c['date'] ?? '')),
            'img' => is_local_media($img) ? $img : '',
        ]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
http_response_code(404);
echo json_encode(['found' => false]);
