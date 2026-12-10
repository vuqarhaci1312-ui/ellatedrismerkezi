<?php
/* Qeydiyyat sorğusunun nəticəsi: POST api/apply.php (JSON) → admin paneldə "Müraciətlər" */
require dirname(__DIR__) . '/inc/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function out(int $code, array $body): void
{
    http_response_code($code);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') out(405, ['ok' => false]);

$in = json_decode((string) file_get_contents('php://input', false, null, 0, 20000), true);
if (!is_array($in)) out(400, ['ok' => false, 'error' => 'Yanlış sorğu']);

function clean($v, int $max = 120): string
{
    $v = trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', (string) $v));
    return mb_substr($v, 0, $max);
}
function clean_list($v): array
{
    $out = [];
    foreach ((array) $v as $x) if (is_string($x) && trim($x) !== '') $out[] = clean($x, 60);
    return array_slice($out, 0, 10);
}

$name = clean($in['ad'] ?? '', 80);
$phone = clean($in['telefon'] ?? '', 30);
if (!empty($in['website'])) out(200, ['ok' => true]); /* bot tələsi */
if (mb_strlen($name) < 2) out(422, ['ok' => false, 'error' => 'Ad düzgün deyil']);
if (strlen(digits($phone)) < 7) out(422, ['ok' => false, 'error' => 'Telefon düzgün deyil']);
if (rate_limited('apply', 5, 600)) out(429, ['ok' => false, 'error' => 'Çox sayda müraciət. Bir az sonra yenidən cəhd edin.']);

$slug = clean($in['kurs'] ?? '', 80);
$course = course_by_slug($slug);
$app = [
    'id' => new_id(),
    'created' => date('Y-m-d H:i'),
    'name' => $name,
    'phone' => $phone,
    'course' => $course ? $course['name'] : clean($in['kurs_adi'] ?? '', 80),
    'age' => clean($in['yas'] ?? '', 20),
    'experience' => clean($in['tecrube'] ?? '', 80),
    'times' => clean_list($in['vaxt'] ?? []),
    'goals' => clean_list($in['meqsed'] ?? []),
    'status' => 'new',
    'note' => '',
];

data_update('applications', function ($list) use ($app) {
    array_unshift($list, $app);
    return array_slice($list, 0, 5000);
});
out(200, ['ok' => true]);
