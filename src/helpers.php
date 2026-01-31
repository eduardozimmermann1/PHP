<?php
declare(strict_types=1);

function h(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function now_iso(): string {
  return (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format('c');
}

function ip_hash(?string $ip): ?string {
  if (!$ip) return null;
  $config = require __DIR__ . '/../config.php';
  return hash('sha256', $ip . '|' . $config['ip_salt']);
}