<?php

namespace App\Services;

use Illuminate\Contracts\Process\ProcessResult;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use RuntimeException;

class DatabaseBackupService
{
    /**
     * Export the configured PostgreSQL database to a custom-format archive.
     */
    public function export(string $path): void
    {
        $connection = $this->connection();
        File::ensureDirectoryExists(dirname($path));

        $command = [
            config('database-backup.pg_dump'),
            '--format=custom',
            '--no-owner',
            '--no-acl',
            '--file='.$path,
            ...$this->connectionArguments($connection),
        ];

        $this->run($command, $connection, 'Veritabanı dışa aktarılamadı.');

        if (! is_file($path) || filesize($path) === 0) {
            throw new RuntimeException('Dışa aktarma tamamlanamadı: yedek dosyası oluşturulamadı.');
        }
    }

    /**
     * Verify the uploaded archive and ensure it contains the application's tables.
     */
    public function validateArchive(string $path): void
    {
        $connection = $this->connection();
        $result = $this->run([
            config('database-backup.pg_restore'),
            '--list',
            '--restrict-key='.bin2hex(random_bytes(16)),
            $path,
        ], $connection, 'Yedek dosyası okunamadı; PostgreSQL özel biçiminde geçerli bir yedek seçin.');

        foreach (config('database-backup.required_tables') as $table) {
            if (! preg_match('/\bTABLE\s+public\s+'.preg_quote($table, '/').'(?:\s|$)/mi', $result->output())) {
                throw new RuntimeException('Yedek doğrulanamadı: gerekli uygulama tabloları dosyada bulunamadı.');
            }
        }
    }

    /**
     * Restore the archive atomically, replacing objects included in the backup.
     */
    public function import(string $path): void
    {
        $connection = $this->connection();

        $this->run([
            config('database-backup.pg_restore'),
            '--clean',
            '--if-exists',
            '--no-owner',
            '--no-acl',
            '--exit-on-error',
            '--single-transaction',
            ...$this->connectionArguments($connection),
            $path,
        ], $connection, 'Veritabanı güncellenemedi; mevcut veriler işlem içinde korunmuş olmalıdır.');
    }

    /**
     * @return array<string, mixed>
     */
    private function connection(): array
    {
        $connectionName = config('database-backup.connection');
        $connection = config("database.connections.{$connectionName}");

        if (! is_array($connection) || ($connection['driver'] ?? null) !== 'pgsql') {
            throw new RuntimeException('Yedekleme ve geri yükleme yalnızca PostgreSQL bağlantısıyla kullanılabilir.');
        }

        if (blank($connection['database'] ?? null)) {
            throw new RuntimeException('PostgreSQL veritabanı adı yapılandırılmamış.');
        }

        return $connection;
    }

    /**
     * @param  array<string, mixed>  $connection
     * @return list<string>
     */
    private function connectionArguments(array $connection): array
    {
        $arguments = ['--dbname='.$connection['database']];

        foreach ([
            'host' => '--host=',
            'port' => '--port=',
            'username' => '--username=',
        ] as $key => $option) {
            if (filled($connection[$key] ?? null)) {
                $arguments[] = $option.$connection[$key];
            }
        }

        return $arguments;
    }

    /**
     * @param  list<string>  $command
     * @param  array<string, mixed>  $connection
     */
    private function run(array $command, array $connection, string $failureMessage): ProcessResult
    {
        $environment = [
            'PGPASSWORD' => (string) ($connection['password'] ?? ''),
            'PGSSLMODE' => (string) ($connection['sslmode'] ?? 'prefer'),
        ];

        $result = Process::timeout(config('database-backup.timeout'))
            ->env($environment)
            ->run($command);

        if ($result->failed()) {
            $details = implode(' ', array_unique(array_filter([
                trim($result->errorOutput()),
                trim($result->output()),
            ])));
            $message = $failureMessage;

            if ($details !== '') {
                $message .= ' '.$details;
            }

            $message .= ' (çıkış kodu: '.$result->exitCode().')';

            throw new RuntimeException($message);
        }

        return $result;
    }
}
