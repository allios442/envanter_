@extends('layouts.app')

@section('baslik', 'Cihaz Geçmiş Kaydı')

@push('stiller')
<style>
    .gecmis-eski-deger {
        background-color: #fde9e7 !important;
    }

    .gecmis-yeni-deger {
        background-color: #e7f4e8 !important;
    }

    .gecmis-detay-tablosu th,
    .gecmis-detay-tablosu td {
        vertical-align: middle;
    }
</style>
@endpush

@section('icerik')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h3 class="mb-0">
        Cihaz Detayı #{{ $cihazTarihinde->etiket }}
        <small class="text-muted fs-6">— {{ \Carbon\Carbon::createFromFormat('!Y-m-d', $tarih)->format('d.m.Y') }}</small>
    </h3>
    <div class="d-flex gap-2">
        <a href="{{ route('cihaz.show', $cihaz) }}" class="btn btn-outline-primary">Güncel Cihaz Detayı</a>
        <a href="{{ route('cihaz.index') }}" class="btn btn-outline-secondary">Listeye Dön</a>
    </div>
</div>

@if ($cihazEklendi)
    <div class="alert alert-success">
        Bu tarihte cihaz kaydı oluşturuldu.
    </div>
@endif

@include('cihaz._detay-tablolari', [
    'bolumler' => $bolumler,
    'cihaz' => $cihazTarihinde,
    'gecmisGorunumu' => true,
    'degisiklikDetaylari' => $degisiklikDetaylari,
])

@if ($digerDegisiklikler->isNotEmpty())
    <div class="card mt-3">
        <div class="card-header"><strong>Diğer Değişiklikler</strong></div>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Sekme</th>
                        <th>Alan</th>
                        <th>Eski Değer</th>
                        <th>Revize</th>
                        <th>Saat</th>
                        <th>Değiştiren</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($digerDegisiklikler as $degisiklik)
                        <tr>
                            <td>{{ $degisiklik->sekme ?: '-' }}</td>
                            <td>{{ $degisiklik->alan ?: '-' }}</td>
                            <td class="gecmis-eski-deger">{{ filled($degisiklik->eski_deger) ? $degisiklik->eski_deger : '-' }}</td>
                            <td class="gecmis-yeni-deger">{{ filled($degisiklik->yeni_deger) ? $degisiklik->yeni_deger : '-' }}</td>
                            <td>{{ $degisiklik->degisiklik_tarihi->format('H:i:s') }}</td>
                            <td>{{ $degisiklik->degistiren }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
