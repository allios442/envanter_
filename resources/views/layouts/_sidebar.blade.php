<aside class="app-sidebar">
    <a href="{{ route('anasayfa') }}" class="app-sidebar-brand">
        <span class="app-sidebar-brand-icon"><i class="bi bi-pc-display"></i></span>
        <span>
            <span class="app-sidebar-brand-title d-block">IT Envanter</span>
            <span class="app-sidebar-brand-caption">YÖNETİM PANELİ</span>
        </span>
    </a>

    <div class="app-sidebar-search">
        <label for="cihazEtiketi">Cihaz ID ile git</label>
        <form method="GET" action="{{ route('cihaz.ara') }}" class="input-group input-group-sm">
            <input id="cihazEtiketi" type="number" name="etiket" min="1" max="32767"
                   value="{{ old('etiket') }}" class="form-control"
                   placeholder="Örn. 1042" required>
            <button type="submit" class="btn btn-primary" aria-label="Cihazı bul">
                <i class="bi bi-arrow-right"></i>
            </button>
        </form>
        @error('etiket')
            <div class="small text-warning mt-2">{{ $message }}</div>
        @enderror
        <p class="app-sidebar-search-hint">ID girerek cihaz detayını açın.</p>
    </div>

    <nav class="app-sidebar-nav" aria-label="Ana menü">
        <a href="{{ route('cihaz.index') }}"
           class="app-sidebar-link {{ request()->routeIs('cihaz.*') ? 'active' : '' }}"
           aria-current="{{ request()->routeIs('cihaz.*') ? 'page' : 'false' }}">
            <i class="bi bi-hdd-stack"></i><span>Cihazlar</span>
        </a>
        <a href="{{ route('departman.goster') }}"
           class="app-sidebar-link {{ request()->routeIs('departman.*') ? 'active' : '' }}"
           aria-current="{{ request()->routeIs('departman.*') ? 'page' : 'false' }}">
            <i class="bi bi-people"></i><span>Kullanıcılar</span>
        </a>
        <a href="{{ route('ayarlar.index') }}"
           class="app-sidebar-link {{ request()->routeIs('ayarlar.*') ? 'active' : '' }}"
           aria-current="{{ request()->routeIs('ayarlar.*') ? 'page' : 'false' }}">
            <i class="bi bi-gear"></i><span>Ayarlar</span>
        </a>
        <a href="{{ route('revizyonlar.index') }}"
           class="app-sidebar-link {{ request()->routeIs('revizyonlar.*') ? 'active' : '' }}"
           aria-current="{{ request()->routeIs('revizyonlar.*') ? 'page' : 'false' }}">
            <i class="bi bi-clock-history"></i><span>Revizyonlar</span>
        </a>
    </nav>

    <div class="app-sidebar-footer">
        <div class="app-sidebar-admin">
            <i class="bi bi-person-circle me-1"></i>{{ auth('admin')->user()->name }}
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i>Çıkış
            </button>
        </form>
    </div>
</aside>
