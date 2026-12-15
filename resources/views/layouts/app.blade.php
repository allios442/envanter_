<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('baslik', 'IT Envanter Takip Sistemi')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- İkon kütüphanesi: <i class="bi bi-pencil"></i> şeklinde kullanılır --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- Kendi CSS dosyanız --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('stiller')
</head>
<body>
    <nav class="navbar navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container-fluid px-3 justify-content-start">
            <button class="navbar-toggler p-2 me-3" type="button"
                    data-bs-toggle="offcanvas" data-bs-target="#appNavigation"
                    aria-controls="appNavigation" aria-label="Menüyü aç veya kapat">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand fw-semibold" href="{{ route('cihaz.index') }}">
                <i class="bi bi-pc-display me-1"></i> IT Envanter
            </a>
            <div class="navbar-nav flex-row align-items-center gap-1 ms-2">
                <a class="nav-link text-white px-2 {{ request()->routeIs('cihaz.*') ? 'active' : '' }}"
                   href="{{ route('cihaz.index') }}" aria-label="Cihazlar" title="Cihazlar">
                    <i class="bi bi-hdd-stack"></i><span class="d-none d-md-inline ms-1">Cihazlar</span>
                </a>
                <a class="nav-link text-white px-2 {{ request()->routeIs('departman.*') ? 'active' : '' }}"
                   href="{{ route('departman.goster') }}" aria-label="Kullanıcılar" title="Kullanıcılar">
                    <i class="bi bi-people"></i><span class="d-none d-md-inline ms-1">Kullanıcılar</span>
                </a>
            </div>
            <a class="nav-link text-white d-flex align-items-center ms-auto px-2 {{ request()->routeIs('ayarlar.*') ? 'active' : '' }}"
               href="{{ route('ayarlar.index') }}" aria-label="Ayarlar" title="Ayarlar">
                <i class="bi bi-gear"></i><span class="d-none d-md-inline ms-1">Ayarlar</span>
            </a>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="appNavigation"
         aria-labelledby="appNavigationTitle">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="appNavigationTitle">IT Envanter</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Menüyü kapat"></button>
        </div>
        <div class="offcanvas-body p-0">
            <x-side-menu :departmanlar="$departmanlar" :aktif="$aktif ?? null" />
        </div>
    </div>

    <main class="container pb-5">
        @if (session('basari'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-1"></i> {{ session('basari') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('hata'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-1"></i> {{ session('hata') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('icerik')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scriptler')
</body>
</html>