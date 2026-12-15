<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IsletimSistemi extends Model
{
    protected $table = 'isletim_sistemi';

    protected $primaryKey = 'isletim_id';

    public $timestamps = false;

    protected $fillable = ['isletim_sistemi'];

    public function cihazlar(): HasMany
    {
        return $this->hasMany(Cihaz::class, 'isletim_sistemi', 'isletim_id');
    }
}
