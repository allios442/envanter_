<?php

namespace App\Http\Controllers;

use App\Models\Departman;
use Illuminate\View\View;

class DepartmanController extends Controller
{
    /**
     * Departman sekmeleri + seçili departmanın kişileri.
     * {departman} verilmezse ilk departman açılır.
     */
    public function goster(?Departman $departman = null): View
    {
        // Sekmeler: her departman ve kişi sayısı
        $departmanlar = Departman::withCount('kisiler')->orderBy('departman_ad')->get();

        $aktif = $departman ?? $departmanlar->first();

        // Seçili departmanın kişileri ve her kişinin cihazları (N+1 önlemek için with)
        $kisiler = $aktif
            ? $aktif->kisiler()->with('cihazlar.tur')->orderBy('ad')->orderBy('soyad')->get()
            : collect();

        return view('departman.goster', compact('departmanlar', 'aktif', 'kisiler'));
    }
}