@extends('layouts.app')

@section('baslik', 'Kullanıcılar')

@section('icerik')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Kullanıcılar</h3>
        <small class="text-muted">{{ $aktif?->departman_ad ?? 'Tüm departmanlar' }}</small>
    </div>
    @if ($departmanlar->isNotEmpty())
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#kisiEkleModal">
            <i class="bi bi-person-plus me-1"></i> Kişi Ekle
        </button>
    @endif
</div>

<form method="GET"
      action="{{ $aktif ? route('departman.goster', $aktif) : route('departman.goster') }}"
      class="card card-body mb-3">
    <input type="hidden" name="per_page" value="{{ $perPage }}">
    <div class="row g-2 align-items-end">
        <div class="col-md-6">
            <label for="arama" class="form-label">Kullanıcı ara</label>
            <input id="arama" type="search" name="arama" class="form-control"
                   value="{{ $arama }}" placeholder="Ad soyad, departman veya pozisyon">
        </div>
        <div class="col-md-6 d-flex gap-2">
            <button type="submit" class="btn btn-dark w-100">Ara</button>
            <a href="{{ $aktif
                ? route('departman.goster', ['departman' => $aktif, 'per_page' => $perPage])
                : route('departman.goster', ['per_page' => $perPage]) }}"
               class="btn btn-outline-secondary w-100">Temizle</a>
        </div>
    </div>
</form>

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

@if ($departmanlar->isEmpty())
    <div class="alert alert-warning">Henüz departman tanımlı değil.</div>
@else
    <div class="modal fade" id="kisiEkleModal" tabindex="-1" aria-labelledby="kisiEkleModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="{{ $aktif ? route('kisi.store', $aktif) : route('kisi.store_all') }}"
                  method="POST" class="modal-content">
                @csrf
                <input type="hidden" name="_form_context" value="kisi-ekle">
                <div class="modal-header">
                    <h5 class="modal-title" id="kisiEkleModalTitle">Kişi Ekle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="yeniKisiAd" class="form-label">Ad *</label>
                            <input id="yeniKisiAd" type="text" name="ad" class="form-control"
                                   value="{{ old('ad') }}" required maxlength="50">
                        </div>
                        <div class="col-md-6">
                            <label for="yeniKisiSoyad" class="form-label">Soyad *</label>
                            <input id="yeniKisiSoyad" type="text" name="soyad" class="form-control"
                                   value="{{ old('soyad') }}" required maxlength="50">
                        </div>
                        <div class="col-12">
                            <label for="yeniKisiPozisyon" class="form-label">Pozisyon</label>
                            <input id="yeniKisiPozisyon" type="text" name="pozisyon" class="form-control"
                                   value="{{ old('pozisyon') }}" maxlength="70">
                        </div>
                        @unless ($aktif)
                            <div class="col-12">
                                <label for="yeniKisiDepartman" class="form-label">Departman *</label>
                                <select id="yeniKisiDepartman" name="departman_id" class="form-select" required>
                                    @foreach ($departmanlar as $departman)
                                        <option value="{{ $departman->departman_id }}"
                                            @selected((string) old('departman_id', $departmanlar->first()->departman_id) === (string) $departman->departman_id)>
                                            {{ $departman->departman_ad }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endunless
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-success">Kişi Ekle</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== Kişi listesi ===== --}}
    <div class="card">
        <div class="table-responsive">
            <table id="kullanicilarListesi" class="table table-striped align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Ad Soyad</th>
                        <th>Departman</th>
                        <th>Pozisyon</th>
                        <th>Cihazları</th>
                        <th class="text-end">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kisiler as $kisi)
                        <tr>
                            <td><strong>{{ $kisi->tam_ad }}</strong></td>
                            <td>{{ $kisi->departman?->departman_ad ?? '-' }}</td>
                            <td>{{ $kisi->pozisyon ?: '-' }}</td>
                            <td>
                                <button type="button" class="btn btn-link btn-sm p-0"
                                        data-bs-toggle="collapse" data-bs-target="#cihazlar{{ $kisi->kisi_id }}"
                                        aria-expanded="false" aria-controls="cihazlar{{ $kisi->kisi_id }}">
                                    Göster ({{ $kisi->cihazlar->count() }})
                                </button>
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
                                    @unless ($aktif)
                                        <input type="hidden" name="tum_departmanlar" value="1">
                                    @endunless
                                    <button type="submit" class="btn btn-sm btn-danger">Sil</button>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" class="p-0 border-0">
                                <div class="collapse" id="cihazlar{{ $kisi->kisi_id }}"
                                     data-bs-parent="#kullanicilarListesi">
                                    <div class="p-3 bg-light">
                                        @if ($kisi->cihazlar->isNotEmpty())
                                            <div class="table-responsive">
                                                <table class="table table-sm table-striped align-middle mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>ID</th>
                                                            <th>Kullanıcı</th>
                                                            <th>Tür</th>
                                                            <th>Durum</th>
                                                            <th class="text-end">İşlemler</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($kisi->cihazlar as $cihaz)
                                                            <tr>
                                                                <td><strong>{{ $cihaz->etiket }}</strong></td>
                                                                <td>{{ $kisi->tam_ad }}</td>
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
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <span class="text-muted small">Üzerinde cihaz bulunmuyor.</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                @if ($aktif)
                                    Bu departmanda kullanıcı yok.
                                @else
                                    Kayıtlı kullanıcı yok.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">
        @include('components._sayfalama', ['paginator' => $kisiler, 'perPage' => $perPage])
    </div>

    {{-- ===== Düzenleme pencereleri (her kişi için bir modal) ===== --}}
    @foreach ($kisiler as $kisi)
        <div class="modal fade" id="duzenle{{ $kisi->kisi_id }}" tabindex="-1">
            <div class="modal-dialog">
                <form action="{{ route('kisi.update', $kisi) }}" method="POST" class="modal-content">
                    @csrf
                    @method('PUT')
                    @unless ($aktif)
                        <input type="hidden" name="tum_departmanlar" value="1">
                    @endunless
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

@if (old('_form_context') === 'kisi-ekle')
    @push('scriptler')
        <script>
            bootstrap.Modal.getOrCreateInstance(document.getElementById('kisiEkleModal')).show();
        </script>
    @endpush
@endif