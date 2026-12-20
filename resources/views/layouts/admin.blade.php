<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Online Shop Admin Panel" />
        <meta name="author" content="" />
        <title>@yield('title', 'Admin Panel') - Online Shop</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="{{asset('admin-assets/css/styles.css')}}" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            :root {
                --admin-primary: #1f5c45;
                --admin-primary-dark: #184a38;
                --admin-primary-soft: #e8f1ed;
                --admin-bg: #f5f7f6;
                --admin-surface: #ffffff;
                --admin-border: #e5e7eb;
                --admin-text: #1f2937;
                --admin-muted: #6b7280;
                --admin-sidebar: #18211e;
                --admin-sidebar-hover: rgba(255,255,255,0.08);
                --admin-sidebar-active: rgba(31, 92, 69, 0.28);
                --admin-radius: 12px;
                --admin-shadow: 0 1px 2px rgba(0,0,0,0.04), 0 6px 16px rgba(0,0,0,0.04);
            }

            body.sb-nav-fixed {
                background-color: var(--admin-bg);
                color: var(--admin-text);
                font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            }

            /* Topbar */
            .sb-topnav.admin-topnav {
                background: #ffffff !important;
                border-bottom: 1px solid var(--admin-border);
                box-shadow: 0 1px 2px rgba(0,0,0,0.03);
                height: 64px;
                padding-top: 0;
                padding-bottom: 0;
            }
            .admin-topnav .navbar-brand {
                color: var(--admin-text) !important;
                font-weight: 700;
                font-size: 1.1rem;
                display: inline-flex;
                align-items: center;
                gap: 0.6rem;
                padding-top: 0;
                padding-bottom: 0;
                margin-right: 0;
                width: 250px;
                min-width: 250px;
            }
            .admin-brand-mark {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                background: var(--admin-primary);
                color: #fff;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 1rem;
                flex-shrink: 0;
            }
            .admin-brand-text {
                display: flex;
                flex-direction: column;
                line-height: 1.2;
            }
            .admin-brand-text small {
                font-size: 0.7rem;
                font-weight: 600;
                color: var(--admin-muted);
                letter-spacing: 0.04em;
                text-transform: uppercase;
            }
            .admin-topnav #sidebarToggle {
                color: #4b5563 !important;
                width: 38px;
                height: 38px;
                border-radius: 10px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                text-decoration: none;
            }
            .admin-topnav #sidebarToggle:hover {
                background: #f3f5f4;
                color: var(--admin-primary) !important;
            }
            .admin-topbar-title {
                font-size: 0.95rem;
                font-weight: 600;
                color: #4b5563;
                white-space: nowrap;
            }
            .admin-user-trigger {
                display: inline-flex;
                align-items: center;
                gap: 0.65rem;
                color: var(--admin-text) !important;
                text-decoration: none;
                padding: 0.35rem 0.5rem;
                border-radius: 10px;
            }
            .admin-user-trigger:hover,
            .admin-user-trigger:focus {
                background: #f6f8f7;
                color: var(--admin-text) !important;
            }
            .admin-user-trigger::after {
                margin-left: 0.15rem;
                color: #6b7280;
            }
            .admin-user-avatar {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                background: var(--admin-primary-soft);
                color: var(--admin-primary);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                font-size: 0.85rem;
                flex-shrink: 0;
            }
            .admin-user-meta {
                line-height: 1.25;
                text-align: left;
            }
            .admin-user-name {
                display: block;
                font-size: 0.875rem;
                font-weight: 600;
                color: var(--admin-text);
                max-width: 160px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
            .admin-user-role {
                display: block;
                font-size: 0.72rem;
                color: var(--admin-muted);
            }
            .admin-topnav .dropdown-menu {
                border: 1px solid var(--admin-border);
                border-radius: 12px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.08);
                padding: 0.5rem;
                margin-top: 0.5rem;
                min-width: 220px;
            }
            .admin-topnav .dropdown-item {
                border-radius: 8px;
                padding: 0.6rem 0.85rem;
                font-size: 0.9rem;
                color: #374151;
            }
            .admin-topnav .dropdown-item:hover {
                background: #f6f8f7;
                color: var(--admin-primary);
            }
            .admin-topnav .dropdown-item.text-danger:hover {
                background: #fef2f2;
                color: #dc2626;
            }

            /* Sidebar */
            .sb-sidenav.admin-sidenav {
                background: linear-gradient(180deg, #1a2a26 0%, #141d1b 100%);
                border-right: 1px solid rgba(255,255,255,0.04);
            }
            .admin-sidenav .sb-sidenav-menu-heading {
                color: #8fa39b;
                font-size: 0.68rem;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                padding: 1.25rem 1rem 0.6rem;
            }
            .admin-sidenav .nav-link {
                color: #c9d5d1;
                padding: 0.8rem 1rem;
                margin: 0.15rem 0.75rem;
                border-radius: 10px;
                font-size: 0.92rem;
                font-weight: 500;
                display: flex;
                align-items: center;
                gap: 0.1rem;
                transition: all 0.18s ease;
            }
            .admin-sidenav .nav-link .sb-nav-link-icon {
                color: #8fa39b;
                width: 1.25rem;
                margin-right: 0.65rem;
                font-size: 0.95rem;
                text-align: center;
                transition: color 0.18s ease;
            }
            .admin-sidenav .nav-link:hover {
                background: var(--admin-sidebar-hover);
                color: #ffffff;
            }
            .admin-sidenav .nav-link:hover .sb-nav-link-icon {
                color: #d7e7e1;
            }
            .admin-sidenav .nav-link.active {
                background: rgba(45, 122, 95, 0.22);
                color: #ffffff;
                font-weight: 600;
                box-shadow: inset 3px 0 0 #6fb79a;
            }
            .admin-sidenav .nav-link.active .sb-nav-link-icon {
                color: #8fd8bb;
            }
            .admin-sidenav .sb-sidenav-footer {
                background: rgba(0,0,0,0.18);
                border-top: 1px solid rgba(255,255,255,0.06);
                padding: 1rem 1.25rem;
                color: #c9d5d1;
            }
            .admin-sidenav-footer-label {
                font-size: 0.7rem;
                text-transform: uppercase;
                letter-spacing: 0.06em;
                color: #8fa39b;
                margin-bottom: 0.2rem;
            }
            .admin-sidenav-footer-name {
                font-weight: 600;
                color: #f0f5f3;
                font-size: 0.9rem;
                word-break: break-word;
            }

            /* Main content */
            #layoutSidenav_content {
                background: var(--admin-bg);
                min-width: 0;
            }
            .admin-main {
                padding: 1.5rem 0;
                flex: 1 0 auto;
            }
            .admin-flash {
                border: 0;
                border-radius: 12px;
                box-shadow: var(--admin-shadow);
            }
            .admin-footer {
                background: #fff !important;
                border-top: 1px solid var(--admin-border);
                color: var(--admin-muted);
            }
            .admin-footer a {
                color: #5f6b67;
                text-decoration: none;
            }
            .admin-footer a:hover {
                color: var(--admin-primary);
                text-decoration: underline;
            }

            /* Shared admin refinements */
            .card {
                border-radius: 14px;
            }
            .breadcrumb {
                margin-bottom: 0;
            }
            .breadcrumb-item a {
                color: var(--admin-primary);
                text-decoration: none;
            }
            .breadcrumb-item a:hover {
                text-decoration: underline;
            }
            .table > :not(caption) > * > * {
                padding: 0.9rem 0.75rem;
            }

            @media (max-width: 991.98px) {
                .admin-topbar-title {
                    display: none !important;
                }
                .admin-user-meta {
                    display: none !important;
                }
                .admin-topnav .navbar-brand {
                    width: auto;
                    min-width: 0;
                }
            }
            @media (max-width: 575.98px) {
                .admin-main {
                    padding: 1rem 0;
                }
                .admin-topnav .navbar-brand {
                    font-size: 1rem;
                }
                .admin-brand-text small {
                    display: none;
                }
            }
        </style>
        @stack('styles')
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-light admin-topnav">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3 ps-lg-4" href="{{ route('backend.dashboard') }}">
                <span class="admin-brand-mark"><i class="fas fa-bag-shopping"></i></span>
                <span class="admin-brand-text">
                    <span>Online Shop</span>
                    <small>Admin Panel</small>
                </span>
            </a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-2 me-lg-3" id="sidebarToggle" href="#!" aria-label="Toggle sidebar">
                <i class="fas fa-bars"></i>
            </button>

            <div class="d-none d-md-flex align-items-center me-auto">
                <span class="admin-topbar-title">Store management</span>
            </div>

            <!-- Navbar-->
            <ul class="navbar-nav ms-auto me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle admin-user-trigger" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="admin-user-avatar">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </span>
                        <span class="admin-user-meta d-none d-md-block">
                            <span class="admin-user-name">{{ Auth::user()->name ?? 'Admin' }}</span>
                            <span class="admin-user-role">{{ Auth::user()->role ?? 'Administrator' }}</span>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li class="px-3 py-2 d-md-none">
                            <div class="fw-semibold text-dark small">{{ Auth::user()->name ?? 'Admin' }}</div>
                            <div class="text-muted small">{{ Auth::user()->role ?? 'Administrator' }}</div>
                        </li>
                        <li class="d-md-none"><hr class="dropdown-divider" /></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('shop') }}" target="_blank" rel="noopener">
                                <i class="fas fa-store me-2 text-muted"></i>View Store
                            </a>
                        </li>
                        <li><hr class="dropdown-divider" /></li>
                        <li>
                            <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                                <i class="fas fa-right-from-bracket me-2"></i>Logout
                            </a>
                            <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark admin-sidenav" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Overview</div>
                            <a class="nav-link {{ request()->routeIs('backend.dashboard') ? 'active' : '' }}" href="{{route('backend.dashboard')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-gauge-high"></i></div>
                                Dashboard
                            </a>

                            <div class="sb-sidenav-menu-heading">Catalog</div>
                            <a class="nav-link {{ request()->routeIs('backend.categories.*') ? 'active' : '' }}" href="{{route('backend.categories.index')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-tags"></i></div>
                                Categories
                            </a>
                            <a class="nav-link {{ request()->routeIs('backend.items.*') ? 'active' : '' }}" href="{{route('backend.items.index')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-box-open"></i></div>
                                Items
                            </a>

                            <div class="sb-sidenav-menu-heading">Sales</div>
                            <a class="nav-link {{ request()->routeIs('backend.orders*') || request()->routeIs('backend.orderAccept') || request()->routeIs('backend.orderComplete') ? 'active' : '' }}" href="{{route('backend.orders')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-receipt"></i></div>
                                Orders
                            </a>
                            <a class="nav-link {{ request()->routeIs('backend.payments.*') ? 'active' : '' }}" href="{{route('backend.payments.index')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-credit-card"></i></div>
                                Payments
                            </a>

                            @if(Auth::check() && Auth::user()->role == 'Super Admin')
                            <div class="sb-sidenav-menu-heading">Management</div>
                            <a class="nav-link {{ request()->routeIs('backend.users.*') ? 'active' : '' }}" href="{{route('backend.users.index')}}">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                Users
                            </a>
                            @endif
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="admin-sidenav-footer-label">Logged in as</div>
                        <div class="admin-sidenav-footer-name">{{ Auth::user()->name ?? 'Admin' }}</div>
                        <div class="small text-white-50">{{ Auth::user()->role ?? '' }}</div>
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main class="admin-main">
                    <div class="container-fluid px-4">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show admin-flash mb-4" role="alert">
                                <i class="fas fa-circle-check me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show admin-flash mb-4" role="alert">
                                <i class="fas fa-circle-exclamation me-2"></i>{{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if(session('warning'))
                            <div class="alert alert-warning alert-dismissible fade show admin-flash mb-4" role="alert">
                                <i class="fas fa-triangle-exclamation me-2"></i>{{ session('warning') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if(session('info'))
                            <div class="alert alert-info alert-dismissible fade show admin-flash mb-4" role="alert">
                                <i class="fas fa-circle-info me-2"></i>{{ session('info') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    </div>
                    @yield('content')
                </main>
                <footer class="py-4 admin-footer mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small flex-wrap gap-2">
                            <div class="text-muted">Copyright &copy; Online Shop {{ date('Y') }}. All rights reserved.</div>
                            <div class="d-flex align-items-center gap-3">
                                <a href="{{ route('shop') }}">View Store</a>
                                <span class="text-muted">Admin Panel</span>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{asset('admin-assets/js/scripts.js')}}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
        @yield('script')
        @stack('scripts')
    </body>
</html>
