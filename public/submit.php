<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../src/assign.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/helpers.php';

$token = $_SESSION['token'] ?? null;
$t0 = $_SESSION['t0'] ?? null;

if (!is_string($token) || !is_int($t0)) {
  http_response_code(400);
  echo "Session missing. Please restart.";
  exit;
}

$belief = isset($_POST['belief']) ? (float)$_POST['belief'] : null;
if ($belief === null || $belief < 0 || $belief > 100) {
  http_response_code(400);
  echo "Invalid belief value.";
  exit;
}

$participant = get_participant_by_token($token);
if (!$participant) {
  http_response_code(400);
  echo "Participant not found.";
  exit;
}

$rt = (int)floor(microtime(true) * 1000) - $t0;

$pdo = db();
$stmt = $pdo->prepare("
  INSERT INTO responses(participant_id, belief, rt_ms, submitted_at)
  VALUES(:pid, :belief, :rt, :ts)
");
$stmt->execute([
  ':pid' => (int)$participant['id'],
  ':belief' => $belief,
  ':rt' => $rt,
  ':ts' => now_iso(),
]);

header('Location: thanks.php');
exit;
