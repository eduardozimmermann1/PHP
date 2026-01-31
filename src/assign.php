<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function create_participant(?string $prolific_pid): array {
  $config = require __DIR__ . '/../config.php';
  $conditions = $config['conditions'];

  $token = bin2hex(random_bytes(16));
  $condition = $conditions[random_int(0, count($conditions) - 1)];

  $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;
  $ip = $_SERVER['REMOTE_ADDR'] ?? null;

  $pdo = db();
  $stmt = $pdo->prepare("
    INSERT INTO participants(token, condition, prolific_pid, created_at, ip_hash, user_agent)
    VALUES(:token, :condition, :pid, :created_at, :ip_hash, :ua)
  ");
  $stmt->execute([
    ':token' => $token,
    ':condition' => $condition,
    ':pid' => $prolific_pid,
    ':created_at' => now_iso(),
    ':ip_hash' => ip_hash($ip),
    ':ua' => $ua,
  ]);

  $id = (int)$pdo->lastInsertId();
  return ['id' => $id, 'token' => $token, 'condition' => $condition];
}

function get_participant_by_token(string $token): ?array {
  $pdo = db();
  $stmt = $pdo->prepare("SELECT * FROM participants WHERE token = :t LIMIT 1");
  $stmt->execute([':t' => $token]);
  $row = $stmt->fetch();
  return $row ?: null;
}