<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CihazDegisiklikLog extends Model
{
    protected $table = 'cihaz_degisiklik_log';

    protected $primaryKey = 'log_id';

    public $timestamps = false;

    protected $fillable = [
        'etiket',
        'degisiklik_tarihi',
        'degistiren',
        'islem',
        'alan',
        'eski_deger',
        'yeni_deger',
        'sekme',
        'revizyon',
    ];

    protected $casts = [
        'degisiklik_tarihi' => 'datetime',
    ];
}
