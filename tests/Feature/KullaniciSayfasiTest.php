<?php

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
        $table->integer('isletim_sistemi')->nullable();
        $table->string('marka', 50)->nullable();
        $table->string('model', 50)->nullable();
        $table->string('bilgisayar_adi', 50)->nullable();
        $table->string('durum', 100)->nullable();
        $table->string('ip', 50)->nullable();
        $table->string('seri_no', 50)->nullable();
        $table->string('lan_mac', 50)->nullable();
        $table->string('wifi_mac', 50)->nullable();
        $table->string('cpu', 50)->nullable();
        $table->string('kullanici_adi', 50)->nullable();
    });
});

it('shows users from every department on the users page', function () {
    DB::table('departman')->insert([
        ['departman_id' => 1, 'departman_ad' => 'Finans'],
        ['departman_id' => 2, 'departman_ad' => 'Satış'],
    ]);

    DB::table('kisiler')->insert([
        ['kisi_id' => 1, 'ad' => 'Ayşe', 'soyad' => 'Demir', 'pozisyon' => null, 'departman_id' => 1],
        ['kisi_id' => 2, 'ad' => 'Can', 'soyad' => 'Yılmaz', 'pozisyon' => null, 'departman_id' => 2],
    ]);

    $this->get(route('departman.goster'))
        ->assertOk()
        ->assertSee('Kullanıcılar')
        ->assertSee('Cihazlar')
        ->assertSee('Ayarlar')
        ->assertSee('Kişi Ekle')
        ->assertSee('id="kisiEkleModal"', false)
        ->assertSee('Tüm Departmanlar')
        ->assertSee('data-bs-toggle="offcanvas"', false)
        ->assertSee('id="appNavigation"', false)
        ->assertDontSee('Sayfalar')
        ->assertSee('Ayşe Demir')
        ->assertSee('Can Yılmaz')
        ->assertSee('Finans')
        ->assertSee('Satış');
});

it('filters the users page by the selected department', function () {
    DB::table('departman')->insert([
        ['departman_id' => 1, 'departman_ad' => 'Finans'],
        ['departman_id' => 2, 'departman_ad' => 'Satış'],
    ]);

    DB::table('kisiler')->insert([
        ['kisi_id' => 1, 'ad' => 'Ayşe', 'soyad' => 'Demir', 'pozisyon' => null, 'departman_id' => 1],
        ['kisi_id' => 2, 'ad' => 'Can', 'soyad' => 'Yılmaz', 'pozisyon' => null, 'departman_id' => 2],
    ]);

    $this->get(route('departman.goster', 1))
        ->assertOk()
        ->assertSee('Ayşe Demir')
        ->assertDontSee('Can Yılmaz')
        ->assertSee('Satış');
});

it('searches users by full name and position', function () {
    DB::table('departman')->insert([
        ['departman_id' => 1, 'departman_ad' => 'Finans'],
        ['departman_id' => 2, 'departman_ad' => 'Satış'],
    ]);

    DB::table('kisiler')->insert([
        ['kisi_id' => 1, 'ad' => 'Ayşe', 'soyad' => 'Demir', 'pozisyon' => 'Muhasebe Uzmanı', 'departman_id' => 1],
        ['kisi_id' => 2, 'ad' => 'Can', 'soyad' => 'Yılmaz', 'pozisyon' => 'Satış Temsilcisi', 'departman_id' => 2],
    ]);

    $this->get(route('departman.goster', ['arama' => 'Ayşe Demir']))
        ->assertOk()
        ->assertSee('Ayşe Demir')
        ->assertDontSee('Can Yılmaz')
        ->assertSee('value="Ayşe Demir"', false);

    $this->get(route('departman.goster', ['arama' => 'Muhasebe']))
        ->assertOk()
        ->assertSee('Ayşe Demir')
        ->assertDontSee('Can Yılmaz');
});

it('searches by department without leaving the selected department filter', function () {
    DB::table('departman')->insert([
        ['departman_id' => 1, 'departman_ad' => 'Finans'],
        ['departman_id' => 2, 'departman_ad' => 'Satış'],
    ]);

    DB::table('kisiler')->insert([
        ['kisi_id' => 1, 'ad' => 'Ayşe', 'soyad' => 'Demir', 'pozisyon' => null, 'departman_id' => 1],
        ['kisi_id' => 2, 'ad' => 'Can', 'soyad' => 'Yılmaz', 'pozisyon' => null, 'departman_id' => 2],
    ]);

    $this->get(route('departman.goster', ['departman' => 1, 'arama' => 'Finans']))
        ->assertOk()
        ->assertSee('Ayşe Demir')
        ->assertDontSee('Can Yılmaz')
        ->assertSee('action="'.route('departman.goster', 1).'"', false);
});

