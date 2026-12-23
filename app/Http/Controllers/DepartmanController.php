<?php

namespace App\Http\Controllers;

use App\Models\Departman;
use App\Models\Kisi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DepartmanController extends Controller
{
    /**
     * Tüm kullanıcıları veya seçili departmandaki kullanıcıları gösterir.
     */
    public function goster(Request $request, ?Departman $departman = null): View
    {
        $veriler = $request->validate([
            'arama' => ['nullable', 'string', 'max:100'],
        ]);
        $perPage = $this->sayfaBasinaSatirSayisi($request);
        $arama = trim($veriler['arama'] ?? '');
        $aranan = Str::lower($arama);

        $departmanlar = Departman::orderBy('departman_ad')->get();

        $aktif = $departman;

        $kisiler = ($aktif ? $aktif->kisiler() : Kisi::query())
            ->with(['departman', 'cihazlar.tur'])
            ->when($aranan !== '', function (Builder $query) use ($aranan): void {
                $aramaDeseni = "%{$aranan}%";

                $query->where(function (Builder $query) use ($aramaDeseni): void {
                    $query->whereRaw("LOWER(ad || ' ' || soyad) LIKE ?", [$aramaDeseni])
                        ->orWhereRaw('LOWER(pozisyon) LIKE ?', [$aramaDeseni])
                        ->orWhereHas('departman', function (Builder $departmanSorgusu) use ($aramaDeseni): void {
                            $departmanSorgusu->whereRaw('LOWER(departman_ad) LIKE ?', [$aramaDeseni]);
                        });
                });
            })
            ->orderBy('ad')
            ->orderBy('soyad')
            ->paginate($perPage)
            ->withQueryString();

        return view('departman.goster', compact('departmanlar', 'aktif', 'kisiler', 'arama', 'perPage'));
    }
}
