<?php
declare(strict_types=1);

$prolific_pid = isset($_GET['PROLIFIC_PID']) ? trim((string)$_GET['PROLIFIC_PID']) : null;

session_start();
$_SESSION['prolific_pid'] = $prolific_pid;

header('Location: consent.php');
exit;