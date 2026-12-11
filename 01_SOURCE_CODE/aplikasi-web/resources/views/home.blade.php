@extends('layouts.app')
@section('title', 'Pesan makanan dari banyak restoran')

@section('content')
<section class="hero mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <h1 class="display-6 fw-bold mb-2">Pesan dari beberapa restoran, bayar sekali.</h1>
            <p class="text-secondary mb-4">Pilih nasi di satu stan dan minuman di stan lain tanpa antre dua kali. Dine-in atau takeaway, statusnya langsung muncul di HP-mu.</p>
            <form action="{{ route('home') }}" method="GET" class="d-flex gap-2" role="search">
                <div class="input-group input-group-lg">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" value="{{ $q }}" class="form-control border-start-0" placeholder="Cari menu atau restoran, mis. nasi goreng">
                    @if ($categoryId)<input type="hidden" name="category" value="{{ $categoryId }}">@endif
                </div>
                <button class="btn btn-primary btn-lg px-4">Cari</button>
            </form>
        </div>
        <div class="col-lg-5 d-none d-lg-block text-center">
            <i class="bi bi-cup-hot-fill" style="font-size: 7rem; color: #e8590c; opacity: .85"></i>
        </div>
    </div>
</section>

<div class="category-chips mb-4">
    <a href="{{ route('home', array_filter(['q' => $q])) }}" class="btn btn-sm {{ $categoryId ? 'btn-outline-secondary' : 'btn-primary' }}">Semua</a>
    @foreach ($categories as $category)
        <a href="{{ route('home', array_filter(['q' => $q, 'category' => $category->id])) }}"
           class="btn btn-sm {{ $categoryId === $category->id ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $category->name }}</a>
    @endforeach
</div>

@if ($searching)
    <h2 class="h5 fw-bold mb-3">Menu yang cocok <span class="text-muted fw-normal">({{ $menus->count() }})</span></h2>
    @if ($menus->isEmpty())
        <p class="text-muted">Tidak ada menu yang cocok dengan pencarian ini.</p>
    @else
        <div class="row g-3 mb-5">
            @foreach ($menus as $menu)
                <div class="col-12 col-md-6 col-xl-4">
                    <a href="{{ route('restaurants.show', $menu->restaurant) }}#menu-{{ $menu->id }}" class="card h-100 text-reset text-decoration-none resto-card">
                        <div class="card-body d-flex gap-3">
                            <x-thumb :src="$menu->photoUrl()" :name="$menu->name" icon="egg-fried" />
                            <div class="min-w-0">
                                <div class="fw-semibold text-truncate">{{ $menu->name }}</div>
                                <div class="small text-muted text-truncate">{{ $menu->restaurant->name }}</div>
                                <div class="fw-bold text-primary">{{ rupiah($menu->price) }}</div>
                                @unless ($menu->is_available)<span class="badge text-bg-secondary">Habis</span>@endunless
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
@endif

<h2 class="h5 fw-bold mb-3">{{ $searching ? 'Restoran yang cocok' : 'Semua restoran' }}</h2>
@if ($restaurants->isEmpty())
    <div class="text-center text-muted py-5">
        <i class="bi bi-shop fs-1 d-block mb-2"></i>Belum ada restoran yang cocok.
    </div>
@else
    <div class="row g-3">
        @foreach ($restaurants as $restaurant)
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <a href="{{ route('restaurants.show', $restaurant) }}" class="card h-100 text-reset text-decoration-none resto-card {{ $restaurant->is_open ? '' : 'is-closed' }}">
                    <x-thumb :src="$restaurant->logoUrl()" :name="$restaurant->name" size="lg" />
                    <div class="card-body">
                        <div class="d-flex justify-content-between gap-2 mb-1">
                            <h3 class="h6 fw-bold mb-0 text-truncate">{{ $restaurant->name }}</h3>
                            <x-stars :value="$restaurant->reviews_avg_rating" class="small" />
                        </div>
                        <div class="small text-muted mb-2 text-truncate"><i class="bi bi-geo-alt"></i> {{ $restaurant->address }}</div>
                        <div class="d-flex justify-content-between align-items-center small">
                            <span class="text-muted"><i class="bi bi-clock"></i> {{ $restaurant->hours() }}</span>
                            <span class="badge rounded-pill {{ $restaurant->is_open ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $restaurant->is_open ? 'Buka' : 'Tutup' }}</span>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    <div class="mt-4">{{ $restaurants->links() }}</div>
@endif
@endsection
