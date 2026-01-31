<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/db.php';

$config = require __DIR__ . '/../config.php';

$pw = $_GET['pw'] ?? '';
if (!is_string($pw) || $pw !== $config['admin_password']) {
  http_response_code(403);
  echo "Forbidden";
  exit;
}

$pdo = db();
$rows = $pdo->query("
  SELECT
    p.token,
    p.condition,
    p.prolific_pid,
    p.created_at,
    r.belief,
    r.rt_ms,
    r.submitted_at
  FROM responses r
  JOIN participants p ON p.id = r.participant_id
  ORDER BY r.id ASC
")->fetchAll();

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=\"export.csv\"');

$out = fopen('php://output', 'w');

$delimiter = ',';
$enclosure  = '"';
$escape     = '\\';

fputcsv($out, ['token','condition','prolific_pid','created_at','belief','rt_ms','submitted_at'], $delimiter, $enclosure, $escape);

foreach ($rows as $row) {
  fputcsv($out, $row, $delimiter, $enclosure, $escape);
}

fclose($out);
exit;