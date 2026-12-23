<?php

namespace App\Http\Controllers;

use App\Models\DemirbasTuru;
use App\Models\Departman;
use App\Models\Kisi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RevizyonController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = $this->sayfaBasinaSatirSayisi($request);
        $filtre = $request->validate([
            'kullanici' => ['nullable', 'integer', 'exists:kisiler,kisi_id'],
            'demirbas_turu' => ['nullable', 'integer', 'exists:demirbas_turu,demirbas_id'],
            'departman' => ['nullable', 'integer', 'exists:departman,departman_id'],
            'baslangic' => ['nullable', 'date_format:Y-m-d'],
            'bitis' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:baslangic'],
        ], [
            'kullanici.integer' => 'Kullanıcı seçimi geçersiz.',
            'kullanici.exists' => 'Seçilen kullanıcı bulunamadı.',
            'demirbas_turu.integer' => 'Cihaz türü seçimi geçersiz.',
            'demirbas_turu.exists' => 'Seçilen cihaz türü bulunamadı.',
            'departman.integer' => 'Departman seçimi geçersiz.',
            'departman.exists' => 'Seçilen departman bulunamadı.',
            'baslangic.date_format' => 'Başlangıç tarihi geçerli bir tarih olmalıdır.',
            'bitis.date_format' => 'Bitiş tarihi geçerli bir tarih olmalıdır.',
            'bitis.after_or_equal' => 'Bitiş tarihi, başlangıç tarihinden önce olamaz.',
        ]);

        $revizyonSorgusu = DB::table('cihaz_degisiklik_log as log')
            ->join('cihaz', 'cihaz.etiket', '=', 'log.etiket')
            ->leftJoin('kisiler as kisi', 'kisi.kisi_id', '=', 'cihaz.kullanici')
            ->leftJoin('departman', 'departman.departman_id', '=', 'kisi.departman_id')
            ->leftJoin('demirbas_turu', 'demirbas_turu.demirbas_id', '=', 'cihaz.demirbas_turu')
            ->select([
                'log.etiket',
                'kisi.ad as kullanici_ad',
                'kisi.soyad as kullanici_soyad',
                'demirbas_turu.demirbas_turu as tur_adi',
                'departman.departman_ad as departman_adi',
            ])
            ->selectRaw('DATE(log.degisiklik_tarihi) as tarih')
            ->selectRaw('COUNT(log.log_id) as degisiklik_sayisi')
            ->selectRaw('MAX(log.degisiklik_tarihi) as son_degisiklik')
            ->groupBy(
                'log.etiket',
                DB::raw('DATE(log.degisiklik_tarihi)'),
                'kisi.ad',
                'kisi.soyad',
                'demirbas_turu.demirbas_turu',
                'departman.departman_ad',
            );

        if (filled($filtre['kullanici'] ?? null)) {
            $revizyonSorgusu->where('cihaz.kullanici', $filtre['kullanici']);
        }

        if (filled($filtre['demirbas_turu'] ?? null)) {
            $revizyonSorgusu->where('cihaz.demirbas_turu', $filtre['demirbas_turu']);
        }

        if (filled($filtre['departman'] ?? null)) {
            $revizyonSorgusu->where('kisi.departman_id', $filtre['departman']);
        }

        if (filled($filtre['baslangic'] ?? null)) {
            $revizyonSorgusu->where(
                'log.degisiklik_tarihi',
                '>=',
                Carbon::parse($filtre['baslangic'])->startOfDay()
            );
        }

        if (filled($filtre['bitis'] ?? null)) {
            $revizyonSorgusu->where(
                'log.degisiklik_tarihi',
                '<',
                Carbon::parse($filtre['bitis'])->addDay()->startOfDay()
            );
        }

        $revizyonlar = $revizyonSorgusu
            ->orderByDesc('tarih')
            ->orderByDesc('son_degisiklik')
            ->orderBy('log.etiket')
            ->paginate($perPage)
            ->withQueryString();

        $kullanicilar = Kisi::with('departman')
            ->orderBy('ad')
            ->orderBy('soyad')
            ->get();
        $turler = DemirbasTuru::orderBy('demirbas_turu')->get();
        $departmanlar = Departman::orderBy('departman_ad')->get();

        return view('revizyonlar.index', compact(
            'revizyonlar',
            'filtre',
            'kullanicilar',
            'turler',
            'departmanlar',
            'perPage',
        ));
    }
}
