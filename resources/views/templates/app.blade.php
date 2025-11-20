<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TIXID</title>
    <link rel="icon"
        href="https://play-lh.googleusercontent.com/tLaJ1U__i5vdc4TJFjsVVmu2e-K0zVtiOOhMZiqnS6BCvhpxG8rCC0hzeQuUKCtJ5g">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />

    {{-- Jquery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    {{-- dataTable --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css
">

@stack('style')
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <!-- Container wrapper -->
        <div class="container">
            <!-- Navbar brand -->
            <a class="navbar-brand me-2" href="https://mdbgo.com/">
                <img src="https://play-lh.googleusercontent.com/tLaJ1U__i5vdc4TJFjsVVmu2e-K0zVtiOOhMZiqnS6BCvhpxG8rCC0hzeQuUKCtJ5g"
                    height="16" alt="MDB Logo" loading="lazy" style="margin-top: -1px;" />
            </a>

            <!-- Toggle button -->
            <button data-mdb-collapse-init class="navbar-toggler" type="button" data-mdb-target="#navbarButtonsExample"
                aria-controls="navbarButtonsExample" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Collapsible wrapper -->
            <div class="collapse navbar-collapse" id="navbarButtonsExample">
                @if (Auth::check() && Auth::user()->role == 'admin')
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="navbarDropdownMenuLink" role="button"
                                data-mdb-dropdown-init aria-expanded="false">
                                Dropdown link
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                <li><a class="dropdown-item" href="{{ route('admin.cinema.index') }}">Index</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.user.index') }}">User Index</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.movies.index') }}">Data Film</a></li>
                            </ul>
                        </li>
                    </ul>
                @elseif (Auth::check() && Auth::user()->role == 'staff')
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('staff.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="navbarDropdownMenuLink" role="button"
                                data-mdb-dropdown-init aria-expanded="false">
                                Dropdown link
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                <li><a class="dropdown-item" href="{{ route('staff.promo.index') }}">Promo</a></li>
                                <li><a class="dropdown-item" href="{{ route('staff.schedule.index') }}">Jadwal</a></li>
                            </ul>
                        </li>
                    </ul>
                @else
                    <!-- Left links -->
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cinema.list')}}">Bioskop</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Tiket</a>
                        </li>
                    </ul>
                @endif
            </div>

            <!-- Left links -->

            <div class="d-flex align-items-center">
                @if (Auth::user())
                    <a href="{{ route('logout') }}" class="btn btn-danger">Log out</a>
                @else
                    <a href="{{ route('login') }}">
                        <button data-mdb-ripple-init type="button" class="btn btn-link px-3 me-2">
                            Login
                        </button>
                    </a>
                    <a href="{{ route('sign_up') }}">
                        <button data-mdb-ripple-init type="button" class="btn btn-primary me-3">
                            Sign Up
                        </button>
                    </a>
                @endif
            </div>
        </div>
        <!-- Collapsible wrapper -->
        </div>
        <!-- Container wrapper -->
    </nav>
    <!-- Navbar -->
    @if (Session::get('accessDenied'))
        <div class="alert alert-danger alert-top-right">{{ Session::get('accessDenied') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
    @endif

    {{-- mengisi konten dinamis --}}
    @yield('content')

    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"> </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
        integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
    </script>
    <!-- MDB -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.js"></script>
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.2.0/mdb.umd.min.js"></script>
    <!-- CDN chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @stack('script')
</body>

</html>
