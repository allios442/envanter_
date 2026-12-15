@extends('layouts.app')

@section('baslik', 'Departmanlar')

@section('icerik')
<h3 class="mb-3">Departmanlar</h3>

{{-- Doğrulama hataları (ekleme/düzenleme) --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $hata)
                <li>{{ $hata }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (! $aktif)
    <div class="alert alert-warning">Henüz departman tanımlı değil.</div>
@else
    {{-- ===== Departman sekmeleri ===== --}}
    <ul class="nav nav-tabs mb-3">
        @foreach ($departmanlar as $d)
            <li class="nav-item">
                <a class="nav-link {{ $d->departman_id === $aktif->departman_id ? 'active' : '' }}"
                   href="{{ route('departman.goster', $d) }}">
                    {{ $d->departman_ad }}
                    <span class="badge bg-secondary">{{ $d->kisiler_count }}</span>
                </a>
            </li>
        @endforeach
    </ul>

    {{-- ===== Yeni kişi ekleme (seçili departmana) ===== --}}
    <form action="{{ route('kisi.store', $aktif) }}" method="POST" class="card card-body mb-3">
        @csrf
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Ad *</label>
                <input type="text" name="ad" class="form-control" required maxlength="50">
            </div>
            <div class="col-md-3">
                <label class="form-label">Soyad *</label>
                <input type="text" name="soyad" class="form-control" required maxlength="50">
            </div>
            <div class="col-md-4">
                <label class="form-label">Pozisyon</label>
                <input type="text" name="pozisyon" class="form-control" maxlength="70">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-success w-100">+ Kişi Ekle</button>
            </div>
        </div>
    </form>

    {{-- ===== Kişi listesi ===== --}}
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Ad Soyad</th>
                        <th>Pozisyon</th>
                        <th>Cihazları</th>
                        <th class="text-end">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kisiler as $kisi)
                        <tr>
                            <td><strong>{{ $kisi->tam_ad }}</strong></td>
                            <td>{{ $kisi->pozisyon ?: '-' }}</td>
                            <td>
                                @forelse ($kisi->cihazlar as $cihaz)
                                    <a href="{{ route('cihaz.show', $cihaz) }}"
                                       class="badge text-bg-info text-decoration-none">
                                        #{{ $cihaz->etiket }} {{ $cihaz->tur?->demirbas_turu }}
                                    </a>
                                @empty
                                    <span class="text-muted">-</span>
                                @endforelse
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-warning"
                                        data-bs-toggle="modal" data-bs-target="#duzenle{{ $kisi->kisi_id }}">
                                    Düzenle
                                </button>

                                <form action="{{ route('kisi.destroy', $kisi) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('{{ $kisi->tam_ad }} silinsin mi?{{ $kisi->cihazlar->count() ? ' Üzerindeki '.$kisi->cihazlar->count().' cihaz atanmamış duruma geçecek.' : '' }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Sil</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Bu departmanda kişi yok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===== Düzenleme pencereleri (her kişi için bir modal) ===== --}}
    @foreach ($kisiler as $kisi)
        <div class="modal fade" id="duzenle{{ $kisi->kisi_id }}" tabindex="-1">
            <div class="modal-dialog">
                <form action="{{ route('kisi.update', $kisi) }}" method="POST" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Kişiyi Düzenle</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Ad *</label>
                            <input type="text" name="ad" class="form-control" value="{{ $kisi->ad }}" required maxlength="50">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Soyad *</label>
                            <input type="text" name="soyad" class="form-control" value="{{ $kisi->soyad }}" required maxlength="50">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Pozisyon</label>
                            <input type="text" name="pozisyon" class="form-control" value="{{ $kisi->pozisyon }}" maxlength="70">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Departman</label>
                            <select name="departman_id" class="form-select">
                                @foreach ($departmanlar as $d)
                                    <option value="{{ $d->departman_id }}" @selected($d->departman_id === $kisi->departman_id)>
                                        {{ $d->departman_ad }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">İptal</button>
                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endif
@endsection