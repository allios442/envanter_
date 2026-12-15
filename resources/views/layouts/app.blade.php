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
    <nav class="navbar navbar-expand navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('cihaz.index') }}">
                <i class="bi bi-pc-display me-1"></i> IT Envanter
            </a>
            <div class="navbar-nav">
                {{-- routeIs ile aktif menü vurgulanır --}}
                <a class="nav-link {{ request()->routeIs('cihaz.*') ? 'active' : '' }}"
                   href="{{ route('cihaz.index') }}"><i class="bi bi-hdd-stack"></i> Cihazlar</a>
                <a class="nav-link {{ request()->routeIs('departman.*') ? 'active' : '' }}"
                   href="{{ route('departman.goster') }}"><i class="bi bi-people"></i> Departmanlar</a>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if (session('basari'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-1"></i> {{ session('basari') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('icerik')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scriptler')
</body>
</html>