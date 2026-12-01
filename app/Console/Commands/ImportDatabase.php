<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PDO;
use Symfony\Component\Process\Process;

/**
 * Loads database/nhh.sql into XAMPP's MariaDB/MySQL – use this after copying the
 * project to another machine. Creates the database if it does not exist.
 */
class ImportDatabase extends Command
{
    protected $signature = 'site:import-db {--file= : SQL file (default: database/nhh.sql)} {--force : Replace an existing database without asking}';

    protected $description = 'Load database/nhh.sql into XAMPP (creates the database if needed)';

    public function handle(): int
    {
        $c = config('database.connections.'.config('database.default'));
        if (! in_array($c['driver'], ['mysql', 'mariadb'], true)) {
            $this->error('This command works with a MySQL/MariaDB database (DB_CONNECTION=mariadb in .env).');

            return self::FAILURE;
        }
        $file = $this->option('file') ?: database_path('nhh.sql');
        if (! is_file($file)) {
            $this->error("File not found: {$file}");

            return self::FAILURE;
        }

        try {
            $pdo = new PDO("mysql:host={$c['host']};port={$c['port']}", $c['username'], $c['password']);
        } catch (\Throwable $e) {
            $this->error('Cannot reach the database server – is MySQL running in the XAMPP Control Panel? ('.$e->getMessage().')');

            return self::FAILURE;
        }

        $db = $c['database'];
        $exists = (bool) $pdo->query('SHOW DATABASES LIKE '.$pdo->quote($db))->fetchColumn();
        if ($exists) {
            $tables = (int) $pdo->query('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = '.$pdo->quote($db))->fetchColumn();
            if ($tables > 0 && ! $this->option('force')
                && ! $this->confirm("Database `{$db}` already has {$tables} tables. Replace them with the contents of ".basename($file).'?', false)) {
                $this->line('Nothing changed.');

                return self::SUCCESS;
            }
        }
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        $p = new Process([
            ExportDatabase::bin('mysql'),
            '--host='.$c['host'], '--port='.$c['port'], '--user='.$c['username'],
            '--default-character-set=utf8mb4', $db,
        ], null, $c['password'] !== '' ? ['MYSQL_PWD' => $c['password']] : null, null, 600);
        $p->setInput(fopen($file, 'r'));
        $p->run();
        if (! $p->isSuccessful()) {
            $this->error('Import failed: '.trim($p->getErrorOutput()));

            return self::FAILURE;
        }

        $this->call('cache:clear');
        $this->info("Imported ".basename($file)." into `{$db}`.");

        return self::SUCCESS;
    }
}
