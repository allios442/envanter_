<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('merhaba', function () {
    $this->comment('merhaba, bu bir test komutudur.');
})->purpose('merhaba komutu');
