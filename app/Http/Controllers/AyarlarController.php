<?php

namespace App\Http\Controllers;

use App\Models\Departman;
use App\Services\DatabaseBackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AyarlarController extends Controller
{
    public function index(): View
    {
        $yedekler = collect(Storage::disk('local')->files('database-backups'))
            ->sortDesc()
            ->values();

        return view('ayarlar.index', [
            'departmanlar' => Departman::orderBy('departman_ad')->get(),
            'sonYedek' => $yedekler->first(),
        ]);
    }

    public function export(DatabaseBackupService $databaseBackup): BinaryFileResponse|RedirectResponse
    {
        $relativePath = 'database-exports/'.Str::uuid().'.dump';
        $path = Storage::disk('local')->path($relativePath);

        try {
            $databaseBackup->export($path);
        } catch (RuntimeException $exception) {
            Storage::disk('local')->delete($relativePath);

            return back()->with('hata', $exception->getMessage());
        }

        return response()
            ->download($path, 'envanter-veritabani-'.now()->format('Ymd-His').'.dump')
            ->deleteFileAfterSend(true);
    }

    public function import(Request $request, DatabaseBackupService $databaseBackup): RedirectResponse
    {
        $validated = $request->validate([
            'backup_file' => [
                'required',
                'file',
                'extensions:dump,backup',
                'max:'.config('database-backup.max_upload_kilobytes'),
            ],
            'confirm_text' => ['required', 'in:VERİTABANINI GÜNCELLE'],
            'confirm_backup' => ['accepted'],
        ], [
            'backup_file.extensions' => 'Yalnızca PostgreSQL .dump veya .backup yedeği yükleyin.',
            'confirm_text.in' => 'Devam etmek için onay metnini aynen yazın.',
            'confirm_backup.accepted' => 'Mevcut veritabanının yedekleneceğini onaylamalısınız.',
        ]);

        $uploadedPath = $validated['backup_file']->storeAs(
            'database-imports',
            Str::uuid().'.dump',
            'local'
        );

        if (! is_string($uploadedPath)) {
            throw new RuntimeException('Yüklenen yedek güvenli alana kaydedilemedi.');
        }

        $backupPath = null;
        $backupCreated = false;

        try {
            $databaseBackup->validateArchive(Storage::disk('local')->path($uploadedPath));

            $backupPath = 'database-backups/'.now()->format('Ymd-His').'-'.Str::uuid().'.dump';
            $databaseBackup->export(Storage::disk('local')->path($backupPath));
            $backupCreated = true;
            $databaseBackup->import(Storage::disk('local')->path($uploadedPath));
        } catch (RuntimeException $exception) {
            if ($backupPath !== null && ! $backupCreated) {
                Storage::disk('local')->delete($backupPath);
            }

            return back()->with('hata', $exception->getMessage());
        } finally {
            Storage::disk('local')->delete($uploadedPath);
        }

        return redirect()->route('ayarlar.index')
            ->with('basari', 'Veritabanı güncellendi. İşlem öncesi yedek Ayarlar sayfasından indirilebilir.');
    }

    public function downloadLatestBackup(): StreamedResponse|RedirectResponse
    {
        $yedek = collect(Storage::disk('local')->files('database-backups'))
            ->sortDesc()
            ->first();

        if (! $yedek) {
            return back()->with('hata', 'İndirilebilir bir veritabanı yedeği bulunamadı.');
        }

        return Storage::disk('local')->download($yedek, 'envanter-onceki-veritabani.dump');
    }
}
