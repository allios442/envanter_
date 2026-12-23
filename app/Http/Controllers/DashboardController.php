<?php

namespace App\Http\Controllers;

use App\Models\Cihaz;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $cihazSayisi = Cihaz::count();

        $turDagilimi = DB::table('cihaz')
            ->join('demirbas_turu', 'cihaz.demirbas_turu', '=', 'demirbas_turu.demirbas_id')
            ->select('demirbas_turu.demirbas_turu as etiket')
            ->selectRaw('COUNT(cihaz.etiket) as cihaz_sayisi')
            ->groupBy('demirbas_turu.demirbas_id', 'demirbas_turu.demirbas_turu')
            ->orderByDesc('cihaz_sayisi')
            ->orderBy('demirbas_turu.demirbas_turu')
            ->limit(8)
            ->get();

        $departmanDagilimi = DB::table('cihaz')
            ->join('kisiler', 'cihaz.kullanici', '=', 'kisiler.kisi_id')
            ->join('departman', 'kisiler.departman_id', '=', 'departman.departman_id')
            ->select('departman.departman_ad as etiket')
            ->selectRaw('COUNT(cihaz.etiket) as cihaz_sayisi')
            ->groupBy('departman.departman_id', 'departman.departman_ad')
            ->orderByDesc('cihaz_sayisi')
            ->orderBy('departman.departman_ad')
            ->get();

        $turGrafikVerisi = $turDagilimi->map(fn (object $tur): array => [
            'etiket' => $tur->etiket,
            'sayi' => (int) $tur->cihaz_sayisi,
        ])->values()->all();

        $departmanGrafikVerisi = $departmanDagilimi->map(fn (object $departman): array => [
            'etiket' => $departman->etiket,
            'sayi' => (int) $departman->cihaz_sayisi,
        ])->values()->all();

        return view('dashboard', compact(
            'cihazSayisi',
            'turDagilimi',
            'departmanDagilimi',
            'turGrafikVerisi',
            'departmanGrafikVerisi',
        ));
    }
}
