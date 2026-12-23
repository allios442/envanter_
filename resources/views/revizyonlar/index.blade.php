@extends('layouts.app')

@section('baslik', 'Revizyon Kayıtları')

@push('stiller')
<style>
</style>
@endpush

@section('icerik')
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-1">Revizyon Kayıtları</h1>
        <p class="text-muted mb-0">Cihazlarda yapılan değişiklikler, en yeniden eskiye sıralanır.</p>
    </div>
    <span class="badge text-bg-secondary">{{ $revizyonlar->total() }} cihaz/tarih kaydı</span>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="GET" action="{{ route('revizyonlar.index') }}" class="card mb-4">
    <div class="card-header fw-semibold">Filtreler</div>
    <div class="card-body">
        <input type="hidden" name="per_page" value="{{ $perPage }}">
        <div class="row g-3 align-items-end">
            <div class="col-sm-6 col-xl-3">
                <label for="revizyonKullanici" class="form-label">Kullanıcı</label>
                <select id="revizyonKullanici" name="kullanici" class="form-select">
                    <option value="">Tüm kullanıcılar</option>
                    @foreach ($kullanicilar as $kisi)
                        <option value="{{ $kisi->kisi_id }}"
                            @selected((string) ($filtre['kullanici'] ?? '') === (string) $kisi->kisi_id)>
                            {{ $kisi->tam_ad }}
                        </option>
                    @endforeach
                </select>
                @error('kullanici')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-sm-6 col-xl-3">
                <label for="revizyonTur" class="form-label">Cihaz türü</label>
                <select id="revizyonTur" name="demirbas_turu" class="form-select">
                    <option value="">Tüm türler</option>
                    @foreach ($turler as $tur)
                        <option value="{{ $tur->demirbas_id }}"
                            @selected((string) ($filtre['demirbas_turu'] ?? '') === (string) $tur->demirbas_id)>
                            {{ $tur->demirbas_turu }}
                        </option>
                    @endforeach
                </select>
                @error('demirbas_turu')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-sm-6 col-xl-3">
                <label for="revizyonDepartman" class="form-label">Departman</label>
                <select id="revizyonDepartman" name="departman" class="form-select">
                    <option value="">Tüm departmanlar</option>
                    @foreach ($departmanlar as $departman)
                        <option value="{{ $departman->departman_id }}"
                            @selected((string) ($filtre['departman'] ?? '') === (string) $departman->departman_id)>
                            {{ $departman->departman_ad }}
                        </option>
                    @endforeach
                </select>
                @error('departman')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-sm-6 col-xl-3">
                <label for="revizyonBaslangic" class="form-label">Başlangıç tarihi</label>
                <input id="revizyonBaslangic" type="date" name="baslangic" class="form-control"
                       value="{{ $filtre['baslangic'] ?? '' }}">
                @error('baslangic')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-sm-6 col-xl-3">
                <label for="revizyonBitis" class="form-label">Bitiş tarihi</label>
                <input id="revizyonBitis" type="date" name="bitis" class="form-control"
                       value="{{ $filtre['bitis'] ?? '' }}">
                @error('bitis')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-sm-6 col-xl-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-grow-1">Filtrele</button>
                <a href="{{ route('revizyonlar.index') }}" class="btn btn-outline-secondary">Temizle</a>
            </div>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Tarih</th>
                    <th>Cihaz</th>
                    <th>Kullanıcı</th>
                    <th>Cihaz türü</th>
                    <th>Departman</th>
                    <th>Değişiklik sayısı</th>
                    <th class="text-end">İşlem</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($revizyonlar as $revizyon)
                    <tr>
                        <td class="text-nowrap">{{ \Carbon\Carbon::parse($revizyon->tarih)->format('d.m.Y') }}</td>
                        <td>
                            <a href="{{ route('cihaz.show', $revizyon->etiket) }}">#{{ $revizyon->etiket }}</a>
                        </td>
                        <td>
                            {{ trim(($revizyon->kullanici_ad ?? '').' '.($revizyon->kullanici_soyad ?? '')) ?: '-' }}
                        </td>
                        <td>{{ $revizyon->tur_adi ?? '-' }}</td>
                        <td>{{ $revizyon->departman_adi ?? '-' }}</td>
                        <td>{{ $revizyon->degisiklik_sayisi }} değişiklik</td>
                        <td class="text-end">
                            <a href="{{ route('cihaz.degisiklik', [
                                'cihaz' => $revizyon->etiket,
                                'tarih' => \Carbon\Carbon::parse($revizyon->tarih)->toDateString(),
                            ]) }}" class="btn btn-sm btn-outline-primary text-nowrap">
                                Detay
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Filtrelerle eşleşen revizyon bulunamadı.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    @include('components._sayfalama', ['paginator' => $revizyonlar, 'perPage' => $perPage])
</div>
@endsection
