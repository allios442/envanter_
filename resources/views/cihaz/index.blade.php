@extends('layouts.app')

@section('baslik', 'Cihaz Listesi')

@section('icerik')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Cihaz Envanteri <small class="text-muted fs-6">({{ $cihazlar->total() }} kayıt)</small></h3>
    <a href="{{ route('cihaz.create') }}" class="btn btn-primary">+ Yeni Cihaz</a>
</div>

{{-- ===== Filtre Formu (GET ile gönderilir) ===== --}}
<form method="GET" action="{{ route('cihaz.index') }}" class="card card-body mb-3">
    <div class="row g-2">
        <div class="col-md-3">
            <label class="form-label">Demirbaş Türü</label>
            <select name="demirbas_turu" class="form-select">
                <option value="">Tümü</option>
                @foreach ($turler as $tur)
                    <option value="{{ $tur->demirbas_id }}"
                        @selected((string) ($filtre['demirbas_turu'] ?? '') === (string) $tur->demirbas_id)>
                        {{ $tur->demirbas_turu }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- <div class="col-md-3">
            <label class="form-label">Marka</label>
            <select name="marka" class="form-select">
                <option value="">Tümü</option>
                @foreach ($markalar as $marka)
                    <option value="{{ $marka }}" @selected(($filtre['marka'] ?? '') === $marka)>{{ $marka }}</option>
                @endforeach
            </select>
        </div> -->

        <!-- <div class="col-md-3">
            <label class="form-label">İşletim Sistemi</label>
            <select name="isletim_sistemi" class="form-select">
                <option value="">Tümü</option>
                @foreach ($isletimler as $isl)
                    <option value="{{ $isl->isletim_id }}"
                        @selected((string) ($filtre['isletim_sistemi'] ?? '') === (string) $isl->isletim_id)>
                        {{ $isl->isletim_sistemi }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Office Sürümü</label>
            <select name="office_surum" class="form-select">
                <option value="">Tümü</option>
                @foreach ($officeler as $off)
                    <option value="{{ $off->office_id }}"
                        @selected((string) ($filtre['office_surum'] ?? '') === (string) $off->office_id)>
                        {{ $off->office_surum }}
                    </option>
                @endforeach
            </select>
        </div> -->

        <div class="col-md-2">
            <label class="form-label">Departman</label>
            <select name="departman" class="form-select">
                <option value="">Tümü</option>
                @foreach ($departmanlar as $d)
                    <option value="{{ $d->departman_id }}"
                        @selected((string) ($filtre['departman'] ?? '') === (string) $d->departman_id)>
                        {{ $d->departman_ad }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- <div class="col-md-2">
            <label class="form-label">Domain'de mi?</label>
            <select name="domaindemi" class="form-select">
                <option value="">Tümü</option>
                <option value="1" @selected(($filtre['domaindemi'] ?? '') === '1')>Evet</option>
                <option value="0" @selected(($filtre['domaindemi'] ?? '') === '0')>Hayır</option>
            </select>
        </div> -->

        <div class="col-md-6">
            <label class="form-label">Ara (etiket, model, bilgisayar adı, seri no, IP, MAC, CPU, kullanıcı)</label>
            <input type="text" name="arama" class="form-control" value="{{ $filtre['arama'] ?? '' }}">
        </div>

        <div class="col-md-4 d-flex gap-2 align-items-end">
            <button type="submit" class="btn btn-dark w-100">Filtrele</button>
            <a href="{{ route('cihaz.index') }}" class="btn btn-outline-secondary w-100">Temizle</a>
        </div>
    </div>
</form>

{{-- ===== Cihaz Tablosu ===== --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Etiket</th>
                    <th>Kullanıcı</th>
                    <th>Tür</th>
                    <th>Marka</th>
                    <th>Model</th>
                    <th>Bilgisayar Adı</th>
                    <th>İşletim Sistemi</th>
                    <th>Departman</th>
                    <th class="text-end">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cihazlar as $cihaz)
                    <tr>
                        <td><strong>{{ $cihaz->etiket }}</strong></td>
                        <td>{{ $cihaz->kisi?->tam_ad ?: '-' }}</td>
                        <td>{{ $cihaz->tur?->demirbas_turu ?? '-' }}</td>
                        <td>{{ $cihaz->marka ?? '-' }}</td>
                        <td>{{ $cihaz->model ?? '-' }}</td>
                        <td>{{ $cihaz->bilgisayar_adi ?? '-' }}</td>
                        <td>{{ $cihaz->isletim?->isletim_sistemi ?? '-' }}</td>
                        <td>{{ $cihaz->kisi?->departman?->departman_ad ?? '-' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('cihaz.show', $cihaz) }}" class="btn btn-sm btn-info">Detay</a>
                            <a href="{{ route('cihaz.edit', $cihaz) }}" class="btn btn-sm btn-warning">Düzenle</a>

                            <form action="{{ route('cihaz.destroy', $cihaz) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('{{ $cihaz->etiket }} nolu cihazı silmek istediğinize emin misiniz?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Sil</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Kayıt bulunamadı.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $cihazlar->links() }}
</div>
@endsection