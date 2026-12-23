<?php

namespace App\Http\Controllers;

use App\Models\Cihaz;
use App\Models\Departman;
use App\Models\Kisi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KisiController extends Controller
{
    /**
     * Seçili departmandan veya tüm kullanıcılar sayfasından yeni kişi ekler.
     */
    public function store(Request $request, ?Departman $departman = null): RedirectResponse
    {
        $veri = $this->dogrula($request);
        $veri['departman_id'] = $departman?->departman_id ?? $request->validate([
            'departman_id' => ['required', 'integer', 'exists:departman,departman_id'],
        ])['departman_id'];

        Kisi::create($veri);

        $redirect = $departman
            ? redirect()->route('departman.goster', $departman)
            : redirect()->route('departman.goster');

        return $redirect->with('basari', 'Kişi eklendi.');
    }

    /**
     * Kullanıcıyı günceller ve tüm kullanıcılar görünümündeki liste bağlamını korur.
     */
    public function update(Request $request, Kisi $kisi): RedirectResponse
    {
        $veri = $this->dogrula($request);
        $veri['departman_id'] = $request->validate([
            'departman_id' => ['required', 'integer', 'exists:departman,departman_id'],
        ])['departman_id'];

        $kisi->update($veri);

        $redirect = $request->boolean('tum_departmanlar')
            ? redirect()->route('departman.goster')
            : redirect()->route('departman.goster', $kisi->departman_id);

        return $redirect->with('basari', 'Kişi güncellendi.');
    }

    /**
     * Kişiyi siler. Üzerindeki cihazlar silinmez, "atanmamış" duruma getirilir.
     */
    public function destroy(Request $request, Kisi $kisi): RedirectResponse
    {
        $departmanId = $kisi->departman_id;

        DB::transaction(function () use ($kisi) {
            Cihaz::where('kullanici', $kisi->kisi_id)
                ->get()
                ->each(fn (Cihaz $cihaz) => $cihaz->update(['kullanici' => null]));
            $kisi->delete();
        });

        $redirect = $request->boolean('tum_departmanlar')
            ? redirect()->route('departman.goster')
            : redirect()->route('departman.goster', $departmanId);

        return $redirect->with('basari', 'Kişi silindi, cihazları atanmamış duruma alındı.');
    }

    private function dogrula(Request $request): array
    {
        return $request->validate([
            'ad' => ['required', 'string', 'max:50'],
            'soyad' => ['required', 'string', 'max:50'],
            'pozisyon' => ['nullable', 'string', 'max:70'],
        ], [
            'ad.required' => 'Ad alanı zorunludur.',
            'soyad.required' => 'Soyad alanı zorunludur.',
            'max' => ':attribute en fazla :max karakter olabilir.',
        ]);
    }
}
