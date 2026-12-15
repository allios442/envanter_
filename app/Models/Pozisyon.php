<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pozisyon extends Model
{
    protected $table = 'pozisyon';

    protected $primaryKey = 'pozisyon_id';

    public $timestamps = false;

    protected $fillable = ['pozisyon_ad'];

    // kisiler.pozisyon = pozisyon.pozisyon_ad
    public function kisiler(): HasMany
    {
        return $this->hasMany(Kisi::class, 'pozisyon', 'pozisyon_ad');
    }
}
