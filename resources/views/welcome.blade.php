<!doctype html>
<html lang="en">

<head>
    <title>Minimarket | {{ $title ?? 'Dashboard' }}</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta name="description"
        content="Admindek - Modern responsive dashboard template built with Bootstrap 5. Features dark/light themes, RTL support, and extensive UI components for admin panels and web applications." />
    <meta name="keywords"
        content="Admindek - Bootstrap 5 admin template, responsive dashboard, dark mode, RTL support, admin panel, UI components, web application template, modern dashboard" />
    <meta name="author" content="DashboardPack.com" />
    <meta name="theme-color" content="#1e293b" />
    <meta name="color-scheme" content="light dark" />

    <meta property="og:type" content="website" />
    <meta property="og:title" content="Sample Page | Admindek Dashboard Template" />
    <meta property="og:description"
        content="Modern responsive dashboard template built with Bootstrap 5. Features dark/light themes, RTL support, and extensive UI components." />
    <meta property="og:site_name" content="Admindek" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Sample Page | Admindek Dashboard Template" />
    <meta name="twitter:description"
        content="Modern responsive dashboard template built with Bootstrap 5. Features dark/light themes, RTL support, and extensive UI components." />

    <link rel="icon" href="{{ asset('assets') }}/images/favicon.svg" type="image/svg+xml" />
    <link rel="apple-touch-icon" href="{{ asset('assets') }}/images/apple-touch-icon.png" />
    <link rel="manifest" href="{{ asset('assets') }}/images/site.html" />
    <link rel="stylesheet" href="{{ asset('assets') }}/css/plugins/dataTables.bootstrap5.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600&amp;display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets') }}/css/plugins/phosphor-icons.css" />
    <link rel="stylesheet" href="{{ asset('assets') }}/css/plugins/tabler-icons.min.css" />
    <link rel="stylesheet" href="{{ asset('assets') }}/css/style.css" id="main-style-link" />
    <link rel="stylesheet" href="{{ asset('assets') }}/css/style-preset.css" />
    <link rel="stylesheet" href="{{ asset('assets') }}/parsleyjs/parsley.css" />
    <link rel="stylesheet" href="{{ asset('plugins') }}/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/daterangepicker/daterangepicker.css">
    <style>
        #loader {
            position: fixed;
            inset: 0;
            background: rgba(255, 255, 255, 0.4);
            /* transparan */
            justify-content: center;
            align-items: center;
            z-index: 9999;
            display: none;
        }

        .spinner {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 9px solid;
            border-color: #474bff #0000;
            animation: spinner-0tkp9a 1s infinite;
        }

        @keyframes spinner-0tkp9a {
            to {
                transform: rotate(.5turn);
            }
        }

        .swal2-container {
            z-index: 20000 !important;
        }
    </style>
</head>

