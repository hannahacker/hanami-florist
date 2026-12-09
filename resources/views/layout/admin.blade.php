<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="adminHMD professional admin dashboard template">
    <title>Admin | Hanami Florist</title>

    <link rel="stylesheet" href="{{asset ('assetsAdmin/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{asset ('assetsAdmin/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{asset ('assetsAdmin/css/style.css') }}">
    @stack('styles')
</head>

<body>
    <div class="admin-shell">
        <div class="sidebar-backdrop" data-sidebar-close></div>

        @include('layout.sidebar-admin')

        <div class="admin-main">
            <nav class="navbar admin-navbar navbar-expand bg-white">
                <div class="container-fluid px-3 px-lg-4">
                    <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-controls="adminSidebar"
                        aria-expanded="true" aria-label="Toggle sidebar">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>

                    @if (request()->routeIs('admin.produk.index'))
                    <form class="d-none d-md-flex ms-3 flex-grow-1" role="search"
                        action="{{ route('admin.produk.index') }}" method="GET">
                        <input class="form-control search-input" type="search" aria-label="Search" name="q"
                            value="{{ request('q') }}" placeholder="Cari nama produk...">
                    </form>
                    @endif

                    <div class="navbar-actions ms-auto">
                        <button class="icon-button theme-toggle" type="button" data-theme-toggle
                            aria-label="Switch color theme" title="Switch color theme">
                            <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
                        </button>

                        <div class="dropdown">
                            <button class="profile-button dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <img class="avatar-img avatar-sm" src="../assets/images/avatar/avatar.jpg"
                                    alt="Administrator">
                                <span class="profile-name d-none d-sm-inline">{{ Auth::user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a href="{{ route('profile.edit') }}" class=" dropdown-item">Profil Saya</a></li>
                                <li><a href="{{ route('user.beranda') }}" class=" dropdown-item">Lihat Website</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <a href="{{ route('logout') }}" class="dropdown-item text-danger"
                                            onclick="event.preventDefault(); this.closest('form').submit();">Logout</a>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <main class="dashboard-content">
                <div class="container-fluid px-3 px-lg-4 py-4">
                    <div class="page-heading">
                        <div class="page-heading-copy">
                            <span class="page-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
                            <div>
                                <p class="eyebrow mb-1">Overview</p>
                                <h1 class="page-title"> @yield('title') </h1>
                                <p class="page-subtitle"> @yield('subtitle') </p>
                            </div>
                        </div>
                    </div>
                    @yield('content')
                </div>
            </main>

            <footer class="admin-footer">
                <div class="container-fluid px-3 px-lg-4">
                    <span>Copyright 2026 adminHMD. <br> Developed by <a target="_blank" class="fw-bold text-success"
                            href="https://github.com/HasanMahmudDev">Md. Hasan Mahmud</a> • Distributed by <a
                            target="_blank" class="fw-bold text-success" href="https://themewagon.com">ThemeWagon</a>
                    </span>
                    <span>Panel Admin Hanami Florist.</span>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{asset ('assetsAdmin/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{asset ('assetsAdmin/js/main.js') }}"></script>
    @stack('scripts')
</body>

</html>