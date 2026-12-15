<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departman extends Model
{
    protected $table = 'departman';

    protected $primaryKey = 'departman_id';

    public $timestamps = false;

    protected $fillable = ['departman_ad'];

    // Bir departmanda birçok kişi çalışır
    public function kisiler(): HasMany
    {
        return $this->hasMany(Kisi::class, 'departman_id', 'departman_id');
    }
}
