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
        ->assertDontSee('appNavigation')
        ->assertDontSee('navbar-toggler')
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

it('filters devices by department from the fixed filter panel', function () {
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
        ->assertSeeInOrder(['<th>Durum</th>', '<th>Departman</th>', '<th class="text-end">İşlemler</th>'], false)
        ->assertSee('id="cihazFiltreleri"', false)
        ->assertSee('name="departman"', false)
        ->assertSee('name="demirbas_turu"', false)
        ->assertSee('name="arama"', false)
        ->assertSee('name="siralama"', false)
        ->assertDontSee('appNavigation')
        ->assertSee('İşlemler')
        ->assertSee('— Finans', false)
        ->assertSee('101')
        ->assertSee('Atandı')
        ->assertSeeInOrder(['Atandı', '<td>Finans</td>'], false)
        ->assertDontSee('202')
        ->assertDontSee('Boşta')
        ->assertSee('Satış');
});

it('sorts the device inventory by id, user, type, and department', function () {
    DB::table('departman')->insert([
        ['departman_id' => 1, 'departman_ad' => 'Bravo'],
        ['departman_id' => 2, 'departman_ad' => 'Charlie'],
        ['departman_id' => 3, 'departman_ad' => 'Alpha'],
    ]);

    DB::table('kisiler')->insert([
        ['kisi_id' => 1, 'ad' => 'Charlie', 'soyad' => 'Kullanıcı', 'pozisyon' => null, 'departman_id' => 3],
        ['kisi_id' => 2, 'ad' => 'Alice', 'soyad' => 'Kullanıcı', 'pozisyon' => null, 'departman_id' => 2],
        ['kisi_id' => 3, 'ad' => 'Bob', 'soyad' => 'Kullanıcı', 'pozisyon' => null, 'departman_id' => 1],
    ]);

    DB::table('demirbas_turu')->insert([
        ['demirbas_id' => 1, 'demirbas_turu' => 'Alpha'],
        ['demirbas_id' => 2, 'demirbas_turu' => 'Beta'],
        ['demirbas_id' => 3, 'demirbas_turu' => 'Charlie'],
    ]);

    DB::table('cihaz')->insert([
        ['etiket' => 101, 'kullanici' => 1, 'demirbas_turu' => 2],
        ['etiket' => 102, 'kullanici' => 2, 'demirbas_turu' => 3],
        ['etiket' => 103, 'kullanici' => 3, 'demirbas_turu' => 1],
    ]);

    $this->get(route('cihaz.index', ['siralama' => 'etiket']))
        ->assertOk()
        ->assertSeeInOrder(['<strong>101</strong>', '<strong>102</strong>', '<strong>103</strong>'], false);

    $this->get(route('cihaz.index', ['siralama' => 'kullanici']))
        ->assertOk()
        ->assertSeeInOrder(['<strong>102</strong>', '<strong>103</strong>', '<strong>101</strong>'], false);

    $this->get(route('cihaz.index', ['siralama' => 'tur']))
        ->assertOk()
        ->assertSeeInOrder(['<strong>103</strong>', '<strong>101</strong>', '<strong>102</strong>'], false);

    $this->get(route('cihaz.index', ['siralama' => 'departman']))
        ->assertOk()
        ->assertSeeInOrder(['<strong>101</strong>', '<strong>103</strong>', '<strong>102</strong>'], false);
});

it('shows all departments beside the device inventory title when no department is selected', function () {
    DB::table('departman')->insert([
        ['departman_id' => 1, 'departman_ad' => 'Finans'],
    ]);

    $this->get(route('cihaz.index'))
        ->assertOk()
        ->assertSee('— Tüm Departmanlar', false);
});

it('paginates the device inventory using the selected page size', function () {
    DB::table('cihaz')->insert(array_map(
        fn (int $etiket): array => ['etiket' => $etiket],
        range(1001, 1051)
    ));

    $this->actingAs(new Admin(['name' => 'Test Admin', 'username' => 'admin']), 'admin')
        ->get(route('cihaz.index'))
        ->assertOk()
        ->assertSee('1050')
        ->assertDontSee('1051');

    $this->get(route('cihaz.index', ['per_page' => 10]))
        ->assertOk()
        ->assertSee('value="10" selected', false)
        ->assertSee('1010')
        ->assertDontSee('1011');

    $this->get(route('cihaz.index', ['per_page' => 10, 'page' => 2]))
        ->assertOk()
        ->assertSee('1011')
        ->assertDontSee('1001');
});

it('paginates users using the selected page size', function () {
    DB::table('departman')->insert(['departman_id' => 1, 'departman_ad' => 'Finans']);

    $kisiler = [];
    for ($sira = 1; $sira <= 11; $sira++) {
        $kisiler[] = [
            'kisi_id' => $sira,
            'ad' => sprintf('Kullanıcı %02d', $sira),
            'soyad' => 'Test',
            'pozisyon' => null,
            'departman_id' => 1,
        ];
    }

    DB::table('kisiler')->insert($kisiler);

    $this->actingAs(new Admin(['name' => 'Test Admin', 'username' => 'admin']), 'admin')
        ->get(route('departman.goster', ['per_page' => 10]))
        ->assertOk()
        ->assertSee('value="10" selected', false)
        ->assertSee('Kullanıcı 10 Test')
        ->assertDontSee('Kullanıcı 11 Test');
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
        ->assertDontSee('appNavigation')
        ->assertDontSee('navbar-toggler')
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

it('requires administrator login for protected pages and actions', function () {
    foreach ([
        route('cihaz.index'),
        route('cihaz.create'),
        route('departman.goster'),
        route('ayarlar.index'),
    ] as $url) {
        $this->get($url)->assertRedirect(route('login'));
    }

    foreach ([
        route('cihaz.store'),
        route('kisi.store_all'),
        route('ayarlar.export'),
    ] as $url) {
        $this->post($url)->assertRedirect(route('login'));
    }
});
