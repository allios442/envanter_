@props(['departmanlar', 'aktif' => null])

@php
    $kullaniciSayfasi = request()->routeIs('departman.*');
    $cihazListesi = request()->routeIs('cihaz.index');
    $seciliDepartmanId = $kullaniciSayfasi
        ? $aktif?->departman_id
        : ($cihazListesi ? request()->query('departman') : null);
    $tumDepartmanlarAktif = $kullaniciSayfasi
        ? $aktif === null
        : ($cihazListesi && blank($seciliDepartmanId));
@endphp

<div class="card h-100 rounded-0 border-0 shadow-none">
    <div class="card-body">
        <h6 class="text-muted text-uppercase small fw-semibold mb-2">Departmanlar</h6>
        <div class="list-group list-group-flush">
            <a href="{{ $kullaniciSayfasi ? route('departman.goster') : route('cihaz.index') }}"
               class="list-group-item list-group-item-action {{ $tumDepartmanlarAktif ? 'active' : '' }}">
                <i class="bi bi-grid me-2"></i> Tüm Departmanlar
            </a>
            @foreach ($departmanlar as $departman)
                <a href="{{ $kullaniciSayfasi
                    ? route('departman.goster', $departman)
                    : route('cihaz.index', ['departman' => $departman->departman_id]) }}"
                   class="list-group-item list-group-item-action {{ (string) $seciliDepartmanId === (string) $departman->departman_id ? 'active' : '' }}">
                    <i class="bi bi-building me-2"></i> {{ $departman->departman_ad }}
                </a>
            @endforeach
        </div>
    </div>
</div>
