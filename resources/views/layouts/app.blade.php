<!DOCTYPE html>
<html lang="ms" data-layout="vertical" data-topbar="light" data-sidebar="light" data-sidebar-size="sm" data-sidebar-image="none" data-preloader="disable">

<head>
    <script>
        // Restore the sidebar collapse preference before first paint, so
        // there's no flash of the wrong state on every page navigation.
        (function () {
            var saved = localStorage.getItem('admin-sidebar-size');
            if (saved) {
                document.documentElement.setAttribute('data-sidebar-size', saved);
            }
        })();
    </script>
    <meta charset="utf-8" />
    <title>@yield('title', 'Dashboard') | FotoApp Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta content="FotoApp Admin — CeritaConvo" name="description" />
    <link rel="shortcut icon" href="{{ asset('velzon/assets/images/favicon.ico') }}" />
    <script src="{{ asset('velzon/assets/js/layout.js') }}"></script>
    <link href="{{ asset('velzon/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('velzon/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('velzon/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('velzon/assets/css/custom.min.css') }}" rel="stylesheet" type="text/css" />
    @stack('css')
</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <header id="page-topbar">
            <div class="layout-width">
                <div class="navbar-header">
                    <div class="d-flex">
                        <div class="navbar-brand-box horizontal-logo">
                            <a href="{{ route('admin.dashboard') }}" class="logo logo-dark">
                                <span class="logo-lg fw-semibold fs-16">FotoApp Admin</span>
                            </a>
                        </div>
                        <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger" id="topnav-hamburger-icon">
                            <span class="hamburger-icon">
                                <span></span><span></span><span></span>
                            </span>
                        </button>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="dropdown d-inline-block ms-2">
                            <button type="button" class="btn header-item" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ri-user-3-line fs-18"></i>
                                {{ auth()->user()?->name }}
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="ri-logout-box-line align-bottom me-1"></i> Log Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">
            <div class="navbar-brand-box">
                <span class="logo logo-dark fw-semibold fs-16">FotoApp Admin</span>
            </div>
            <div id="scrollbar">
                <div class="container-fluid">
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span>Menu</span></li>
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" title="Dashboard" class="nav-link menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <i class="ri-dashboard-2-line"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.packages.index') }}" title="Pakej" class="nav-link menu-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                                <i class="ri-price-tag-3-line"></i>
                                <span>Pakej</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.addons.index') }}" title="Add-on" class="nav-link menu-link {{ request()->routeIs('admin.addons.*') ? 'active' : '' }}">
                                <i class="ri-add-circle-line"></i>
                                <span>Add-on</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.gallery.index') }}" title="Galeri" class="nav-link menu-link {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
                                <i class="ri-image-2-line"></i>
                                <span>Galeri</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.bookings.index') }}" title="Tempahan" class="nav-link menu-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                                <i class="ri-calendar-check-line"></i>
                                <span>Tempahan</span>
                            </a>
                        </li>
                        @can('manage-users')
                            <li class="nav-item">
                                <a href="{{ route('admin.users.index') }}" title="Staf" class="nav-link menu-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                    <i class="ri-team-line"></i>
                                    <span>Staf</span>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </div>
            </div>
            <div class="sidebar-background"></div>
        </div>
        <!-- Left Sidebar End -->

        <div class="vertical-overlay"></div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="ri-check-double-line me-2 align-middle"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="ri-error-warning-line me-2 align-middle"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')

                </div>
            </div>

            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <script>document.write(new Date().getFullYear())</script> © FotoApp.
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                CeritaConvo
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Vendor Scripts -->
    <script src="{{ asset('velzon/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('velzon/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('velzon/assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('velzon/assets/libs/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('velzon/assets/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
    <script src="{{ asset('velzon/assets/js/plugins.js') }}"></script>
    <script src="{{ asset('velzon/assets/js/app.js') }}"></script>
    <script>
        // Velzon's own bundled app.js registers a click handler on this
        // button, but it silently never fires in this vendored build — so
        // the sidebar collapse toggle is handled directly here instead.
        document.getElementById('topnav-hamburger-icon')?.addEventListener('click', function () {
            var current = document.documentElement.getAttribute('data-sidebar-size');
            var next = current === 'sm' ? 'lg' : 'sm';
            document.documentElement.setAttribute('data-sidebar-size', next);
            localStorage.setItem('admin-sidebar-size', next);
        });
    </script>
    @stack('scripts')

</body>
</html>