it('filters devices by department from the sidebar', function () {
    DB::table('departman')->insert([
        ['departman_id' => 1, 'departman_ad' => 'Finans'],
        ['departman_id' => 2, 'departman_ad' => 'Satış'],
    ]);

    DB::table('kisiler')->insert([
        ['kisi_id' => 1, 'ad' => 'Ayşe', 'soyad' => 'Demir', 'pozisyon' => null, 'departman_id' => 1],
        ['kisi_id' => 2, 'ad' => 'Can', 'soyad' => 'Yılmaz', 'pozisyon' => null, 'departman_id' => 2],
    ]);

    DB::table('cihaz')->insert([
        ['etiket' => 101, 'kullanici' => 1, 'demirbas_turu' => null, 'isletim_sistemi' => null, 'marka' => 'A', 'model' => 'X', 'bilgisayar_adi' => null, 'durum' => 'Atandı', 'ip' => null, 'seri_no' => null, 'lan_mac' => null, 'wifi_mac' => null, 'cpu' => null, 'kullanici_adi' => null],
        ['etiket' => 202, 'kullanici' => 2, 'demirbas_turu' => null, 'isletim_sistemi' => null, 'marka' => 'B', 'model' => 'Y', 'bilgisayar_adi' => null, 'durum' => 'Boşta', 'ip' => null, 'seri_no' => null, 'lan_mac' => null, 'wifi_mac' => null, 'cpu' => null, 'kullanici_adi' => null],
    ]);

    $this->get(route('cihaz.index', ['departman' => 1]))
        ->assertOk()
        ->assertSee('ID')
        ->assertSee('Kullanıcı')
        ->assertSee('Tür')
        ->assertSee('Durum')
        ->assertSee('İşlemler')
        ->assertSee('— Finans', false)
        ->assertSee('101')
        ->assertSee('Atandı')
        ->assertDontSee('202')
        ->assertDontSee('Boşta')
        ->assertSee('Satış');
});

it('shows all departments beside the device inventory title when no department is selected', function () {
    DB::table('departman')->insert([
        ['departman_id' => 1, 'departman_ad' => 'Finans'],
    ]);

    $this->get(route('cihaz.index'))
        ->assertOk()
        ->assertSee('— Tüm Departmanlar', false);
});

it('creates a user in the selected department from the all-users page', function () {
    DB::table('departman')->insert([
        ['departman_id' => 1, 'departman_ad' => 'Finans'],
    ]);

    $this->post(route('kisi.store_all'), [
        'ad' => 'Ece',
        'soyad' => 'Kaya',
        'pozisyon' => 'Uzman',
        'departman_id' => 1,
    ])
        ->assertRedirect(route('departman.goster'));

    $this->assertDatabaseHas('kisiler', [
        'ad' => 'Ece',
        'soyad' => 'Kaya',
        'departman_id' => 1,
    ]);
});

it('reopens the add-user dialog after a validation error', function () {
    DB::table('departman')->insert(['departman_id' => 1, 'departman_ad' => 'Finans']);

    $this->from(route('departman.goster'))
        ->post(route('kisi.store_all'), [
            '_form_context' => 'kisi-ekle',
            'ad' => '',
            'soyad' => 'Demir',
            'departman_id' => 1,
        ])
        ->assertRedirect(route('departman.goster'))
        ->assertSessionHasErrors('ad');

    $this->get(route('departman.goster'))
        ->assertOk()
        ->assertSee("bootstrap.Modal.getOrCreateInstance(document.getElementById('kisiEkleModal')).show();", false)
        ->assertSee('id="kisiEkleModal"', false);
});

it('renders device creation and editing forms in detail-style cards', function () {
    DB::table('cihaz')->insert(['etiket' => 101]);

    $this->get(route('cihaz.create'))
        ->assertOk()
        ->assertSee('data-bs-toggle="offcanvas"', false)
        ->assertSee('Genel Bilgiler')
        ->assertSee('Donanım')
        ->assertSee('Yazılım ve Lisans')
        ->assertSee('class="card h-100"', false);

    $this->get(route('cihaz.edit', 101))
        ->assertOk()
        ->assertSee('Cihaz Düzenle #101')
        ->assertSee('Genel Bilgiler')
        ->assertSee('class="card h-100"', false);
});

it('reveals each user\'s devices on demand', function () {
    DB::table('departman')->insert(['departman_id' => 1, 'departman_ad' => 'Finans']);
    DB::table('kisiler')->insert([
        ['kisi_id' => 1, 'ad' => 'Ayşe', 'soyad' => 'Demir', 'pozisyon' => null, 'departman_id' => 1],
        ['kisi_id' => 2, 'ad' => 'Can', 'soyad' => 'Yılmaz', 'pozisyon' => null, 'departman_id' => 1],
    ]);
    DB::table('demirbas_turu')->insert(['demirbas_id' => 1, 'demirbas_turu' => 'Laptop']);
    DB::table('cihaz')->insert([
        'etiket' => 301,
        'kullanici' => 1,
        'demirbas_turu' => 1,
    ]);

    $this->get(route('departman.goster'))
        ->assertOk()
        ->assertSee('Göster (1)')
        ->assertSee('Göster (0)')
        ->assertSee('id="cihazlar1"', false)
        ->assertSee('data-bs-parent="#kullanicilarListesi"', false)
        ->assertSee('<th>Durum</th>', false)
        ->assertSee('301')
        ->assertSee('Laptop')
        ->assertSee('Üzerinde cihaz bulunmuyor.');
});

it('requires administrator login to open database settings', function () {
    $this->get(route('ayarlar.index'))
        ->assertRedirect(route('login'));
});
