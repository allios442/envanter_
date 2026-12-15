<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kisi extends Model
{
    protected $table = 'kisiler';

    protected $primaryKey = 'kisi_id';

    public $timestamps = false;

    protected $fillable = ['ad', 'soyad', 'pozisyon', 'departman_id'];

    // Kişi -> Departman
    public function departman(): BelongsTo
    {
        return $this->belongsTo(Departman::class, 'departman_id', 'departman_id');
    }

    // Kişinin kullandığı cihazlar: cihaz.kullanici -> kisiler.kisi_id
    public function cihazlar(): HasMany
    {
        return $this->hasMany(Cihaz::class, 'kullanici', 'kisi_id');
    }

    // $kisi->tam_ad şeklinde kullanılır (dropdown ve listelerde)
    public function getTamAdAttribute(): string
    {
        return trim("{$this->ad} {$this->soyad}");
    }

    // Dropdown'larda "Ahmet Yılmaz (Muhasebe)" olarak görünür
    public function getDropdownAdAttribute(): string
    {
        $departman = $this->departman?->departman_ad;

        return $departman ? "{$this->tam_ad} ({$departman})" : $this->tam_ad;
    }
}
