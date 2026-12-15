<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OfficeSurum extends Model
{
    protected $table = 'office_surum';

    protected $primaryKey = 'office_id';

    public $timestamps = false;

    protected $fillable = ['office_surum'];

    public function cihazlar(): HasMany
    {
        return $this->hasMany(Cihaz::class, 'office_surum', 'office_id');
    }
}
