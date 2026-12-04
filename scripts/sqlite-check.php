<?php
$db = dirname(__DIR__).'/database/database.sqlite';
if (! file_exists($db)) {
    echo "no sqlite file\n";
    exit(1);
}
$pdo = new PDO('sqlite:'.$db);
$n = (int) $pdo->query('SELECT COUNT(*) FROM sqlite_master WHERE type="table"')->fetchColumn();
echo "tables: $n\n";
if ($n > 0) {
  try {
    $u = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    echo "users: $u\n";
  } catch (Throwable) {
    echo "no users table\n";
  }
}