<body data-pc-preset="preset-1" data-pc-sidebar-caption="true" data-pc-direction="ltr" data-pc-theme="light">
    <div id="loader">
        <div class="spinner"></div>
    </div>
    <nav class="pc-sidebar">
        <div class="navbar-wrapper">
            <div class="m-header">
                <a href="{{ route('dashboard') }}" class="b-brand text-primary">
                    <img src="{{ asset('assets') }}/images/logo-white.svg" class="img-fluid" alt="logo"
                        width="150" />
                </a>
            </div>
            <div class="navbar-content">
                <ul class="pc-navbar">
                    <li class="pc-item">
                        <a href="{{ route('dashboard') }}" class="pc-link">
                            <span class="pc-micon">
                                <i class="fas fa-home"></i>
                            </span>
                            <span class="pc-mtext" data-i18n="Dashboard">Dashboard</span>
                        </a>
                    </li>
                    <li class="pc-item pc-caption">
                        <label data-i18n="Laporan">Laporan</label>
                        <i class="ph ph-calendar-blank"></i>
                    </li>
                    <li class="pc-item pc-hasmenu">
                        <a href="#!" class="pc-link">
                            <span class="pc-micon">
                                <i class="fas fa-money-check"></i>
                            </span>
                            <span class="pc-mtext" data-i18n="Penjualan">Penjualan</span>
                            <span class="pc-arrow"><i class="ti ti-chevron-right"></i></span>
                        </a>
                        <ul class="pc-submenu">
                            <li class="pc-item">
                                <a class="pc-link" href="{{ route('jumlahTransaksi') }}" data-i18n="Jumlah Transaksi">
                                    Jumlah Transaksi
                                </a>
                            </li>
                            <li class="pc-item">
                                <a class="pc-link" href="{{ route('omzet') }}" data-i18n="Omzet & Laba">
                                    Omzet & Laba
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pc-item">
                        <a href="{{ route('detailPenjualan') }}" class="pc-link">
                            <span class="pc-micon">
                                <i class="fas fa-hand-holding-usd"></i>
                            </span>
                            <span class="pc-mtext" data-i18n="Detail Penjualan">Detail Penjualan</span>
                        </a>
                    </li>
                    <li class="pc-item">
                        <a href="{{ route('produkTerlaris') }}" class="pc-link">
                            <span class="pc-micon">
                                <i class="fas fa-money-bill-alt"></i>
                            </span>
                            <span class="pc-mtext" data-i18n="Produk Terlaris">Produk Terlaris</span>
                        </a>
                    </li>
                    <li class="pc-item">
                        <a href="{{ route('produkTidakLaku') }}" class="pc-link">
                            <span class="pc-micon">
                                <i class="fas fa-coins"></i>
                            </span>
                            <span class="pc-mtext" data-i18n="Produk Tidak Laku">Produk Tidak Laku</span>
                        </a>
                    </li>

                    <li class="pc-item pc-caption">
                        <label data-i18n="Master Data">Master Data</label>
                        <i class="ph ph-calendar-blank"></i>
                    </li>
                    <li class="pc-item">
                        <a href="{{ route('suppliers') }}" class="pc-link">
                            <span class="pc-micon">
                                <i class="fas fa-users"></i>
                            </span>
                            <span class="pc-mtext" data-i18n="Suppliers">Suppliers</span>
                        </a>
                    </li>
                    <li class="pc-item">
                        <a href="{{ route('product') }}" class="pc-link">
                            <span class="pc-micon">
                                <i class="fas fa-box"></i>
                            </span>
                            <span class="pc-mtext" data-i18n="Products">Products</span>
                        </a>
                    </li>
                    <li class="pc-item pc-caption">
                        <label data-i18n="Pengaturan">Pengaturan</label>
                        <i class="ph ph-calendar-blank"></i>
                    </li>
                    <li class="pc-item">
                        <a href="#" class="pc-link">
                            <span class="pc-micon">
                                <i class="fas fa-users-cog"></i>
                            </span>
                            <span class="pc-mtext" data-i18n="User">User</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <header class="pc-header">
        <div class="header-wrapper">
            <div class="me-auto pc-mob-drp">
                <ul class="list-unstyled">
                    <li class="pc-h-item pc-sidebar-collapse">
                        <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
                            <i class="ph ph-list"></i>
                        </a>
                    </li>
                    <li class="pc-h-item pc-sidebar-popup">
                        <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
                            <i class="ph ph-list"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="ms-auto">
                <ul class="list-unstyled">
                    <li class="dropdown pc-h-item">
                        <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown"
                            href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <i class="ph ph-sun-dim"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
                            <a href="#!" class="dropdown-item" onclick="layout_change('dark')">
                                <i class="ph ph-moon"></i>
                                <span>Dark</span>
                            </a>
                            <a href="#!" class="dropdown-item" onclick="layout_change('light')">
                                <i class="ph ph-sun"></i>
                                <span>Light</span>
                            </a>
                            <a href="#!" class="dropdown-item" onclick="layout_change_default()">
                                <i class="ph ph-cpu"></i>
                                <span>Default</span>
                            </a>
                        </div>
                    </li>
                    <li class="dropdown pc-h-item header-user-profile">
                        <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown"
                            href="#" role="button" aria-haspopup="false" data-bs-auto-close="outside"
                            aria-expanded="false">
                            <i class="ph ph-user-circle"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
                            <div class="dropdown-header">
                                <h6 class="mb-0">{{ $user->name }}</h6>
                                <small class="text-muted"><a href="#"
                                        class="__cf_email__">{{ $user->email }}</a></small>
                                <span class="badge bg-success-subtle text-success mt-1">{{ $user->role }}</span>
                            </div>
                            <a href="#!" class="dropdown-item">
                                <i class="ph ph-user-circle"></i>
                                <span>Profile & Settings</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" style="cursor: pointer" onclick="logout()">
                                <i class="ph ph-sign-out"></i>
                                <span>Sign Out</span>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <div class="pc-container">
        @yield('konten')

    </div>
    <footer class="pc-footer">
        <div class="footer-wrapper container-fluid">
            <div class="row">
                <div class="col my-1">
                    <p class="m-0">Minimarket by <a href="https://www.instagram.com/inurrie99/"
                            target="_blank">inurrie99</a></p>
                </div>
            </div>
        </div>
    </footer>

    <script data-cfasync="false"
        src="{{ asset('assets') }}/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="{{ asset('assets') }}/js/plugins/popper.min.js"></script>
    <script src="{{ asset('assets') }}/js/plugins/simplebar.min.js"></script>
    <script src="{{ asset('assets') }}/js/plugins/bootstrap.min.js"></script>
    <script src="{{ asset('assets') }}/js/plugins/i18next.min.js"></script>
    <script src="{{ asset('assets') }}/js/plugins/i18nextHttpBackend.min.js"></script>
    <script src="{{ asset('assets') }}/js/script.js"></script>
    <script src="{{ asset('assets') }}/js/theme.js"></script>
    <script src="{{ asset('assets') }}/js/multi-lang.js"></script>
    <script src="{{ asset('assets') }}/jquery/jquery.min.js"></script>
    <script src="{{ asset('assets') }}/parsleyjs/parsley.min.js"></script>
    <script src="{{ asset('assets') }}/parsleyjs/i18n/id.js"></script>
    <script src="{{ asset('assets') }}/sweetalert2/sweetalert2.all.min.js"></script>
    <script src="{{ asset('assets') }}/js/plugins/dataTables.min.js"></script>
    <script src="{{ asset('assets') }}/js/plugins/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('assets') }}/moment/min/moment.min.js"></script>
    <script src="{{ asset('assets') }}/daterangepicker/daterangepicker.min.js"></script>
    <script>
        function logout() {
            Swal.fire({
                title: 'Anda yakin?',
                text: 'Apakah anda yakin untuk logout?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Tidak',
                confirmButtonText: 'Ya, logout!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('logout') }}";
                }
            });

        }
    </script>
    @stack('scripts')
    <script>
        layout_change('light');
    </script>
    <script>
        change_box_container('false');
    </script>
    <script>
        layout_caption_change('true');
    </script>
    <script>
        layout_rtl_change('false');
    </script>
    <script>
        preset_change('preset-1');
    </script>
    <script>
        layout_theme_sidebar_change('false');
    </script>
    <div class="pct-c-btn-modern">
        <button type="button" class="customizer-trigger" data-bs-toggle="offcanvas"
            data-bs-target="#offcanvas_pc_layout" data-bs-toggle="tooltip" data-bs-placement="left"
            title="Theme Customizer">
            <div class="trigger-icon">
                <i class="ph ph-palette"></i>
            </div>
            <div class="trigger-text">Customize</div>
        </button>
    </div>
    <div class="offcanvas border-0 pct-offcanvas-modern offcanvas-end" tabindex="-1" id="offcanvas_pc_layout">
        <div class="customizer-header">
            <div class="header-content">
                <div class="header-icon">
                    <i class="ph ph-paint-brush"></i>
                </div>
                <div class="header-info">
                    <h5 class="customizer-title">Theme Customizer</h5>
                    <p class="customizer-subtitle">Personalize your experience</p>
                </div>
            </div>
            <div class="header-actions">
                <button type="button" class="btn-reset" id="layoutreset" data-bs-toggle="tooltip"
                    title="Reset to defaults">
                    <i class="ph ph-arrow-clockwise"></i>
                </button>
                <button type="button" class="btn-close-modern" data-bs-dismiss="offcanvas" aria-label="Close">
                    <i class="ph ph-x"></i>
                </button>
            </div>
        </div>
        <div class="customizer-search">
            <div class="search-container">
                <i class="ph ph-magnifying-glass search-icon"></i>
                <input type="text" class="search-input" placeholder="Search settings..." id="customizer-search">
            </div>
        </div>

        <div class="quick-theme-toggle">
            <div class="quick-toggle-header">
                <h6 class="toggle-title">Theme Mode</h6>
                <p class="toggle-subtitle">Quick switch between themes</p>
            </div>
            <div class="theme-mode-switcher">
                <button class="theme-mode-btn active" data-mode="light" onclick="layout_change('light');"
                    data-bs-toggle="tooltip" title="Light Mode">
                    <i class="ph ph-sun"></i>
                    <span>Light</span>
                </button>
                <button class="theme-mode-btn" data-mode="dark" onclick="layout_change('dark');"
                    data-bs-toggle="tooltip" title="Dark Mode">
                    <i class="ph ph-moon"></i>
                    <span>Dark</span>
                </button>
            </div>
        </div>
        <div class="customizer-navigation">
            <div class="nav-pills-modern" id="customizer-nav" role="tablist">
                <button class="nav-pill active" id="layout-tab" data-bs-toggle="pill" data-bs-target="#layout-panel"
                    type="button" role="tab" aria-controls="layout-panel" aria-selected="true">
                    <i class="ph ph-layout"></i>
                    <span>Layout</span>
                </button>
                <button class="nav-pill" id="colors-tab" data-bs-toggle="pill" data-bs-target="#colors-panel"
                    type="button" role="tab" aria-controls="colors-panel" aria-selected="false">
                    <i class="ph ph-palette"></i>
                    <span>Colors</span>
                </button>
                <button class="nav-pill" id="advanced-tab" data-bs-toggle="pill" data-bs-target="#advanced-panel"
                    type="button" role="tab" aria-controls="advanced-panel" aria-selected="false">
                    <i class="ph ph-gear-six"></i>
                    <span>Advanced</span>
                </button>
            </div>
        </div>
        <div class="customizer-content">
            <div class="tab-content-modern" id="customizer-content">
                <div class="tab-pane-modern fade show active" id="layout-panel" role="tabpanel"
                    aria-labelledby="layout-tab" tabindex="0">
                    <div class="settings-group">
                        <div class="group-header">
                            <h6 class="group-title">Sidebar Configuration</h6>
                            <p class="group-description">Customize your sidebar appearance</p>
                        </div>
                        <div class="setting-item">
                            <div class="setting-info">
                                <label class="setting-label">Sidebar Theme</label>
                                <span class="setting-help">Choose between light and dark sidebar</span>
                            </div>
                            <div class="setting-control">
                                <div class="toggle-group">
                                    <button class="toggle-option" data-value="true"
                                        onclick="layout_theme_sidebar_change('true');" data-bs-toggle="tooltip"
                                        title="Light Sidebar">
                                        <i class="ph ph-sun"></i>
                                        <span>Light</span>
                                    </button>
                                    <button class="toggle-option active" data-value="false"
                                        onclick="layout_theme_sidebar_change('false');" data-bs-toggle="tooltip"
                                        title="Dark Sidebar">
                                        <i class="ph ph-moon"></i>
                                        <span>Dark</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="setting-item">
                            <div class="setting-info">
                                <label class="setting-label">Sidebar Icons</label>
                                <span class="setting-help">Show or hide navigation icons</span>
                            </div>
                            <div class="setting-control">
                                <div class="toggle-group sidebar-icons">
                                    <button class="toggle-option active" data-value="true"
                                        onclick="layout_sidebar_icons_change('true');" data-bs-toggle="tooltip"
                                        title="Show Icons">
                                        <i class="ph ph-squares-four"></i>
                                        <span>Show</span>
                                    </button>
                                    <button class="toggle-option" data-value="false"
                                        onclick="layout_sidebar_icons_change('false');" data-bs-toggle="tooltip"
                                        title="Hide Icons">
                                        <i class="ph ph-minus-square"></i>
                                        <span>Hide</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="setting-item">
                            <div class="setting-info">
                                <label class="setting-label">Sidebar Caption</label>
                                <span class="setting-help">Show or hide navigation captions</span>
                            </div>
                            <div class="setting-control">
                                <div class="image-toggle-group">
                                    <button class="image-toggle active" data-value="true"
                                        onclick="layout_caption_change('true');" data-bs-toggle="tooltip"
                                        title="Show Captions">
                                        <img src="{{ asset('assets') }}/images/customizer/caption-on.svg"
                                            alt="Caption On" class="toggle-preview">
                                        <span class="toggle-label">Show</span>
                                    </button>
                                    <button class="image-toggle" data-value="false"
                                        onclick="layout_caption_change('false');" data-bs-toggle="tooltip"
                                        title="Hide Captions">
                                        <img src="{{ asset('assets') }}/images/customizer/caption-off.svg"
                                            alt="Caption Off" class="toggle-preview">
                                        <span class="toggle-label">Hide</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="setting-item pc-rtl">
                            <div class="setting-info">
                                <label class="setting-label">Text Direction</label>
                                <span class="setting-help">Left-to-right or right-to-left layout</span>
                            </div>
                            <div class="setting-control">
                                <div class="image-toggle-group">
                                    <button class="image-toggle active" data-value="false"
                                        onclick="layout_rtl_change('false');" data-bs-toggle="tooltip"
                                        title="Left to Right">
                                        <img src="{{ asset('assets') }}/images/customizer/ltr.svg" alt="LTR"
                                            class="toggle-preview">
                                        <span class="toggle-label">LTR</span>
                                    </button>
                                    <button class="image-toggle" data-value="true"
                                        onclick="layout_rtl_change('true');" data-bs-toggle="tooltip"
                                        title="Right to Left">
                                        <img src="{{ asset('assets') }}/images/customizer/rtl.svg" alt="RTL"
                                            class="toggle-preview">
                                        <span class="toggle-label">RTL</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="setting-item pc-box-width">
                            <div class="setting-info">
                                <label class="setting-label">Layout Width</label>
                                <span class="setting-help">Container width configuration</span>
                            </div>
                            <div class="setting-control">
                                <div class="image-toggle-group">
                                    <button class="image-toggle active" data-value="false"
                                        onclick="change_box_container('false')" data-bs-toggle="tooltip"
                                        title="Full Width Layout">
                                        <img src="{{ asset('assets') }}/images/customizer/full.svg" alt="Full Width"
                                            class="toggle-preview">
                                        <span class="toggle-label">Full</span>
                                    </button>
                                    <button class="image-toggle" data-value="true"
                                        onclick="change_box_container('true')" data-bs-toggle="tooltip"
                                        title="Fixed Width Layout">
                                        <img src="{{ asset('assets') }}/images/customizer/fixed.svg"
                                            alt="Fixed Width" class="toggle-preview">
                                        <span class="toggle-label">Fixed</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane-modern fade" id="colors-panel" role="tabpanel" aria-labelledby="colors-tab"
                    tabindex="0">
                    <div class="settings-group">
                        <div class="group-header">
                            <h6 class="group-title">Theme Colors</h6>
                            <p class="group-description">Customize your color scheme</p>
                        </div>
                        <div class="setting-item">
                            <div class="setting-info">
                                <label class="setting-label">Primary Color</label>
                                <span class="setting-help">Choose your main brand color</span>
                            </div>
                            <div class="setting-control">
                                <div class="color-palette preset-color">
                                    <button class="color-swatch-small active" data-bs-toggle="tooltip"
                                        title="Ocean Blue" data-value="preset-1">
                                        <span class="color-preview-small" style="background: #4680ff;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Royal Purple"
                                        data-value="preset-2">
                                        <span class="color-preview-small" style="background: #7c4dff;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Rose Pink"
                                        data-value="preset-3">
                                        <span class="color-preview-small" style="background: #e91e63;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Crimson Red"
                                        data-value="preset-4">
                                        <span class="color-preview-small" style="background: #dc2626;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip"
                                        title="Vibrant Orange" data-value="preset-5">
                                        <span class="color-preview-small" style="background: #ff9800;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Golden Yellow"
                                        data-value="preset-6">
                                        <span class="color-preview-small" style="background: #ffd54f;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Forest Green"
                                        data-value="preset-7">
                                        <span class="color-preview-small" style="background: #4caf50;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Aqua Cyan"
                                        data-value="preset-8">
                                        <span class="color-preview-small" style="background: #00bcd4;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                </div>
                                <button class="reset-color-btn" data-target="preset-color" data-bs-toggle="tooltip"
                                    title="Reset to default">
                                    <i class="ph ph-arrow-clockwise"></i>
                                    <span>Reset to Default</span>
                                </button>
                            </div>
                        </div>
                        <div class="setting-item">
                            <div class="setting-info">
                                <label class="setting-label">Header Theme</label>
                                <span class="setting-help">Customize header background color</span>
                            </div>
                            <div class="setting-control">
                                <div class="color-palette header-color">
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Ocean Blue"
                                        data-value="preset-1">
                                        <span class="color-preview-small" style="background: #4680ff;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Royal Purple"
                                        data-value="preset-2">
                                        <span class="color-preview-small" style="background: #7c4dff;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Rose Pink"
                                        data-value="preset-3">
                                        <span class="color-preview-small" style="background: #e91e63;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Crimson Red"
                                        data-value="preset-4">
                                        <span class="color-preview-small" style="background: #dc2626;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip"
                                        title="Vibrant Orange" data-value="preset-5">
                                        <span class="color-preview-small" style="background: #ff9800;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Golden Yellow"
                                        data-value="preset-6">
                                        <span class="color-preview-small" style="background: #ffd54f;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Forest Green"
                                        data-value="preset-7">
                                        <span class="color-preview-small" style="background: #4caf50;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Aqua Cyan"
                                        data-value="preset-8">
                                        <span class="color-preview-small" style="background: #00bcd4;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                </div>
                                <button class="reset-color-btn" data-target="header-color" data-bs-toggle="tooltip"
                                    title="Reset to default">
                                    <i class="ph ph-arrow-clockwise"></i>
                                    <span>Reset to Default</span>
                                </button>
                            </div>
                        </div>
                        <div class="setting-item">
                            <div class="setting-info">
                                <label class="setting-label">Navbar Theme</label>
                                <span class="setting-help">Customize navigation bar colors</span>
                            </div>
                            <div class="setting-control">
                                <div class="color-palette navbar-color">
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Ocean Blue"
                                        data-value="preset-1">
                                        <span class="color-preview-small" style="background: #4680ff;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Royal Purple"
                                        data-value="preset-2">
                                        <span class="color-preview-small" style="background: #7c4dff;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Rose Pink"
                                        data-value="preset-3">
                                        <span class="color-preview-small" style="background: #e91e63;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Crimson Red"
                                        data-value="preset-4">
                                        <span class="color-preview-small" style="background: #dc2626;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip"
                                        title="Vibrant Orange" data-value="preset-5">
                                        <span class="color-preview-small" style="background: #ff9800;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Golden Yellow"
                                        data-value="preset-6">
                                        <span class="color-preview-small" style="background: #ffd54f;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Forest Green"
                                        data-value="preset-7">
                                        <span class="color-preview-small" style="background: #4caf50;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Aqua Cyan"
                                        data-value="preset-8">
                                        <span class="color-preview-small" style="background: #00bcd4;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                </div>
                                <button class="reset-color-btn" data-target="navbar-color" data-bs-toggle="tooltip"
                                    title="Reset to default">
                                    <i class="ph ph-arrow-clockwise"></i>
                                    <span>Reset to Default</span>
                                </button>
                            </div>
                        </div>
                        <div class="setting-item">
                            <div class="setting-info">
                                <label class="setting-label">Logo Theme</label>
                                <span class="setting-help">Brand logo area customization</span>
                            </div>
                            <div class="setting-control">
                                <div class="color-palette logo-color">
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Ocean Blue"
                                        data-value="preset-1">
                                        <span class="color-preview-small" style="background: #4680ff;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Royal Purple"
                                        data-value="preset-2">
                                        <span class="color-preview-small" style="background: #7c4dff;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Rose Pink"
                                        data-value="preset-3">
                                        <span class="color-preview-small" style="background: #e91e63;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Crimson Red"
                                        data-value="preset-4">
                                        <span class="color-preview-small" style="background: #dc2626;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip"
                                        title="Vibrant Orange" data-value="preset-5">
                                        <span class="color-preview-small" style="background: #ff9800;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Golden Yellow"
                                        data-value="preset-6">
                                        <span class="color-preview-small" style="background: #ffd54f;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Forest Green"
                                        data-value="preset-7">
                                        <span class="color-preview-small" style="background: #4caf50;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Aqua Cyan"
                                        data-value="preset-8">
                                        <span class="color-preview-small" style="background: #00bcd4;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                </div>
                                <button class="reset-color-btn" data-target="logo-color" data-bs-toggle="tooltip"
                                    title="Reset to default">
                                    <i class="ph ph-arrow-clockwise"></i>
                                    <span>Reset to Default</span>
                                </button>
                            </div>
                        </div>
                        <div class="setting-item">
                            <div class="setting-info">
                                <label class="setting-label">Caption Colors</label>
                                <span class="setting-help">Navigation caption text colors</span>
                            </div>
                            <div class="setting-control">
                                <div class="color-palette caption-color">
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Ocean Blue"
                                        data-value="preset-1">
                                        <span class="color-preview-small" style="background: #4680ff;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Royal Purple"
                                        data-value="preset-2">
                                        <span class="color-preview-small" style="background: #7c4dff;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Rose Pink"
                                        data-value="preset-3">
                                        <span class="color-preview-small" style="background: #e91e63;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Crimson Red"
                                        data-value="preset-4">
                                        <span class="color-preview-small" style="background: #dc2626;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip"
                                        title="Vibrant Orange" data-value="preset-5">
                                        <span class="color-preview-small" style="background: #ff9800;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Golden Yellow"
                                        data-value="preset-6">
                                        <span class="color-preview-small" style="background: #ffd54f;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Forest Green"
                                        data-value="preset-7">
                                        <span class="color-preview-small" style="background: #4caf50;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                    <button class="color-swatch-small" data-bs-toggle="tooltip" title="Aqua Cyan"
                                        data-value="preset-8">
                                        <span class="color-preview-small" style="background: #00bcd4;"></span>
                                        <i class="ph ph-check color-check"></i>
                                    </button>
                                </div>
                                <button class="reset-color-btn" data-target="caption-color" data-bs-toggle="tooltip"
                                    title="Reset to default">
                                    <i class="ph ph-arrow-clockwise"></i>
                                    <span>Reset to Default</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane-modern fade" id="advanced-panel" role="tabpanel" aria-labelledby="advanced-tab"
                    tabindex="0">
                    <div class="settings-group">
                        <div class="group-header">
                            <h6 class="group-title">Advanced Settings</h6>
                            <p class="group-description">Fine-tune interface details</p>
                        </div>
                        <div class="setting-item">
                            <div class="setting-info">
                                <label class="setting-label">Dropdown Menu Icons</label>
                                <span class="setting-help">Choose icons for expandable menus</span>
                            </div>
                            <div class="setting-control">
                                <div class="icon-selector drp-menu-icon">
                                    <button class="icon-option active" data-value="preset-1" data-bs-toggle="tooltip"
                                        title="Chevron Right">
                                        <i class="ti ti-chevron-right"></i>
                                    </button>
                                    <button class="icon-option" data-value="preset-2" data-bs-toggle="tooltip"
                                        title="Double Chevron">
                                        <i class="ti ti-chevrons-right"></i>
                                    </button>
                                    <button class="icon-option" data-value="preset-3" data-bs-toggle="tooltip"
                                        title="Caret Right">
                                        <i class="ti ti-caret-right"></i>
                                    </button>
                                    <button class="icon-option" data-value="preset-4" data-bs-toggle="tooltip"
                                        title="Plus Circle">
                                        <i class="ti ti-circle-plus"></i>
                                    </button>
                                    <button class="icon-option" data-value="preset-5" data-bs-toggle="tooltip"
                                        title="Plus">
                                        <i class="ti ti-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="setting-item">
                            <div class="setting-info">
                                <label class="setting-label">Link Indicators</label>
                                <span class="setting-help">Icons for menu link items</span>
                            </div>
                            <div class="setting-control">
                                <div class="icon-selector drp-menu-link-icon">
                                    <button class="icon-option active" data-value="preset-1" data-bs-toggle="tooltip"
                                        title="No Icon">
                                        <span class="no-icon">None</span>
                                    </button>
                                    <button class="icon-option" data-value="preset-2" data-bs-toggle="tooltip"
                                        title="Arrow Right">
                                        <i class="ti ti-arrow-narrow-right"></i>
                                    </button>
                                    <button class="icon-option" data-value="preset-3" data-bs-toggle="tooltip"
                                        title="Chevron Right">
                                        <i class="ti ti-chevron-right"></i>
                                    </button>
                                    <button class="icon-option" data-value="preset-4" data-bs-toggle="tooltip"
                                        title="Double Chevron">
                                        <i class="ti ti-chevrons-right"></i>
                                    </button>
                                    <button class="icon-option" data-value="preset-5" data-bs-toggle="tooltip"
                                        title="Corner Down">
                                        <i class="ti ti-corner-down-right"></i>
                                    </button>
                                    <button class="icon-option" data-value="preset-6" data-bs-toggle="tooltip"
                                        title="Dash">
                                        <i class="ti ti-minus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
        integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
        data-cf-beacon='{"version":"2024.11.0","token":"a6117f2172474edeb039d2a90d541d53","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}'
        crossorigin="anonymous"></script>
</body>

</html>
