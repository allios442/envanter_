@extends('layouts.app')

@section('baslik', 'Cihaz Listesi')

@section('icerik')
<div class="row g-4">
    <aside class="col-lg-3">
        <form id="cihazFiltreleri" method="GET" action="{{ route('cihaz.index') }}"
              class="card sticky-lg-top">
            <div class="card-header fw-semibold">Cihaz Filtreleri</div>
            <div class="card-body d-flex flex-column gap-3">
                <input type="hidden" name="siralama" value="{{ $siralama }}">
                <input type="hidden" name="per_page" value="{{ $perPage }}">

                <div>
                    <label for="cihazDepartman" class="form-label">Departman</label>
                    <select id="cihazDepartman" name="departman" class="form-select">
                        <option value="">Tüm Departmanlar</option>
                        @foreach ($departmanlar as $departman)
                            <option value="{{ $departman->departman_id }}"
                                @selected((string) ($filtre['departman'] ?? '') === (string) $departman->departman_id)>
                                {{ $departman->departman_ad }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="cihazTuru" class="form-label">Demirbaş Türü</label>
                    <select id="cihazTuru" name="demirbas_turu" class="form-select">
                        <option value="">Tüm Türler</option>
                        @foreach ($turler as $tur)
                            <option value="{{ $tur->demirbas_id }}"
                                @selected((string) ($filtre['demirbas_turu'] ?? '') === (string) $tur->demirbas_id)>
                                {{ $tur->demirbas_turu }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="cihazArama" class="form-label">Arama</label>
                    <input id="cihazArama" type="search" name="arama" class="form-control"
                           value="{{ $filtre['arama'] ?? '' }}"
                           placeholder="Etiket, kullanıcı, model...">
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-dark">Filtrele</button>
                    <a href="{{ route('cihaz.index', ['siralama' => $siralama, 'per_page' => $perPage]) }}"
                       class="btn btn-outline-secondary">Filtreleri Temizle</a>
                </div>
            </div>
        </form>
    </aside>

    <section class="col-lg-9">
        <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 mb-3">
            <h3 class="mb-0">
                Cihaz Envanteri
                <small class="text-muted fs-6">— {{ $departmanBasligi }}</small>
                <small class="text-muted fs-6">({{ $cihazlar->total() }} kayıt)</small>
            </h3>
            <div class="d-flex flex-wrap gap-2">
                <form method="GET" action="{{ route('cihaz.index') }}" class="d-flex gap-2">
                    @foreach ($filtre as $alan => $deger)
                        @if (filled($deger))
                            <input type="hidden" name="{{ $alan }}" value="{{ $deger }}">
                        @endif
                    @endforeach
                    <input type="hidden" name="per_page" value="{{ $perPage }}">
                    <label for="cihazSiralama" class="visually-hidden">Cihazları sırala</label>
                    <select id="cihazSiralama" name="siralama" class="form-select">
                        <option value="etiket" @selected($siralama === 'etiket')>ID</option>
                        <option value="kullanici" @selected($siralama === 'kullanici')>Kullanıcı</option>
                        <option value="tur" @selected($siralama === 'tur')>Tür</option>
                        <option value="departman" @selected($siralama === 'departman')>Departman</option>
                    </select>
                    <button type="submit" class="btn btn-outline-secondary text-nowrap">
                        <i class="bi bi-sort-down me-1"></i>Sırala
                    </button>
                </form>
                <a href="{{ route('cihaz.create') }}" class="btn btn-primary text-nowrap">+ Yeni Cihaz</a>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Kullanıcı</th>
                            <th>Tür</th>
                            <th>Durum</th>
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
                                <td class="small">{{ filled($cihaz->durum) ? $cihaz->durum : '-' }}</td>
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
                                <td colspan="6" class="text-center text-muted py-4">Kayıt bulunamadı.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            @include('components._sayfalama', ['paginator' => $cihazlar, 'perPage' => $perPage])
        </div>
    </section>
</div>
@endsection