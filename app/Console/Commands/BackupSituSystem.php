<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Symfony\Component\Process\Process;
use ZipArchive;

class BackupSituSystem extends Command
{
    protected $signature = 'situ:backup';

    protected $description = 'Backup database (.sql.gz) dan berkas privat (.zip) beserta retensi otomatis 14 hari';

    public function handle(): int
    {
        $timestamp = now()->format('Ymd_His');
        $dbDir = storage_path('app/backups/db');
        $filesDir = storage_path('app/backups/files');

        File::ensureDirectoryExists($dbDir, 0750, true);
        File::ensureDirectoryExists($filesDir, 0750, true);

        try {
            $dbFile = $this->backupDatabase($dbDir, $timestamp);
            $zipFile = $this->backupPrivateFiles($filesDir, $timestamp);
            $deletedCount = $this->pruneOldBackups([$dbDir, $filesDir], 14);

            $description = 'Backup otomatis berhasil: ' . basename($dbFile) . ' & ' . basename($zipFile) . " (retensi dihapus: {$deletedCount})";

            ActivityLog::create([
                'user_id' => null,
                'action' => 'backup',
                'subject_type' => 'SystemBackup',
                'subject_id' => 0,
                'description' => $description,
                'new_values' => [
                    'db_file' => basename($dbFile),
                    'files_zip' => basename($zipFile),
                    'pruned_old_files' => $deletedCount,
                ],
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Artisan Console',
            ]);

            $this->info($description);

            return self::SUCCESS;
        } catch (\Throwable $e) {
            ActivityLog::create([
                'user_id' => null,
                'action' => 'backup_failed',
                'subject_type' => 'SystemBackup',
                'subject_id' => 0,
                'description' => 'Backup otomatis gagal: ' . $e->getMessage(),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Artisan Console',
            ]);

            $this->error('Backup gagal: ' . $e->getMessage());

            return self::FAILURE;
        }
    }

    private function backupDatabase(string $dbDir, string $timestamp): string
    {
        $connection = config('database.default');
        $targetPath = "{$dbDir}/situ-db-{$timestamp}.sql.gz";

        if ($connection === 'mysql') {
            $cfg = config('database.connections.mysql');
            $args = [
                'mysqldump',
                '--single-transaction',
                '--quick',
                '--lock-tables=false',
                '-h', (string) ($cfg['host'] ?? '127.0.0.1'),
                '-P', (string) ($cfg['port'] ?? '3306'),
                '-u', (string) ($cfg['username'] ?? 'root'),
                (string) ($cfg['database'] ?? 'laravel'),
            ];

            $env = [];
            if (! empty($cfg['password'])) {
                $env['MYSQL_PWD'] = (string) $cfg['password'];
            }

            $process = new Process($args, null, $env, null, 300);
            $process->run();

            if (! $process->isSuccessful()) {
                throw new \RuntimeException('mysqldump gagal: ' . trim($process->getErrorOutput()));
            }

            $compressed = gzencode($process->getOutput(), 9);
        } elseif ($connection === 'sqlite') {
            $sqlitePath = config('database.connections.sqlite.database');
            if (! $sqlitePath || ! file_exists($sqlitePath)) {
                throw new \RuntimeException('File database SQLite tidak ditemukan.');
            }

            $process = new Process(['sqlite3', $sqlitePath, '.dump'], null, null, null, 120);
            $process->run();
            $dumpContent = $process->isSuccessful() ? $process->getOutput() : file_get_contents($sqlitePath);
            $compressed = gzencode((string) $dumpContent, 9);
        } else {
            throw new \RuntimeException("Driver database '{$connection}' belum didukung oleh situ:backup.");
        }

        if ($compressed === false) {
            throw new \RuntimeException('Gagal mengompresi hasil backup database.');
        }

        file_put_contents($targetPath, $compressed);

        return $targetPath;
    }

    private function backupPrivateFiles(string $filesDir, string $timestamp): string
    {
        $privateRoot = storage_path('app/private');
        File::ensureDirectoryExists($privateRoot, 0750, true);

        $zipPath = "{$filesDir}/situ-files-{$timestamp}.zip";
        $zip = new ZipArchive;

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException("Gagal membuat arsip ZIP di {$zipPath}.");
        }

        $fileCount = 0;
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($privateRoot, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }
            $filePath = $file->getRealPath();
            $relativePath = ltrim(str_replace($privateRoot, '', $filePath), DIRECTORY_SEPARATOR);
            $zip->addFile($filePath, $relativePath);
            $fileCount++;
        }

        if ($fileCount === 0) {
            $zip->addFromString('README.txt', 'Direktori private belum memiliki berkas unggahan saat backup dibuat.');
        }

        $zip->close();

        return $zipPath;
    }

    private function pruneOldBackups(array $directories, int $retentionDays): int
    {
        $cutoff = now()->subDays($retentionDays)->timestamp;
        $deleted = 0;

        foreach ($directories as $dir) {
            if (! is_dir($dir)) {
                continue;
            }

            foreach (File::files($dir) as $file) {
                if ($file->getMTime() < $cutoff) {
                    File::delete($file->getPathname());
                    $deleted++;
                }
            }
        }

        return $deleted;
    }
}

