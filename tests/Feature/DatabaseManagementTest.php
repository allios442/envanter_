<?php

use App\Services\DatabaseBackupService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Schema::create('admins', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('username')->unique();
        $table->string('email')->nullable()->unique();
        $table->string('password');
        $table->rememberToken();
        $table->timestamps();
    });

    Schema::create('departman', function (Blueprint $table) {
        $table->integer('departman_id')->primary();
        $table->string('departman_ad', 60);
    });
});

it('allows visitors to open settings without administrator authentication', function () {
    $this->get(route('ayarlar.index'))
        ->assertOk()
        ->assertSee('Veritabanını dışa aktar');
});

it('does not expose administrator login endpoints', function () {
    $this->get('/admin/giris')->assertNotFound();
    $this->post('/admin/giris')->assertNotFound();
});

it('creates administrator accounts with a username from the console', function () {
    $this->artisan('app:create-admin', [
        'username' => 'yedek-yoneticisi',
        '--name' => 'Envanter Yöneticisi',
    ])
        ->expectsQuestion('Password (minimum 6 characters)', '123456')
        ->assertExitCode(0);

    $this->assertDatabaseHas('admins', [
        'name' => 'Envanter Yöneticisi',
        'username' => 'yedek-yoneticisi',
        'email' => null,
    ]);
});

it('rejects administrator passwords shorter than six characters', function () {
    $this->artisan('app:create-admin', [
        'username' => 'yedek-yoneticisi',
        '--name' => 'Envanter Yöneticisi',
    ])
        ->expectsQuestion('Password (minimum 6 characters)', '12345')
        ->assertExitCode(1);

    $this->assertDatabaseMissing('admins', [
        'username' => 'yedek-yoneticisi',
    ]);
});

it('requires an exact overwrite confirmation before importing a backup', function () {
    Storage::fake('local');

    $backupService = Mockery::mock(DatabaseBackupService::class);
    $backupService->shouldNotReceive('validateArchive');
    $backupService->shouldNotReceive('export');
    $backupService->shouldNotReceive('import');
    $this->instance(DatabaseBackupService::class, $backupService);

    $this->from(route('ayarlar.index'))
        ->post(route('ayarlar.import'), [
            'backup_file' => UploadedFile::fake()->create('inventory.dump', 1),
            'confirm_text' => 'GÜNCELLE',
        ])
        ->assertInvalid(['confirm_text', 'confirm_backup']);
});

it('backs up the current database before importing a validated archive', function () {
    Storage::fake('local');

    $backupService = Mockery::mock(DatabaseBackupService::class);
    $backupService->shouldReceive('validateArchive')->once()->ordered();
    $backupService->shouldReceive('export')
        ->once()
        ->ordered()
        ->andReturnUsing(function (string $path): void {
            File::ensureDirectoryExists(dirname($path));
            file_put_contents($path, 'pre-import backup');
        });
    $backupService->shouldReceive('import')->once()->ordered();
    $this->instance(DatabaseBackupService::class, $backupService);

    $this->post(route('ayarlar.import'), [
        'backup_file' => UploadedFile::fake()->create('inventory.dump', 1),
        'confirm_text' => 'VERİTABANINI GÜNCELLE',
        'confirm_backup' => '1',
    ])
        ->assertRedirect(route('ayarlar.index'))
        ->assertSessionHas('basari');

    expect(Storage::disk('local')->files('database-backups'))->toHaveCount(1)
        ->and(Storage::disk('local')->files('database-imports'))->toBeEmpty();
});

it('keeps the automatic backup and reports a failed restore', function () {
    Storage::fake('local');

    $backupService = Mockery::mock(DatabaseBackupService::class);
    $backupService->shouldReceive('validateArchive')->once()->ordered();
    $backupService->shouldReceive('export')
        ->once()
        ->ordered()
        ->andReturnUsing(function (string $path): void {
            File::ensureDirectoryExists(dirname($path));
            file_put_contents($path, 'pre-import backup');
        });
    $backupService->shouldReceive('import')
        ->once()
        ->ordered()
        ->andThrow(new RuntimeException('Restore failed.'));
    $this->instance(DatabaseBackupService::class, $backupService);

    $this->from(route('ayarlar.index'))
        ->post(route('ayarlar.import'), [
            'backup_file' => UploadedFile::fake()->create('inventory.dump', 1),
            'confirm_text' => 'VERİTABANINI GÜNCELLE',
            'confirm_backup' => '1',
        ])
        ->assertRedirect(route('ayarlar.index'))
        ->assertSessionHas('hata', 'Restore failed.');

    expect(Storage::disk('local')->files('database-backups'))->toHaveCount(1)
        ->and(Storage::disk('local')->files('database-imports'))->toBeEmpty();
});

