<?php
declare(strict_types=1);
session_start();
$token = $_SESSION['token'] ?? '';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Done</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
  <h2>Thank you!</h2>
  <p>Your response has been recorded.</p>
  <p style="font-size:0.9em;color:#555;">Token: <?= htmlspecialchars((string)$token) ?></p>
</body>
</html>