<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DemirbasTuru extends Model
{
    protected $table = 'demirbas_turu';

    protected $primaryKey = 'demirbas_id';

    public $timestamps = false;

    protected $fillable = ['demirbas_turu'];

    // Bir türün birçok cihazı olabilir: cihaz.demirbas_turu -> demirbas_id
    public function cihazlar(): HasMany
    {
        return $this->hasMany(Cihaz::class, 'demirbas_turu', 'demirbas_id');
    }
}
