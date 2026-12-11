<aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">
    <div class="sidebar-header">
        <a class="brand-mark" href="admin.dashboard" aria-label="adminHMD dashboard">
            <span class="brand-icon"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i></span>
            <span class="brand-copy">
                <span class="brand-title">Hanami Florist</span>
                <span class="brand-subtitle">Admin Panel</span>
            </span>
        </a>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ 
            request()->routeIs('admin.dashboard') ? 'active' : '' }}" id="menu-overview" title="Overview">
            <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
            <span class="nav-text">Dashboard</span>
        </a>
        <a href="{{ route('admin.produk.index') }}"
            class="nav-link {{ request()->routeIs('admin-produk.*') ? 'active' : '' }}" id="menu-produk"
            title="Data Produk">
            <span class="nav-icon"><i class="bi bi-table" aria-hidden="true"></i></span>
            <span class="nav-text">Data Produk</span>
        </a>
        <a href="{{ route('admin.kategori.index') }}"
            class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}" id="menu-kategori"
            title="Data Kategori">
            <span class="nav-icon"><i class="bi bi-tags" aria-hidden="true"></i></span>
            <span class="nav-text">Data Kategori</span>
        </a>
        <a href="{{ route('admin.transaksi.index') }}"
            class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}" id="menu-transaksi"
            title="Data Transaksi">
            <span class="nav-icon"><i class="bi bi-receipt" aria-hidden="true"></i></span>
            <span class="nav-text">Data Transaksi Penjualan</span>
        </a>
    </nav>

    <div class="sidebar-user">
        <img class="avatar-img avatar-md sidebar-user-avatar" src="{{asset ('assetsAdmin/images/avatar/avatar.jpg')}}"
            alt="Administrator">
        <strong>{{ Auth::user()->name }}</strong>
        <small>Pengelola Toko</small>
    </div>
</aside>