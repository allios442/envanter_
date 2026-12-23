<?php

use App\Models\Admin;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    Schema::create('departman', function (Blueprint $table) {
        $table->integer('departman_id')->primary();
        $table->string('departman_ad', 60);
    });

    Schema::create('kisiler', function (Blueprint $table) {
        $table->integer('kisi_id')->primary();
        $table->string('ad', 50);
        $table->string('soyad', 50);
        $table->string('pozisyon', 70)->nullable();
        $table->integer('departman_id');
    });

    Schema::create('demirbas_turu', function (Blueprint $table) {
        $table->integer('demirbas_id')->primary();
        $table->string('demirbas_turu', 60);
    });

    Schema::create('cihaz', function (Blueprint $table) {
        $table->integer('etiket')->primary();
        $table->integer('kullanici')->nullable();
        $table->integer('demirbas_turu')->nullable();
        $table->string('marka', 50)->nullable();
        $table->string('model', 50)->nullable();
    });

    Schema::create('cihaz_degisiklik_log', function (Blueprint $table) {
        $table->increments('log_id');
        $table->integer('etiket');
        $table->dateTime('degisiklik_tarihi', 3);
        $table->string('degistiren', 100);
        $table->string('islem', 20);
        $table->string('alan', 100)->nullable();
        $table->text('eski_deger')->nullable();
        $table->text('yeni_deger')->nullable();
        $table->string('sekme', 100)->nullable();
        $table->string('revizyon', 20)->nullable();
    });
});

it('filters revision records by device user, type, department, and date range', function () {
    DB::table('departman')->insert([
        ['departman_id' => 10, 'departman_ad' => 'Finans'],
        ['departman_id' => 20, 'departman_ad' => 'Destek'],
    ]);

    DB::table('kisiler')->insert([
        ['kisi_id' => 1, 'ad' => 'Ada', 'soyad' => 'Yılmaz', 'pozisyon' => null, 'departman_id' => 10],
        ['kisi_id' => 2, 'ad' => 'Can', 'soyad' => 'Demir', 'pozisyon' => null, 'departman_id' => 20],
    ]);

    DB::table('demirbas_turu')->insert([
        ['demirbas_id' => 1, 'demirbas_turu' => 'Laptop'],
        ['demirbas_id' => 2, 'demirbas_turu' => 'Yazıcı'],
    ]);

    DB::table('cihaz')->insert([
        ['etiket' => 101, 'kullanici' => 1, 'demirbas_turu' => 1, 'marka' => 'Dell', 'model' => 'Latitude'],
        ['etiket' => 202, 'kullanici' => 2, 'demirbas_turu' => 2, 'marka' => 'HP', 'model' => 'LaserJet'],
    ]);

    DB::table('cihaz_degisiklik_log')->insert([
        [
            'etiket' => 101,
            'degisiklik_tarihi' => '2026-12-01 09:00:00',
            'degistiren' => 'admin',
            'islem' => 'DEĞİŞTİ',
            'alan' => 'Model',
            'eski_deger' => 'Eski Model',
            'yeni_deger' => 'Yeni Model',
        ],
        [
            'etiket' => 101,
            'degisiklik_tarihi' => '2026-12-02 10:00:00',
            'degistiren' => 'admin',
            'islem' => 'DEĞİŞTİ',
            'alan' => 'Kullanıcı Şifresi',
            'eski_deger' => 'old-secret-value',
            'yeni_deger' => 'new-secret-value',
        ],
        [
            'etiket' => 101,
            'degisiklik_tarihi' => '2026-12-02 10:05:00',
            'degistiren' => 'admin',
            'islem' => 'DEĞİŞTİ',
            'alan' => 'Model',
            'eski_deger' => 'Latitude',
            'yeni_deger' => 'Latitude 5440',
        ],
        [
            'etiket' => 202,
            'degisiklik_tarihi' => '2026-12-02 11:00:00',
            'degistiren' => 'admin',
            'islem' => 'DEĞİŞTİ',
            'alan' => 'Model',
            'eski_deger' => 'Old Printer',
            'yeni_deger' => 'New Printer',
        ],
    ]);

    $this->actingAs(new Admin(['name' => 'Test Admin', 'username' => 'admin']), 'admin')
        ->get(route('revizyonlar.index', [
            'kullanici' => 1,
            'demirbas_turu' => 1,
            'departman' => 10,
            'baslangic' => '2026-12-01',
            'bitis' => '2026-12-02',
        ]))
        ->assertOk()
        ->assertSee('Cihazlar')
        ->assertSee('Kullanıcılar')
        ->assertSee('Ayarlar')
        ->assertSee('Revizyonlar')
        ->assertSee('#101')
        ->assertSee('1 değişiklik')
        ->assertSee('2 değişiklik')
        ->assertDontSee('#202')
        ->assertDontSee('old-secret-value')
        ->assertDontSee('new-secret-value');
});

