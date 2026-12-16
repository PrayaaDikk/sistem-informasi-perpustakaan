<?php

declare(strict_types=1);

$config = require __DIR__ . '/../config/database.php';
$database = (string) $config['database'];

if (!preg_match('/^[A-Za-z0-9_]+$/', $database)) {
    fwrite(STDERR, "Nama database tidak valid.\n");
    exit(1);
}

$dsn = sprintf('mysql:host=%s;port=%s;charset=%s', $config['host'], $config['port'], $config['charset']);
$pdo = new PDO($dsn, $config['username'], $config['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$pdo->exec('CREATE DATABASE IF NOT EXISTS `' . $database . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$pdo->exec('USE `' . $database . '`');

$runFile = static function (string $file) use ($pdo): void {
    $sql = file_get_contents($file);
    if ($sql === false) {
        throw new RuntimeException('Gagal membaca ' . $file);
    }
    foreach (preg_split('/;\s*(?:\r?\n|$)/', $sql) ?: [] as $statement) {
        if (trim($statement) !== '') {
            $pdo->exec($statement);
        }
    }
};

foreach (glob(__DIR__ . '/migrations/*.sql') ?: [] as $file) {
    $runFile($file);
    echo "Migrasi: " . basename($file) . "\n";
}

if (in_array('--seed', $argv, true)) {
    foreach (glob(__DIR__ . '/seeds/*.sql') ?: [] as $file) {
        $runFile($file);
        echo "Seed: " . basename($file) . "\n";
    }
}

echo "Selesai.\n";
