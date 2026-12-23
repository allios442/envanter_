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

    Schema::create('isletim_sistemi', function (Blueprint $table) {
        $table->integer('isletim_id')->primary();
        $table->string('isletim_sistemi', 60);
    });

    Schema::create('office_surum', function (Blueprint $table) {
        $table->integer('office_id')->primary();
        $table->string('office_surum', 60);
    });

    Schema::create('cihaz', function (Blueprint $table) {
        $table->integer('etiket')->primary();
        $table->integer('kullanici')->nullable();
        $table->integer('demirbas_turu')->nullable();
        $table->string('marka', 50)->nullable();
        $table->string('model', 50)->nullable();
        $table->string('cpu', 50)->nullable();
        $table->string('hdd', 50)->nullable();
        $table->string('ekran_karti', 50)->nullable();
        $table->string('seri_no', 50)->nullable();
        $table->string('bilgisayar_adi', 50)->nullable();
        $table->boolean('dhcp')->nullable();
        $table->string('ip', 50)->nullable();
        $table->string('lan_mac', 50)->nullable();
        $table->string('wifi_mac', 50)->nullable();
        $table->string('cizim_1', 50)->nullable();
        $table->string('cizim_2', 50)->nullable();
        $table->string('cizim_3', 50)->nullable();
        $table->string('kasa_uzerindeki_etiket', 50)->nullable();
        $table->boolean('netsis')->nullable();
        $table->string('synolog', 50)->nullable();
        $table->boolean('kasper')->nullable();
        $table->integer('office_surum')->nullable();
        $table->string('office_key', 100)->nullable();
        $table->integer('isletim_sistemi')->nullable();
        $table->string('isletim_lisans', 50)->nullable();
        $table->boolean('domaindemi')->nullable();
        $table->string('kullanici_adi', 50)->nullable();
        $table->string('kullanici_sifre', 50)->nullable();
        $table->string('ortak_klasor', 50)->nullable();
        $table->string('durum', 100)->nullable();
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

it('lists device changes grouped by date and excludes other devices', function () {
    DB::table('cihaz')->insert([
        ['etiket' => 101, 'marka' => 'Dell', 'model' => 'Latitude'],
        ['etiket' => 202, 'marka' => 'HP', 'model' => 'ProBook'],
    ]);

    DB::table('cihaz_degisiklik_log')->insert([
        ['etiket' => 101, 'degisiklik_tarihi' => '2026-12-07 10:00:00', 'degistiren' => 'admin', 'islem' => 'DEĞİŞTİ', 'alan' => 'Model', 'eski_deger' => 'A', 'yeni_deger' => 'B'],
        ['etiket' => 101, 'degisiklik_tarihi' => '2026-12-07 11:00:00', 'degistiren' => 'admin', 'islem' => 'DEĞİŞTİ', 'alan' => 'IP', 'eski_deger' => null, 'yeni_deger' => '10.0.0.1'],
        ['etiket' => 101, 'degisiklik_tarihi' => '2026-12-08 09:00:00', 'degistiren' => 'admin', 'islem' => 'DEĞİŞTİ', 'alan' => 'CPU', 'eski_deger' => 'i5', 'yeni_deger' => 'i7'],
        ['etiket' => 202, 'degisiklik_tarihi' => '2026-12-07 12:00:00', 'degistiren' => 'admin', 'islem' => 'DEĞİŞTİ', 'alan' => 'Model', 'eski_deger' => 'X', 'yeni_deger' => 'Y'],
    ]);

    $response = $this->actingAs(new Admin(['name' => 'Test Admin', 'username' => 'admin']), 'admin')
        ->get(route('cihaz.show', 101))
        ->assertOk()
        ->assertSee(route('cihaz.degisiklik', ['cihaz' => 101, 'tarih' => '2026-12-07']), false)
        ->assertSee('Değişiklik Geçmişi')
        ->assertSee('Revizyonlar')
        ->assertDontSee('ProBook');

    expect(substr_count($response->getContent(), '07.12.2026'))->toBe(1);
});

it('shows only the selected device changes for the selected date', function () {
    DB::table('cihaz')->insert([
        ['etiket' => 101, 'marka' => 'Dell', 'model' => 'Current Model', 'cpu' => 'i7'],
        ['etiket' => 202, 'marka' => 'HP', 'model' => 'ProBook', 'cpu' => null],
    ]);

    DB::table('cihaz_degisiklik_log')->insert([
        ['etiket' => 101, 'degisiklik_tarihi' => '2026-12-07 10:00:00', 'degistiren' => 'admin', 'islem' => 'DEĞİŞTİ', 'alan' => 'Model', 'eski_deger' => 'Eski Model', 'yeni_deger' => 'Yeni Model'],
        ['etiket' => 101, 'degisiklik_tarihi' => '2026-12-08 09:00:00', 'degistiren' => 'admin', 'islem' => 'DEĞİŞTİ', 'alan' => 'Model', 'eski_deger' => 'Yeni Model', 'yeni_deger' => 'Current Model'],
        ['etiket' => 101, 'degisiklik_tarihi' => '2026-12-08 09:00:00', 'degistiren' => 'admin', 'islem' => 'DEĞİŞTİ', 'alan' => 'CPU', 'eski_deger' => 'i5', 'yeni_deger' => 'i7'],
        ['etiket' => 202, 'degisiklik_tarihi' => '2026-12-07 11:00:00', 'degistiren' => 'admin', 'islem' => 'DEĞİŞTİ', 'alan' => 'Model', 'eski_deger' => 'Başka Eski', 'yeni_deger' => 'Başka Yeni'],
    ]);

    $this->actingAs(new Admin(['name' => 'Test Admin', 'username' => 'admin']), 'admin')
        ->get(route('cihaz.degisiklik', ['cihaz' => 101, 'tarih' => '2026-12-07']))
        ->assertOk()
        ->assertSee('Cihaz Detayı #101')
        ->assertSee('Yeni Model')
        ->assertSee('Eski Model')
        ->assertSee('i5')
        ->assertSee('gecmis-eski-deger', false)
        ->assertSee('gecmis-yeni-deger', false)
        ->assertDontSee('Current Model')
        ->assertDontSee('i7')
        ->assertDontSee('Başka Eski');
});

it('records each changed device field with a shared revision and admin username', function () {
    DB::table('demirbas_turu')->insert(['demirbas_id' => 1, 'demirbas_turu' => 'Laptop']);
    DB::table('cihaz')->insert([
        'etiket' => 101,
        'demirbas_turu' => 1,
        'marka' => 'Dell',
        'model' => 'Latitude',
        'dhcp' => false,
        'netsis' => false,
        'kasper' => false,
        'domaindemi' => false,
    ]);

    $this->actingAs(new Admin(['name' => 'Test Admin', 'username' => 'test-admin']), 'admin')
        ->put(route('cihaz.update', 101), [
            'demirbas_turu' => 1,
            'marka' => 'Dell',
            'model' => 'Latitude 5440',
            'dhcp' => true,
            'netsis' => false,
            'kasper' => false,
            'domaindemi' => false,
        ])
        ->assertRedirect(route('cihaz.index'));

    $this->assertDatabaseHas('cihaz_degisiklik_log', [
        'etiket' => 101,
        'islem' => 'DEĞİŞTİ',
        'alan' => 'Model',
        'eski_deger' => 'Latitude',
        'yeni_deger' => 'Latitude 5440',
        'degistiren' => 'test-admin',
    ]);
    $this->assertDatabaseHas('cihaz_degisiklik_log', [
        'etiket' => 101,
        'islem' => 'DEĞİŞTİ',
        'alan' => 'DHCP',
        'eski_deger' => '0',
        'yeni_deger' => '1',
        'degistiren' => 'test-admin',
    ]);

    $logs = DB::table('cihaz_degisiklik_log')->orderBy('log_id')->get();
    expect($logs)->toHaveCount(2)
        ->and($logs[0]->revizyon)->toBe($logs[1]->revizyon);
});

it('records newly created devices and protects historical details behind admin authentication', function () {
    DB::table('demirbas_turu')->insert(['demirbas_id' => 1, 'demirbas_turu' => 'Laptop']);

    $this->actingAs(new Admin(['name' => 'Test Admin', 'username' => 'test-admin']), 'admin')
        ->post(route('cihaz.store'), [
            'etiket' => 101,
            'demirbas_turu' => 1,
            'marka' => 'Dell',
            'model' => 'Latitude',
            'dhcp' => false,
            'netsis' => false,
            'kasper' => false,
            'domaindemi' => false,
        ])
        ->assertRedirect(route('cihaz.index'));

    $this->assertDatabaseHas('cihaz_degisiklik_log', [
        'etiket' => 101,
        'islem' => 'EKLENDİ',
        'degistiren' => 'test-admin',
    ]);

    auth('admin')->logout();

    $this->get(route('cihaz.degisiklik', ['cihaz' => 101, 'tarih' => now()->toDateString()]))
        ->assertRedirect(route('login'));
});