it('orders revision records from newest to oldest', function () {
    DB::table('cihaz')->insert(['etiket' => 101]);
    DB::table('cihaz_degisiklik_log')->insert([
        [
            'etiket' => 101,
            'degisiklik_tarihi' => '2026-12-01 09:00:00',
            'degistiren' => 'admin',
            'islem' => 'DEĞİŞTİ',
            'alan' => 'Model',
            'eski_deger' => 'old',
            'yeni_deger' => 'older-change',
        ],
        [
            'etiket' => 101,
            'degisiklik_tarihi' => '2026-12-03 09:00:00',
            'degistiren' => 'admin',
            'islem' => 'DEĞİŞTİ',
            'alan' => 'Model',
            'eski_deger' => 'older-change',
            'yeni_deger' => 'newer-change',
        ],
    ]);

    $response = $this->actingAs(new Admin(['name' => 'Test Admin', 'username' => 'admin']), 'admin')
        ->get(route('revizyonlar.index'))
        ->assertOk();

    $html = $response->getContent();

    expect(strpos($html, '03.12.2026'))->toBeLessThan(strpos($html, '01.12.2026'));
});

it('limits revision groups to the selected page size', function () {
    DB::table('cihaz')->insert(['etiket' => 101]);

    $degisiklikler = [];
    for ($gun = 1; $gun <= 11; $gun++) {
        $degisiklikler[] = [
            'etiket' => 101,
            'degisiklik_tarihi' => sprintf('2026-12-%02d 09:00:00', $gun),
            'degistiren' => 'admin',
            'islem' => 'DEĞİŞTİ',
            'alan' => 'Model',
            'eski_deger' => 'Önceki',
            'yeni_deger' => 'Sonraki',
        ];
    }

    DB::table('cihaz_degisiklik_log')->insert($degisiklikler);

    $this->actingAs(new Admin(['name' => 'Test Admin', 'username' => 'admin']), 'admin')
        ->get(route('revizyonlar.index', ['per_page' => 10]))
        ->assertOk()
        ->assertSee('value="10" selected', false)
        ->assertSee('11.12.2026')
        ->assertDontSee('01.12.2026');
});

it('rejects page sizes outside the available options', function () {
    $this->actingAs(new Admin(['name' => 'Test Admin', 'username' => 'admin']), 'admin')
        ->get(route('revizyonlar.index', ['per_page' => 5]))
        ->assertInvalid([
            'per_page' => 'Sayfa başına satır sayısı 10, 20, 50 veya 100 olmalıdır.',
        ]);
});

it('rejects a date range whose end is before its start', function () {
    $this->actingAs(new Admin(['name' => 'Test Admin', 'username' => 'admin']), 'admin')
        ->get(route('revizyonlar.index', [
            'baslangic' => '2026-12-03',
            'bitis' => '2026-12-01',
        ]))
        ->assertInvalid([
            'bitis' => 'Bitiş tarihi, başlangıç tarihinden önce olamaz.',
        ]);
});

it('requires administrator login to view revision records', function () {
    $this->get(route('revizyonlar.index'))
        ->assertRedirect(route('login'));
});
