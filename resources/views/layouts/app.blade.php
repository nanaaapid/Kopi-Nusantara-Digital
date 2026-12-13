
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'KopiNusantara')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml"
          href="{{ asset('favicon.svg') }}?v=2">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --coffee: #75543b;
            --coffee-dark: #49372b;
            --caramel: #b58a62;
            --cream: #f8f7f4;
            --sage: #87977d;
            --text: #37332f;
            --muted: #96918b;
            --border: #eeeae4;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--cream);
            color: var(--text);
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
        }

        /* NAVBAR */

        .main-navbar {
            background: rgba(255,255,255,.96);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            max-width: 1320px;
            width: 100%;
            min-height: 82px;
            margin: auto;
            padding: 0 28px;
        }

        .navbar-brand {
            display: inline-flex;
            align-items: center;
            color: var(--coffee-dark) !important;
            font-weight: 800;
            font-size: 19px;
            letter-spacing: -.6px;
            white-space: nowrap;
            margin-right: 25px;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: #f1e9df;
            color: var(--coffee);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 8px;
        }

        .navbar-collapse {
            flex-grow: 0;
            margin-left: auto;
        }

        .navbar-nav {
            align-items: center;
        }

        .nav-link {
            color: #77716b !important;
            font-size: 12px;
            font-weight: 500;
            padding: 10px 13px !important;
            border-radius: 30px;
            transition: .2s ease;
            white-space: nowrap;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #f3eee8;
            color: var(--coffee) !important;
        }

        .profile-button {
            background: #f5f3ef;
            border: none;
            border-radius: 30px;
            padding: 9px 14px;
            font-size: 12px;
            color: var(--coffee-dark);
            white-space: nowrap;
        }

        .navbar-toggler {
            border: none;
            box-shadow: none !important;
        }

        /* MAIN CONTENT */

        .main-content {
            max-width: 1300px;
            margin: auto;
            padding: 35px 28px 55px;
            min-height: 85vh;
        }

        .page-title {
            font-size: 25px;
            font-weight: 700;
            color: var(--coffee-dark);
            letter-spacing: -.8px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 12px;
            margin-top: 6px;
        }

        /* CARD */

        .card {
            border: 1px solid var(--border);
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 5px 25px rgba(70,50,30,.025);
            overflow: hidden;
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 18px 22px;
            color: var(--coffee-dark);
        }

        .card-body {
            padding: 22px;
        }

        .stat-card {
            padding: 22px;
            height: 100%;
            transition: .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(70,50,30,.07);
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 19px;
        }

        .icon-brown {
            background: #f2e9df;
            color: #876448;
        }

        .icon-green {
            background: #eaf0e7;
            color: #71866b;
        }

        .icon-yellow {
            background: #f8f0dc;
            color: #ae8950;
        }

        .icon-purple {
            background: #efebf5;
            color: #82719c;
        }

        .stat-label {
            color: var(--muted);
            font-size: 11px;
            margin-top: 17px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 700;
            color: var(--coffee-dark);
            margin-top: 5px;
            letter-spacing: -.7px;
        }

        /* HERO */

        .hero-section {
            background: linear-gradient(115deg,#eee4d8,#f6eee5 60%,#e9e4d8);
            border-radius: 25px;
            padding: 38px 42px;
            overflow: hidden;
            position: relative;
        }

        .hero-tag {
            display: inline-block;
            background: rgba(255,255,255,.65);
            color: var(--coffee);
            border-radius: 30px;
            padding: 7px 13px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .7px;
        }

        .hero-title {
            color: var(--coffee-dark);
            font-size: clamp(25px,3vw,37px);
            line-height: 1.35;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .hero-description {
            color: #76695d;
            line-height: 1.9;
            max-width: 510px;
            font-size: 12px;
        }

        .hero-decoration {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(255,255,255,.3);
            position: absolute;
            right: 50px;
            top: -65px;
        }

        .hero-coffee {
            font-size: 115px;
            color: rgba(117,84,59,.35);
            position: absolute;
            right: 80px;
            bottom: 5px;
        }

        /* BUTTON */

        .btn-coffee {
            background: var(--coffee);
            color: white;
            border-radius: 30px;
            padding: 10px 19px;
            font-size: 12px;
            border: none;
            font-weight: 600;
        }

        .btn-coffee:hover {
            background: var(--coffee-dark);
            color: white;
        }

        .btn-soft {
            background: #f2ece5;
            color: var(--coffee);
            border-radius: 30px;
            padding: 9px 17px;
            font-size: 12px;
            border: none;
        }

        .btn-soft:hover {
            background: #e9ded2;
            color: var(--coffee-dark);
        }

        /* TABLE */

        .table {
            font-size: 12px;
            margin-bottom: 0;
        }

        .table thead th {
            background: #faf9f7;
            color: #8b8279;
            font-weight: 600;
            padding: 14px 17px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 17px;
            vertical-align: middle;
            color: #59534d;
        }

        .table tbody tr:hover {
            background: #fcfaf7;
        }

        .badge {
            padding: 7px 11px;
            border-radius: 30px;
            font-weight: 500;
            font-size: 10px;
        }

        .section-heading {
            font-size: 15px;
            font-weight: 700;
            color: var(--coffee-dark);
        }

        .section-description {
            font-size: 11px;
            color: var(--muted);
            margin-top: 5px;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 11px 13px;
            font-size: 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--caramel);
            box-shadow: 0 0 0 3px rgba(181,138,98,.12);
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: #aaa39b;
            font-size: 11px;
            border-top: 1px solid var(--border);
            background: white;
        }

        .alert {
            border: none;
            border-radius: 12px;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 1199.98px) {
            .navbar-container {
                padding: 12px 20px;
            }

            .navbar-collapse {
                flex-basis: 100%;
                flex-grow: 1;
                margin-left: 0;
            }

            .navbar-nav {
                align-items: flex-start;
                padding-top: 12px;
            }

            .profile-button {
                margin-top: 8px;
            }
        }

        @media(max-width: 768px) {
            .main-content {
                padding: 25px 15px 40px;
            }

            .hero-section {
                padding: 28px 23px;
            }

            .hero-coffee {
                right: 15px;
                font-size: 75px;
            }

            .hero-decoration {
                right: 0;
            }

            .stat-value {
                font-size: 21px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $role = auth()->user()->role;
@endphp

<!-- NAVBAR -->
<nav class="navbar navbar-expand-xl main-navbar">
    <div class="navbar-container d-flex align-items-center">

        <!-- LOGO -->
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <span class="brand-icon">
                <i class="bi bi-cup-hot-fill"></i>
            </span>
            KopiNusantara
        </a>

        <!-- MOBILE BUTTON -->
        <button class="navbar-toggler ms-auto" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavigation"
                aria-controls="mainNavigation"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="mainNavigation">

            <ul class="navbar-nav ms-auto align-items-xl-center">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">
                        Dashboard
                    </a>
                </li>

                @if(in_array($role,['admin','petugas']))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('farmers.*') ? 'active' : '' }}"
                       href="{{ route('farmers.index') }}">Petani</a>
                </li>
                @endif

                @if(in_array($role,['admin','petugas','petani']))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('harvests.*') ? 'active' : '' }}"
                       href="{{ route('harvests.index') }}">Panen</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}"
                       href="{{ route('transactions.index') }}">Transaksi</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}"
                       href="{{ route('payments.index') }}">Pembayaran</a>
                </li>
                @endif

                @if(in_array($role,['admin','petugas']))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('quality.*') ? 'active' : '' }}"
                       href="{{ route('quality.index') }}">Mutu</a>
                </li>
                @endif

                @if(in_array($role,['admin','petugas','eksportir']))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('traceability.*') ? 'active' : '' }}"
                       href="{{ route('traceability.index') }}">Traceability</a>
                </li>
                @endif

                @if(in_array($role,['admin','petugas']))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('mov.*') ? 'active' : '' }}"
                    href="{{ route('mov.index') }}">
                        MOV
                    </a>
                </li>
                @endif

                @if(in_array($role,['admin','petugas']))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                       href="{{ route('reports.index') }}">Laporan</a>
                </li>
                @endif

            </ul>

            <!-- PROFILE -->
            <div class="dropdown ms-xl-3">

                <button class="profile-button dropdown-toggle"
                        data-bs-toggle="dropdown">

                    <i class="bi bi-person-circle me-1"></i>
                    {{ auth()->user()->name }}

                </button>

                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-4 mt-2">

                    <li>
                        <span class="dropdown-item-text small text-muted">
                            {{ ucfirst($role) }}
                        </span>
                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                    class="dropdown-item text-danger small">

                                <i class="bi bi-box-arrow-right me-2"></i>
                                Logout

                            </button>
                        </form>
                    </li>

                </ul>

            </div>

        </div>
    </div>
</nav>

<!-- CONTENT -->
<main class="main-content">

    @if(session('success'))
        <div class="alert alert-success mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mb-4">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')

</main>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        KopiNusantara Digital · Coffee Management Platform
        <br>
        <span class="mt-1 d-inline-block">
            Menghubungkan petani, kualitas, dan rantai pasok kopi.
        </span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
<script>
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js')
            .catch(error => console.error('SW error:', error));
    }
</script>
</body>
</html>
