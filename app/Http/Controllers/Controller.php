<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    protected function sayfaBasinaSatirSayisi(Request $request): int
    {
        $validated = $request->validate([
            'per_page' => ['nullable', 'integer', 'in:10,20,50,100'],
        ], [
            'per_page.integer' => 'Sayfa başına satır sayısı geçersiz.',
            'per_page.in' => 'Sayfa başına satır sayısı 10, 20, 50 veya 100 olmalıdır.',
        ]);

        return (int) ($validated['per_page'] ?? 50);
    }
}
