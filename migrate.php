<?php

require __DIR__ . '/lib/bootstrap.php';

$db = db();

$db->exec("
    CREATE TABLE IF NOT EXISTS migrations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        filename TEXT NOT NULL UNIQUE,
        ran_at TEXT NOT NULL DEFAULT (datetime('now'))
    )
");

$files = glob(__DIR__ . '/migrations/*.sql');

foreach ($files as $file) {
    $name = basename($file);

    $stmt = $db->prepare('SELECT COUNT(*) FROM migrations WHERE filename = ?');
    $stmt->execute([$name]);

    if ($stmt->fetchColumn() > 0) {
        continue;
    }

    $sql = file_get_contents($file);

    $db->exec($sql);

    $insert = $db->prepare('INSERT INTO migrations (filename) VALUES (?)');
    $insert->execute([$name]);

    echo "Ran migration: {$name}\n";
}