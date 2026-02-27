<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('assets') }}/images/favicon.svg" type="image/svg+xml" />
    <title>Minimarket | {{ $title }}</title>

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('plugins') }}/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('dist') }}/css/adminlte.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/parsleyjs/parsley.css" />
    <link rel="stylesheet" href="{{ asset('plugins') }}/EasyAutocomplete/easy-autocomplete.min.css">
    <link rel="stylesheet" href="{{ asset('plugins') }}/EasyAutocomplete/easy-autocomplete.themes.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/daterangepicker/daterangepicker.css">
</head>

<body class="hold-transition layout-top-nav text-sm layout-navbar-fixed" style="height: auto;">
    <div class="wrapper">

        <nav class="main-header navbar navbar-expand-md border-bottom-0 navbar-light mb-3 elevation-1">
            <div class="container">
                <a href="{{ route('kasir') }}" class="navbar-brand">
                    <img src="{{ asset('assets') }}/images/logo-dark.svg" alt="AdminLTE Logo" class="brand-image"
                        style="opacity: .8">
                </a>

                <button class="navbar-toggler order-1" type="button" data-toggle="collapse"
                    data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse order-3" id="navbarCollapse">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a href="{{ route('kasir') }}" class="nav-link">Transaksi</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('history') }}" class="nav-link">Riwayat</a>
                        </li>
                    </ul>
                </div>

                <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link" data-toggle="dropdown" href="#">
                            <i class="far fa-user"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <div class="dropdown-header text-left mb-2">
                                <h6 class="mb-0">{{ $user->name }}</h6>
                                <small class="text-muted"><a href="#">{{ $user->email }}</a></small>
                                <span class="badge bg-primary text-success mt-1">{{ $user->role }}</span>
                            </div>
                            <a class="dropdown-item text-muted" href="{{ route('profil', $user->id) }}"><i
                                    class="fas fa-user"></i> Profil &
                                Setting</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="#" onclick="logout()"><i
                                    class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="content-wrapper pt-3">
            @yield('konten')
        </div>
        <footer class="main-footer">
            <div class="float-right d-none d-sm-inline">
                Versi 0.1.0
            </div>
            <strong>Copyright &copy; 2026 <a href="https://www.instagram.com/inurrie99/">inurrie99</a>.</strong>
            All rights
            reserved.
        </footer>
    </div>

    <script src="{{ asset('plugins') }}/jquery/jquery.min.js"></script>
    <script src="{{ asset('plugins') }}/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('dist') }}/js/adminlte.min.js"></script>
    <script src="{{ asset('dist') }}/js/demo.js"></script>
    <script src="{{ asset('assets') }}/parsleyjs/parsley.min.js"></script>
    <script src="{{ asset('assets') }}/parsleyjs/i18n/id.js"></script>
    <script src="{{ asset('assets') }}/sweetalert2/sweetalert2.all.min.js"></script>
    <script src="{{ asset('plugins') }}/EasyAutocomplete/jquery.easy-autocomplete.min.js"></script>
    <script src="{{ asset('assets') }}/moment/min/moment.min.js"></script>
    <script src="{{ asset('assets') }}/daterangepicker/daterangepicker.min.js"></script>
    <script>
        window.setTimeout("waktu()", 1000);

        function waktu() {
            var waktu = new Date();
            setTimeout("waktu()", 1000);
            document.getElementById("jam").innerHTML = waktu.getHours();
            document.getElementById("menit").innerHTML = waktu.getMinutes();
            document.getElementById("detik").innerHTML = waktu.getSeconds();
        }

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
</body>

</html>
