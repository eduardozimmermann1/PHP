<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../src/assign.php';
require_once __DIR__ . '/../src/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['agree'])) {
  header('Location: consent.php');
  exit;
}

$pid = $_SESSION['prolific_pid'] ?? null;

$p = create_participant(is_string($pid) && $pid !== '' ? $pid : null);
$_SESSION['token'] = $p['token'];
$_SESSION['condition'] = $p['condition'];

$condition = $p['condition'];
$info = ($condition === 'A')
  ? "Information: historically, the event happens about 60% of the time."
  : "Information: historically, the event happens about 40% of the time.";

$_SESSION['t0'] = (int)floor(microtime(true) * 1000);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Task</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
  <h2>Belief Elicitation (Demo)</h2>
  <p><strong>Your condition:</strong> <?= h($condition) ?></p>
  <p><?= h($info) ?></p>

  <p>Question: What is your belief (0–100) that the event will occur?</p>

  <form method="post" action="submit.php">
    <input type="number" name="belief" min="0" max="100" step="1" required>
    <button type="submit">Submit</button>
  </form>

  <p style="margin-top:20px;font-size:0.9em;color:#555;">
    Token: <?= h($_SESSION['token']) ?>
  </p>
</body>
</html>