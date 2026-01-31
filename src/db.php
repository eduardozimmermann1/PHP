<?php
declare(strict_types=1);

function db(): PDO {
  static $pdo = null;
  if ($pdo instanceof PDO) return $pdo;

  $config = require __DIR__ . '/../config.php';
  $path = $config['db_path'];

  $dir = dirname($path);
  if (!is_dir($dir)) mkdir($dir, 0775, true);

  $pdo = new PDO('sqlite:' . $path, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);

  $pdo->exec("
    CREATE TABLE IF NOT EXISTS participants (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      token TEXT UNIQUE NOT NULL,
      condition TEXT NOT NULL,
      prolific_pid TEXT,
      created_at TEXT NOT NULL,
      ip_hash TEXT,
      user_agent TEXT
    );

    CREATE TABLE IF NOT EXISTS responses (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      participant_id INTEGER NOT NULL,
      belief REAL NOT NULL,
      rt_ms INTEGER NOT NULL,
      submitted_at TEXT NOT NULL,
      FOREIGN KEY (participant_id) REFERENCES participants(id)
    );
  ");

  return $pdo;
}