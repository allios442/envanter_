@extends('layouts.app')

@section('baslik', 'Cihaz Listesi')

@section('icerik')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">
        Cihaz Envanteri
        <small class="text-muted fs-6">— {{ $departmanBasligi }}</small>
        <small class="text-muted fs-6">({{ $cihazlar->total() }} kayıt)</small>
    </h3>
    <a href="{{ route('cihaz.create') }}" class="btn btn-primary">+ Yeni Cihaz</a>
</div>

{{-- ===== Filtre Formu (GET ile gönderilir) ===== --}}
<form method="GET" action="{{ route('cihaz.index') }}" class="card card-body mb-3">
    <div class="row g-2">
        <div class="col-md-4">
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

        <!-- <div class="col-md-2">
            <label class="form-label">Domain'de mi?</label>
            <select name="domaindemi" class="form-select">
                <option value="">Tümü</option>
                <option value="1" @selected(($filtre['domaindemi'] ?? '') === '1')>Evet</option>
                <option value="0" @selected(($filtre['domaindemi'] ?? '') === '0')>Hayır</option>
            </select>
        </div> -->

        <div class="col-md-5">
            <label class="form-label">Ara (etiket, model, bilgisayar adı, seri no, IP, MAC, CPU, kullanıcı)</label>
            <input type="text" name="arama" class="form-control" value="{{ $filtre['arama'] ?? '' }}">
        </div>

        @if (filled($filtre['departman'] ?? null))
            <input type="hidden" name="departman" value="{{ $filtre['departman'] }}">
        @endif

        <div class="col-md-3 d-flex gap-2 align-items-end">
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
                    <th>ID</th>
                    <th>Kullanıcı</th>
                    <th>Tür</th>
                    <th>Durum</th>
                    <th class="text-end">İşlemler</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cihazlar as $cihaz)
                    <tr>
                        <td><strong>{{ $cihaz->etiket }}</strong></td>
                        <td>{{ $cihaz->kisi?->tam_ad ?: '-' }}</td>
                        <td>{{ $cihaz->tur?->demirbas_turu ?? '-' }}</td>
                        <td class="small">{{ filled($cihaz->durum) ? $cihaz->durum : '-' }}</td>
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
                        <td colspan="5" class="text-center text-muted py-4">Kayıt bulunamadı.</td>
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