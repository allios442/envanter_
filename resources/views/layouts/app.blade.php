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
    <style>
        .app-layout {
            min-height: 100vh;
        }

        .app-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            width: 270px;
            height: 100vh;
            overflow-y: auto;
            padding: 1.5rem;
            color: #e8eef7;
            background: #17283f;
        }

        .app-sidebar-brand {
            display: flex;
            align-items: center;
            gap: .75rem;
            color: #fff;
            text-decoration: none;
        }

        .app-sidebar-brand-icon {
            display: grid;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            place-items: center;
            border-radius: .75rem;
            color: #fff;
            background: #315783;
            font-size: 1.25rem;
        }

        .app-sidebar-brand-title {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 700;
        }

        .app-sidebar-brand-caption {
            color: #a9bad0;
            font-size: .68rem;
            letter-spacing: .12em;
        }

        .app-sidebar-nav {
            display: grid;
            gap: .35rem;
            margin-top: 2rem;
        }

        .app-sidebar-link {
            display: flex;
            align-items: center;
            gap: .7rem;
            padding: .65rem .75rem;
            border-radius: .55rem;
            color: #c4d0df;
            text-decoration: none;
        }

        .app-sidebar-link:hover,
        .app-sidebar-link.active {
            color: #fff;
            background: #294361;
        }

        .app-sidebar-link i {
            width: 1.2rem;
            text-align: center;
        }

        .app-sidebar-search {
            margin-top: 1.5rem;
            padding: 1rem;
            border: 1px solid #334963;
            border-radius: .85rem;
            background: #203650;
        }

        .app-sidebar-search label {
            display: block;
            margin-bottom: .55rem;
            color: #fff;
            font-size: .82rem;
            font-weight: 600;
        }

        .app-sidebar-search .form-control {
            min-width: 0;
        }

        .app-sidebar-search-hint {
            margin: .55rem 0 0;
            color: #afbdd0;
            font-size: .72rem;
        }

        .app-sidebar-footer {
            margin-top: auto;
            padding-top: 1.5rem;
        }

        .app-sidebar-admin {
            margin-bottom: .75rem;
            color: #c4d0df;
            font-size: .82rem;
        }

        .app-main {
            min-width: 0;
            min-height: 100vh;
            margin-left: 270px;
        }

        .app-main > .container {
            padding-top: 2rem;
        }

        @media (max-width: 767.98px) {
            .app-sidebar {
                position: static;
                width: 100%;
                height: auto;
                min-height: auto;
                padding: 1rem;
            }

            .app-sidebar-nav {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                margin-top: 1rem;
            }

            .app-sidebar-search {
                margin-top: 1rem;
            }

            .app-sidebar-footer {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                margin-top: 1rem;
                padding-top: 0;
            }

            .app-sidebar-admin {
                margin: 0;
            }

            .app-sidebar-footer form {
                flex-shrink: 0;
            }

            .app-main {
                margin-left: 0;
            }
        }
    </style>
</head>
<body class="{{ request()->routeIs('anasayfa') ? 'dashboard-body' : '' }}">
    <div class="app-layout">
        @include('layouts._sidebar')

        <main class="app-main">
            <div class="{{ request()->routeIs('anasayfa') ? 'dashboard-main' : 'container pb-5' }}">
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
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scriptler')
</body>
</html>