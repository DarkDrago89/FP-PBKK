<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') · @endif{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body class="d-flex flex-column min-vh-100">
@php($user = auth()->user())
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-2">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ $user ? $user->homeRoute() : route('home') }}">
            <span class="brand-mark"><i class="bi bi-basket2-fill"></i></span>{{ config('app.name') }}
        </a>

        <div class="d-flex align-items-center gap-2 order-lg-last">
            @auth
                @if($user->isPembeli())
                    <a href="{{ route('cart.index') }}" class="btn btn-icon position-relative" aria-label="Keranjang">
                        <i class="bi bi-cart3"></i>
                        @if($cartCount)<span class="badge rounded-pill bg-primary count-badge">{{ $cartCount }}</span>@endif
                    </a>
                @endif
                <div class="dropdown">
                    <button class="btn btn-icon position-relative" data-bs-toggle="dropdown" aria-label="Notifikasi" id="bellButton">
                        <i class="bi bi-bell"></i>
                        <span class="badge rounded-pill bg-danger count-badge {{ $unreadCount ? '' : 'd-none' }}" id="bellCount">{{ $unreadCount }}</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow-sm p-0 notif-menu">
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                            <strong>Notifikasi</strong>
                            <a href="{{ route('notifications.index') }}" class="small">Lihat semua</a>
                        </div>
                        <div id="bellList" class="notif-list"><div class="text-muted small p-3">Memuat…</div></div>
                        <div class="border-top px-3 py-2 d-none" id="pushPrompt">
                            <button type="button" class="btn btn-sm btn-outline-primary w-100" id="enablePush">
                                <i class="bi bi-phone-vibrate"></i> Aktifkan notifikasi browser
                            </button>
                        </div>
                    </div>
                </div>
            @endauth
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto ms-lg-3">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Restoran</a></li>
                @endguest
                @auth
                    @if($user->isPembeli())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home', 'restaurants.*') ? 'active' : '' }}" href="{{ route('home') }}">Restoran</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('orders.*', 'transactions.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">Pesanan Saya</a></li>
                    @elseif($user->isPenjual())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}" href="{{ route('seller.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('seller.orders.*') ? 'active' : '' }}" href="{{ route('seller.orders.index') }}">Pesanan Masuk</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('seller.menus.*') ? 'active' : '' }}" href="{{ route('seller.menus.index') }}">Menu</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('seller.reports.*') ? 'active' : '' }}" href="{{ route('seller.reports.index') }}">Laporan</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('seller.restaurant.*') ? 'active' : '' }}" href="{{ route('seller.restaurant.edit') }}">Restoran</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.restaurants.*') ? 'active' : '' }}" href="{{ route('admin.restaurants.index') }}">Restoran</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Pengguna</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">Kategori</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}" href="{{ route('admin.transactions.index') }}">Transaksi</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">Laporan</a></li>
                    @endif
                @endauth
            </ul>
            <div class="d-flex gap-2 mt-2 mt-lg-0 me-lg-2">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                @else
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                            <span class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            <span class="text-truncate" style="max-width: 140px">{{ $user->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text small text-muted">{{ $user->role->label() }} · {{ $user->email }}</span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-1"></i> Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1 py-4">
    <div class="container">
        @include('partials.flash')
        @yield('content')
    </div>
</main>

<footer class="border-top bg-white py-3 small text-muted">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; {{ date('Y') }} {{ config('app.name') }} — Final Project Web Framework</span>
        <span>Pembayaran simulasi dengan Midtrans Sandbox</span>
    </div>
</footer>

<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastStack"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@auth
    <script>
        window.App = {
            pollUrl: @json(route('notifications.poll')),
            userId: {{ $user->id }},
            appName: @json(config('app.name')),
        };
    </script>
@endauth
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
