<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

/**
 * Saves the site's database to database/nhh.sql so it travels with the project.
 * Run it after making changes in the admin.
 */
class ExportDatabase extends Command
{
    protected $signature = 'site:export-db {--file= : Output file (default: database/nhh.sql)}';

    protected $description = 'Save the site database to database/nhh.sql (importable in XAMPP / phpMyAdmin)';

    public function handle(): int
    {
        $c = config('database.connections.'.config('database.default'));
        if (! in_array($c['driver'], ['mysql', 'mariadb'], true)) {
            $this->error('This command works with a MySQL/MariaDB database (DB_CONNECTION=mariadb in .env).');

            return self::FAILURE;
        }

        $file = $this->option('file') ?: database_path('nhh.sql');
        $tmp = $file.'.tmp';

        // Caches, sessions and queued jobs are left out: they are rebuilt automatically.
        $ignore = collect(['sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'])
            ->map(fn ($t) => '--ignore-table='.$c['database'].'.'.$t);

        $args = [
            self::bin('mysqldump'),
            '--host='.$c['host'], '--port='.$c['port'], '--user='.$c['username'],
            '--single-transaction', '--skip-lock-tables', '--routines', '--default-character-set=utf8mb4',
            '--add-drop-table', '--skip-comments', '--result-file='.$tmp,
            ...$ignore, $c['database'],
        ];

        $p = new Process($args, null, $c['password'] !== '' ? ['MYSQL_PWD' => $c['password']] : null, null, 600);
        $p->run();
        if (! $p->isSuccessful() || ! is_file($tmp)) {
            @unlink($tmp);
            $this->error('mysqldump failed: '.trim($p->getErrorOutput() ?: $p->getOutput()));

            return self::FAILURE;
        }

        // The skipped tables still need to exist after an import: add their empty structure.
        $schema = new Process([self::bin('mysqldump'), '--host='.$c['host'], '--port='.$c['port'], '--user='.$c['username'],
            '--no-data', '--skip-comments', '--add-drop-table', $c['database'], 'sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'],
            null, $c['password'] !== '' ? ['MYSQL_PWD' => $c['password']] : null, null, 120);
        $schema->run();

        $header = "-- National Heart Hospital website database\n-- Exported ".now()->toDateTimeString()." by `php artisan site:export-db`\n"
            ."-- Import: `php artisan site:import-db`, or phpMyAdmin › create database `{$c['database']}` › Import this file.\n\n";
        file_put_contents($file, $header.file_get_contents($tmp)."\n".$schema->getOutput());
        unlink($tmp);

        $this->info('Saved '.str_replace(base_path().DIRECTORY_SEPARATOR, '', $file).' ('.round(filesize($file) / 1024).' KB)');

        return self::SUCCESS;
    }

    public static function bin(string $tool): string
    {
        $dir = rtrim((string) config('database.mysql_bin_path'), '/\\');
        $exe = $tool.(PHP_OS_FAMILY === 'Windows' ? '.exe' : '');

        return $dir !== '' && is_file($dir.'/'.$exe) ? $dir.'/'.$exe : $tool;
    }
}
