@extends('layouts.app')

@section('baslik', 'Cihaz Detayı')

@section('icerik')
@php
    // Bölüm başlığı => [alan etiketi => değer]
    $bolumler = [
        'Genel Bilgiler' => [
            'Etiket No'              => $cihaz->etiket,
            'Demirbaş Türü'          => $cihaz->tur?->demirbas_turu,
            'Marka'                  => $cihaz->marka,
            'Model'                  => $cihaz->model,
            'Seri No'                => $cihaz->seri_no,
            'Kasa Üzerindeki Etiket' => $cihaz->kasa_uzerindeki_etiket,
            'Kullanıcı'  => $cihaz->kisi?->tam_ad,
            'Departman'  => $cihaz->kisi?->departman?->departman_ad,
        ],
        'Donanım' => [
            'CPU'         => $cihaz->cpu,
            'HDD'         => $cihaz->hdd,
            'Ekran Kartı' => $cihaz->ekran_karti,
        ],
        'Ağ' => [
            'Bilgisayar Adı' => $cihaz->bilgisayar_adi,
            'DHCP'           => $cihaz->dhcp,
            'IP'             => $cihaz->ip,
            'LAN MAC'        => $cihaz->lan_mac,
            'WiFi MAC'       => $cihaz->wifi_mac,
            "Domain'de mi"   => $cihaz->domaindemi,
            'Ortak Klasör'   => $cihaz->ortak_klasor,
        ],
        'Yazılım ve Lisans' => [
            'İşletim Sistemi' => $cihaz->isletim?->isletim_sistemi,
            'İşletim Lisansı' => $cihaz->isletim_lisans,
            'Office Sürümü'   => $cihaz->office?->office_surum,
            'Office Key'      => $cihaz->office_key,
            'Netsis'          => $cihaz->netsis,
            'Kaspersky'       => $cihaz->kasper,
            'Synolog'         => $cihaz->synolog,
        ],
        'Çizim' => [
            'Çizim 1' => $cihaz->cizim_1,
            'Çizim 2' => $cihaz->cizim_2,
            'Çizim 3' => $cihaz->cizim_3,
        ],
    ];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Cihaz Detayı #{{ $cihaz->etiket }}</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('cihaz.edit', $cihaz) }}" class="btn btn-warning">Düzenle</a>
        <a href="{{ route('cihaz.index') }}" class="btn btn-outline-secondary">Listeye Dön</a>
    </div>
</div>

<div class="row g-3">
    @foreach ($bolumler as $baslik => $alanlar)
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header"><strong>{{ $baslik }}</strong></div>
                <table class="table table-sm mb-0">
                    @foreach ($alanlar as $etiket => $deger)
                        <tr>
                            <th class="w-50 fw-normal text-muted">{{ $etiket }}</th>
                            <td>
                                @if (is_bool($deger))
                                    <span class="badge {{ $deger ? 'bg-success' : 'bg-secondary' }}">{{ $deger ? 'Evet' : 'Hayır' }}</span>
                                @else
                                    {{ filled($deger) ? $deger : '-' }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    @endforeach

    {{-- Kullanıcı bilgileri: şifre varsayılan olarak gizli --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header"><strong>Kullanıcı Bilgileri</strong></div>
            <table class="table table-sm mb-0">
                <tr>
                    <th class="w-50 fw-normal text-muted">Kullanıcı Adı</th>
                    <td>{{ filled($cihaz->kullanici_adi) ? $cihaz->kullanici_adi : '-' }}</td>
                </tr>
                <tr>
                    <th class="fw-normal text-muted">Şifre</th>
                    <td>
                        @if (filled($cihaz->kullanici_sifre))
                            <span id="sifre" data-sifre="{{ $cihaz->kullanici_sifre }}">••••••••</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="sifreGoster(this)">Göster</button>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>

<script>
    // Şifreyi göster/gizle
    function sifreGoster(btn) {
        const el = document.getElementById('sifre');
        const aciyor = btn.dataset.acik !== '1';
        el.textContent = aciyor ? el.dataset.sifre : '••••••••';
        btn.textContent = aciyor ? 'Gizle' : 'Göster';
        btn.dataset.acik = aciyor ? '1' : '0';
    }
</script>
@endsection