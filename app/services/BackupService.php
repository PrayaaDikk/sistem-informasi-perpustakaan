<?php

namespace App\Services;

use App\Core\App;

final class BackupService
{
    public static function sql(): string
    {
        $pdo = App::db()->pdo();
        $tables = [];
        foreach ($pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_NUM) as $row) {
            $table = (string) $row[0];
            if (preg_match('/^[A-Za-z0-9_]+$/', $table)) {
                $tables[] = $table;
            }
        }

        $output = ['SET FOREIGN_KEY_CHECKS = 0;'];
        foreach ($tables as $table) {
            $create = $pdo->query('SHOW CREATE TABLE `' . $table . '`')->fetch(\PDO::FETCH_NUM);
            if ($create !== false) {
                $output[] = 'DROP TABLE IF EXISTS `' . $table . '`;';
                $output[] = $create[1] . ';';
            }

            $columns = [];
            foreach ($pdo->query('SHOW COLUMNS FROM `' . $table . '`')->fetchAll(\PDO::FETCH_ASSOC) as $column) {
                $columns[] = (string) $column['Field'];
            }

            $rows = $pdo->query('SELECT * FROM `' . $table . '`')->fetchAll(\PDO::FETCH_ASSOC);
            if ($rows === [] || $columns === []) {
                continue;
            }

            $kolom = '`' . implode('`, `', $columns) . '`';
            foreach ($rows as $row) {
                $nilai = [];
                foreach ($columns as $column) {
                    $value = $row[$column] ?? null;
                    $nilai[] = $value === null ? 'NULL' : $pdo->quote((string) $value);
                }
                $output[] = 'INSERT INTO `' . $table . '` (' . $kolom . ') VALUES (' . implode(', ', $nilai) . ');';
            }
        }
        $output[] = 'SET FOREIGN_KEY_CHECKS = 1;';

        return implode("\n", $output) . "\n";
    }

    public static function namaFile(): string
    {
        return 'backup_perpustakaan_' . date('Ymd_His') . '.sql';
    }
}
