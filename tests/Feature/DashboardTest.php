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
    });
});

it('shows device totals by asset type and department on the dashboard', function () {
    DB::table('departman')->insert([
        ['departman_id' => 1, 'departman_ad' => 'Güneş'],
        ['departman_id' => 2, 'departman_ad' => 'Elektronik'],
    ]);

    DB::table('kisiler')->insert([
        ['kisi_id' => 1, 'ad' => 'Ayşe', 'soyad' => 'Demir', 'pozisyon' => null, 'departman_id' => 1],
        ['kisi_id' => 2, 'ad' => 'Can', 'soyad' => 'Yılmaz', 'pozisyon' => null, 'departman_id' => 1],
        ['kisi_id' => 3, 'ad' => 'Ece', 'soyad' => 'Kaya', 'pozisyon' => null, 'departman_id' => 2],
    ]);

    DB::table('demirbas_turu')->insert([
        ['demirbas_id' => 1, 'demirbas_turu' => 'Laptop'],
        ['demirbas_id' => 2, 'demirbas_turu' => 'Monitör'],
        ['demirbas_id' => 3, 'demirbas_turu' => 'Mini PC'],
    ]);

    DB::table('cihaz')->insert([
        ['etiket' => 101, 'kullanici' => 1, 'demirbas_turu' => 1],
        ['etiket' => 102, 'kullanici' => 2, 'demirbas_turu' => 1],
        ['etiket' => 103, 'kullanici' => 2, 'demirbas_turu' => 1],
        ['etiket' => 104, 'kullanici' => 2, 'demirbas_turu' => 2],
        ['etiket' => 105, 'kullanici' => 3, 'demirbas_turu' => 2],
        ['etiket' => 106, 'kullanici' => 3, 'demirbas_turu' => 2],
        ['etiket' => 107, 'kullanici' => 3, 'demirbas_turu' => 3],
    ]);

    $this->actingAs(new Admin(['name' => 'Test Admin', 'username' => 'admin']), 'admin')
        ->get(route('anasayfa'))
        ->assertOk()
        ->assertSee('Toplam cihaz: 7')
        ->assertSee('Laptop: 3 cihaz', false)
        ->assertSee('Monitör: 3 cihaz', false)
        ->assertSee('Güneş: 4 cihaz', false)
        ->assertSee('Elektronik: 3 cihaz', false)
        ->assertSee('Revizyonlar')
        ->assertSee('chart.js@4.4.8/dist/chart.umd.min.js', false)
        ->assertSee('id="assetTypeChart"', false)
        ->assertSee('id="departmentChart"', false);
});

it('opens a device detail page from the sidebar id search', function () {
    DB::table('cihaz')->insert(['etiket' => 101]);

    $this->actingAs(new Admin(['name' => 'Test Admin', 'username' => 'admin']), 'admin')
        ->get(route('cihaz.ara', ['etiket' => 101]))
        ->assertRedirect(route('cihaz.show', 101));
});

it('returns invalid device ids to the dashboard with a validation message', function () {
    $this->actingAs(new Admin(['name' => 'Test Admin', 'username' => 'admin']), 'admin')
        ->from(route('anasayfa'))
        ->get(route('cihaz.ara', ['etiket' => 999]))
        ->assertRedirect(route('anasayfa'))
        ->assertSessionHasErrors('etiket');
});

it('requires administrator login to view the dashboard', function () {
    $this->get(route('anasayfa'))
        ->assertRedirect(route('login'));
});
