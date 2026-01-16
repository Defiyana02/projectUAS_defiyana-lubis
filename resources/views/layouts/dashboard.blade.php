<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Suendri">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Akademik') }}</title>

    <link rel="icon" href="{{ asset('images/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        /* --- CSS SIDEBAR (Kiri) --- */
        #sidebar-wrapper .list-group-item {
            background-color: transparent;
            color: white;
            border: none;
        }
        #sidebar-wrapper .list-group-item:hover {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
        }
        #sidebar-wrapper .list-group-item.active {
            background-color: rgba(255, 255, 255, 0.4);
            font-weight: bold;
            border: none;
        }

        /* --- PERUBAHAN BARU DISINI --- */

        /* 1. Background Content (Kanan) jadi Pink 100 */
        #page-content-wrapper {
            background-color: #FCE7F3; /* Pink 100 */
            min-height: 100vh; /* Agar full satu layar ke bawah */
        }

        /* 2. Tombol Menu jadi Pink 400 */
        .btn-pink {
            background-color: #F472B6; /* Pink 400 */
            border-color: #F472B6;
            color: white;
        }
        .btn-pink:hover {
            background-color: #ec4899; /* Efek hover sedikit lebih gelap */
            color: white;
            border-color: #ec4899;
        }
        
        /* Opsional: Agar navbar menyatu transparan, hapus jika ingin navbar tetap putih */
        /* .navbar { background-color: transparent !important; } */
    </style>

</head>

<body>

    <div class="d-flex" id="wrapper">
        <div class="border-right" id="sidebar-wrapper" style="background-color: #F472B6;"> 
            <div class="sidebar-heading text-white">KOSMETIK DEFI</div>

            <div class="list-group list-group-flush">
                <a href="{{ url('dashboard') }}" class="list-group-item list-group-item-action {{ Request::is('dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('products.index') }}" class="list-group-item list-group-item-action {{ Request::is('products') ? 'active' : '' }}">Produk</a>
                <a href="{{ route('orders.index') }}" class="list-group-item list-group-item-action {{ Request::is('orders') ? 'active' : '' }}">Transaksi</a>
                <a href="{{ route('customers.index') }}" class="list-group-item list-group-item-action {{ Request::is('customers') ? 'active' : '' }}" >Pelanggan</a>
                <a class="list-group-item list-group-item-action" href="{{ route('logout') }}"
                    onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                    {{ __('Logout') }}
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>

            </div>
        </div>

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-pink" id="menu-toggle">
                        <i class="bi bi-list"></i>
                    </button>
                </div>
            </nav>

            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>

</body>

</html>