it('removes incomplete automatic backups when export fails before restore', function () {
    Storage::fake('local');

    $backupService = Mockery::mock(DatabaseBackupService::class);
    $backupService->shouldReceive('validateArchive')->once()->ordered();
    $backupService->shouldReceive('export')
        ->once()
        ->ordered()
        ->andReturnUsing(function (string $path): void {
            File::ensureDirectoryExists(dirname($path));
            file_put_contents($path, 'partial backup');

            throw new RuntimeException('Backup failed.');
        });
    $backupService->shouldNotReceive('import');
    $this->instance(DatabaseBackupService::class, $backupService);

    $this->from(route('ayarlar.index'))
        ->post(route('ayarlar.import'), [
            'backup_file' => UploadedFile::fake()->create('inventory.dump', 1),
            'confirm_text' => 'VERİTABANINI GÜNCELLE',
            'confirm_backup' => '1',
        ])
        ->assertRedirect(route('ayarlar.index'))
        ->assertSessionHas('hata', 'Backup failed.');

    expect(Storage::disk('local')->files('database-backups'))->toBeEmpty()
        ->and(Storage::disk('local')->files('database-imports'))->toBeEmpty();
});

it('downloads a database export without an administrator login', function () {
    Storage::fake('local');

    $backupService = Mockery::mock(DatabaseBackupService::class);
    $backupService->shouldReceive('export')
        ->once()
        ->andReturnUsing(function (string $path): void {
            File::ensureDirectoryExists(dirname($path));
            file_put_contents($path, 'database archive');
        });
    $this->instance(DatabaseBackupService::class, $backupService);

    $this->post(route('ayarlar.export'))
        ->assertDownload();
});

it('allows visitors to download the most recent pre-import backup', function () {
    Storage::fake('local');
    Storage::disk('local')->put('database-backups/20261215-100000.dump', 'database archive');

    $this->get(route('ayarlar.backup'))
        ->assertDownload('envanter-onceki-veritabani.dump');
});

it('does not expose an administrator logout endpoint', function () {
    $this->post('/admin/cikis')->assertNotFound();
});

it('exports and restores PostgreSQL custom-format archives with a single transaction', function () {
    Storage::fake('local');
    config([
        'database-backup.connection' => 'pgsql',
        'database-backup.pg_dump' => 'pg_dump',
        'database-backup.pg_restore' => 'pg_restore',
        'database.connections.pgsql.driver' => 'pgsql',
        'database.connections.pgsql.database' => 'inventory_test',
        'database.connections.pgsql.username' => 'inventory_user',
        'database.connections.pgsql.password' => 'test-password',
    ]);

    $requiredTables = [
        'cihaz',
        'departman',
        'demirbas_turu',
        'isletim_sistemi',
        'kisiler',
        'office_surum',
    ];
    $archiveListing = collect($requiredTables)
        ->map(fn (string $table): string => "; 1259 12345 TABLE public {$table} postgres")
        ->implode("\n");

    Process::fake(function ($process) use ($archiveListing) {
        $command = $process->command;

        if ($command[0] === 'pg_dump') {
            $fileArgument = collect($command)->first(fn (string $argument): bool => str_starts_with($argument, '--file='));
            file_put_contents(substr($fileArgument, strlen('--file=')), 'custom database archive');

            return 0;
        }

        if ($command[0] === 'pg_restore' && in_array('--list', $command, true)) {
            return $archiveListing;
        }

        return 0;
    });

    $archivePath = Storage::disk('local')->path('database-exports/inventory.dump');
    $service = app(DatabaseBackupService::class);
    $service->export($archivePath);
    $service->validateArchive($archivePath);
    $service->import($archivePath);

    expect(file_get_contents($archivePath))->toBe('custom database archive');

    Process::assertRanTimes(fn ($process): bool => $process->command[0] === 'pg_dump', 1);
    Process::assertRan(fn ($process): bool => $process->command[0] === 'pg_restore'
        && in_array('--list', $process->command, true)
        && collect($process->command)->contains(fn (string $argument): bool => preg_match(
            '/^--restrict-key=[a-f0-9]{32}$/',
            $argument
        ) === 1));
    Process::assertRan(fn ($process): bool => $process->command[0] === 'pg_restore'
        && in_array('--single-transaction', $process->command, true)
        && in_array('--clean', $process->command, true));
});

it('rejects PostgreSQL archives that omit required application tables', function () {
    config([
        'database-backup.connection' => 'pgsql',
        'database-backup.pg_restore' => 'pg_restore',
        'database.connections.pgsql.driver' => 'pgsql',
        'database.connections.pgsql.database' => 'inventory_test',
    ]);
    Process::fake(fn () => '; 1259 12345 TABLE public unrelated postgres');

    expect(fn () => app(DatabaseBackupService::class)->validateArchive('inventory.dump'))
        ->toThrow(RuntimeException::class, 'Yedek doğrulanamadı');

    Process::assertRanTimes(fn (): bool => true, 1);
});

it('preserves both output streams and the exit code when a PostgreSQL tool fails', function () {
    Storage::fake('local');
    config([
        'database-backup.connection' => 'pgsql',
        'database-backup.pg_dump' => 'pg_dump',
        'database.connections.pgsql.driver' => 'pgsql',
        'database.connections.pgsql.database' => 'inventory_test',
    ]);

    Process::fake(fn () => Process::result(
        output: 'connection refused',
        errorOutput: 'pg_dump: hata:',
        exitCode: 1,
    ));

    $archivePath = Storage::disk('local')->path('database-exports/failure.dump');

    expect(fn () => app(DatabaseBackupService::class)->export($archivePath))
        ->toThrow(
            RuntimeException::class,
            'Veritabanı dışa aktarılamadı. pg_dump: hata: connection refused (çıkış kodu: 1)'
        );
});
