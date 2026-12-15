{{-- $cihaz yalnızca edit sayfasında vardır; yoksa yeni kayıt demektir --}}
@php
    $c = $cihaz ?? null;
    $yeni = $c === null;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><strong>Genel Bilgiler</strong></div>
            <div class="card-body">
                <div class="row g-3">
                    {{-- Etiket PK olduğu için düzenleme sırasında değiştirilemez --}}
                    <x-input-alan ad="etiket" baslik="Etiket No" tip="number" :deger="$c?->etiket"
                                  :zorunlu="true" :readonly="! $yeni" sutun="col-md-2" min="1" max="32767" />
                    <x-select-alan ad="demirbas_turu" baslik="Demirbaş Türü" :secenekler="$turler"
                                   anahtar="demirbas_id" gorunen="demirbas_turu" :deger="$c?->demirbas_turu"
                                   :zorunlu="true" sutun="col-md-4" />
                    <x-input-alan ad="marka" baslik="Marka" :deger="$c?->marka" :zorunlu="true" sutun="col-md-3" />
                    <x-input-alan ad="model" baslik="Model" :deger="$c?->model" :zorunlu="true" sutun="col-md-3" />
                    <x-input-alan ad="seri_no" baslik="Seri No" :deger="$c?->seri_no" />
                    <x-input-alan ad="kasa_uzerindeki_etiket" baslik="Kasa Üzerindeki Etiket" :deger="$c?->kasa_uzerindeki_etiket" />
                    <x-select-alan ad="kullanici" baslik="Kullanıcı (Kişi)" :secenekler="$kisiler"
                                   anahtar="kisi_id" gorunen="dropdown_ad" :deger="$c?->kullanici" />
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><strong>Donanım</strong></div>
            <div class="card-body">
                <div class="row g-3">
                    <x-input-alan ad="cpu" baslik="CPU" :deger="$c?->cpu" />
                    <x-input-alan ad="hdd" baslik="HDD / Depolama" :deger="$c?->hdd" placeholder="Örn: 512GB SSD" />
                    <x-input-alan ad="ekran_karti" baslik="Ekran Kartı" :deger="$c?->ekran_karti" />
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><strong>Ağ</strong></div>
            <div class="card-body">
                <div class="row g-3">
                    <x-input-alan ad="bilgisayar_adi" baslik="Bilgisayar Adı" :deger="$c?->bilgisayar_adi" />
                    <x-input-alan ad="ip" baslik="IP Adresi" :deger="$c?->ip" placeholder="192.168.1.10" />
                    <x-input-alan ad="ortak_klasor" baslik="Ortak Klasör" :deger="$c?->ortak_klasor" />
                    <x-input-alan ad="lan_mac" baslik="LAN MAC" :deger="$c?->lan_mac" />
                    <x-input-alan ad="wifi_mac" baslik="WiFi MAC" :deger="$c?->wifi_mac" />
                    <x-onay-alan ad="dhcp" baslik="DHCP" :deger="$c?->dhcp" />
                    <x-onay-alan ad="domaindemi" baslik="Domain'de" :deger="$c?->domaindemi" />
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><strong>Yazılım ve Lisans</strong></div>
            <div class="card-body">
                <div class="row g-3">
                    <x-select-alan ad="isletim_sistemi" baslik="İşletim Sistemi" :secenekler="$isletimler"
                                   anahtar="isletim_id" gorunen="isletim_sistemi" :deger="$c?->isletim_sistemi" sutun="col-md-6" />
                    <x-input-alan ad="isletim_lisans" baslik="İşletim Sistemi Lisansı" :deger="$c?->isletim_lisans" sutun="col-md-6" />
                    <x-select-alan ad="office_surum" baslik="Office Sürümü" :secenekler="$officeler"
                                   anahtar="office_id" gorunen="office_surum" :deger="$c?->office_surum" sutun="col-md-6" />
                    <x-input-alan ad="office_key" baslik="Office Key" :deger="$c?->office_key" sutun="col-md-6" />
                    <x-input-alan ad="synolog" baslik="Synolog" :deger="$c?->synolog" />
                    <x-onay-alan ad="netsis" baslik="Netsis" :deger="$c?->netsis" />
                    <x-onay-alan ad="kasper" baslik="Kaspersky" :deger="$c?->kasper" />
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><strong>Çizim</strong></div>
            <div class="card-body">
                <div class="row g-3">
                    <x-input-alan ad="cizim_1" baslik="Çizim 1" :deger="$c?->cizim_1" />
                    <x-input-alan ad="cizim_2" baslik="Çizim 2" :deger="$c?->cizim_2" />
                    <x-input-alan ad="cizim_3" baslik="Çizim 3" :deger="$c?->cizim_3" />
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><strong>Kullanıcı Bilgileri</strong></div>
            <div class="card-body">
                <div class="row g-3">
                    {{-- Tarayıcının kayıtlı şifreyi forma doldurmasını engeller. --}}
                    <x-input-alan ad="kullanici_adi" baslik="Kullanıcı Adı" :deger="$c?->kullanici_adi"
                                  sutun="col-md-6" autocomplete="off" />
                    <x-input-alan ad="kullanici_sifre" baslik="Kullanıcı Şifresi" tip="password" :deger="$c?->kullanici_sifre"
                                  sutun="col-md-6" autocomplete="new-password" />
                </div>
            </div>
        </div>
    </div>
</div>