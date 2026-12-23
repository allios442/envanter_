@extends('layouts.app')

@section('baslik', 'Cihaz Detayı')

@section('icerik')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Cihaz Detayı #{{ $cihaz->etiket }}</h3>
    <div class="d-flex gap-2">
        <a href="{{ route('cihaz.edit', $cihaz) }}" class="btn btn-warning">Düzenle</a>
        <a href="{{ route('cihaz.index') }}" class="btn btn-outline-secondary">Listeye Dön</a>
    </div>
</div>

@include('cihaz._detay-tablolari', [
    'bolumler' => $bolumler,
    'cihaz' => $cihaz,
    'gecmisGorunumu' => false,
    'degisiklikDetaylari' => [],
])

<div class="card mt-3">
    <div class="card-header"><strong>Değişiklik Geçmişi</strong></div>
    @if ($degisiklikGruplari->isEmpty())
        <div class="card-body text-muted">Bu cihaz için değişiklik kaydı bulunmuyor.</div>
    @else
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Tarih</th>
                        <th>Değişiklik Sayısı</th>
                        <th class="text-end">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($degisiklikGruplari as $tarih => $degisiklikler)
                        <tr>
                            <td>{{ $degisiklikler->first()->degisiklik_tarihi->format('d.m.Y') }}</td>
                            <td>{{ $degisiklikler->count() }}</td>
                            <td class="text-end">
                                <a href="{{ route('cihaz.degisiklik', ['cihaz' => $cihaz, 'tarih' => $tarih]) }}"
                                   class="btn btn-sm btn-outline-primary">Detay</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
