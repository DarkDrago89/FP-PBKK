@extends('layouts.app')
@section('title', $restaurant->name)

@section('content')
@php($canOrder = $restaurant->canAcceptOrders())
<a href="{{ route('home') }}" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Semua restoran</a>

<div class="card my-3">
    <div class="card-body d-flex flex-column flex-md-row gap-3 align-items-md-center">
        <x-thumb :src="$restaurant->logoUrl()" :name="$restaurant->name" size="xl" />
        <div class="flex-grow-1">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h1 class="h3 fw-bold mb-0">{{ $restaurant->name }}</h1>
                <span class="badge rounded-pill {{ $restaurant->is_open ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $restaurant->is_open ? 'Buka' : 'Tutup' }}</span>
            </div>
            <p class="text-muted mb-2">{{ $restaurant->description }}</p>
            <div class="d-flex flex-wrap gap-3 small">
                <x-stars :value="$restaurant->reviews_avg_rating" :count="$restaurant->reviews_count" />
                <span><i class="bi bi-clock"></i> {{ $restaurant->hours() }}</span>
                <span><i class="bi bi-geo-alt"></i> {{ $restaurant->address }}</span>
            </div>
        </div>
    </div>
</div>

@unless ($canOrder)
    <div class="alert alert-secondary"><i class="bi bi-moon-stars me-1"></i> Restoran sedang tutup. Menu tetap bisa dilihat, tapi belum bisa dipesan.</div>
@endunless

<div class="row g-4">
    <div class="col-lg-8">
        @forelse ($menus as $category => $items)
            <div class="card mb-3">
                <div class="card-body">
                    <h2 class="h5 fw-bold mb-1">{{ $category }}</h2>
                    @foreach ($items as $menu)
                        <div class="menu-row d-flex gap-3 {{ $menu->is_available ? '' : 'is-soldout' }}" id="menu-{{ $menu->id }}">
                            <x-thumb :src="$menu->photoUrl()" :name="$menu->name" icon="egg-fried" />
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold">{{ $menu->name }}</div>
                                <div class="small text-muted">{{ $menu->description }}</div>
                                <div class="fw-bold mt-1">{{ rupiah($menu->price) }}</div>
                            </div>
                            <div class="text-end flex-shrink-0">
                                @if (! $menu->is_available)
                                    <span class="badge text-bg-secondary">Habis</span>
                                @elseif (! $canOrder)
                                    <button class="btn btn-sm btn-outline-secondary" disabled>Tutup</button>
                                @elseguest
                                    {{-- FR-08: tamu diarahkan ke login lalu kembali ke menu ini --}}
                                    <a href="{{ route('login', ['redirect' => route('restaurants.show', $restaurant).'#menu-'.$menu->id]) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-plus-lg"></i> Tambah
                                    </a>
                                @elseif (auth()->user()->isPembeli())
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#add-{{ $menu->id }}">
                                        <i class="bi bi-plus-lg"></i> Tambah
                                    </button>
                                @endif
                            </div>
                        </div>
                        @auth
                            @if (auth()->user()->isPembeli() && $menu->is_available && $canOrder)
                                <form method="POST" action="{{ route('cart.store') }}" class="collapse pb-3" id="add-{{ $menu->id }}">
                                    @csrf
                                    <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-4 col-sm-3">
                                            <input type="number" name="quantity" value="1" min="1" max="50" class="form-control form-control-sm" aria-label="Jumlah">
                                        </div>
                                        <div class="col">
                                            <input type="text" name="note" maxlength="150" class="form-control form-control-sm" placeholder="Catatan, mis. tidak pedas">
                                        </div>
                                        <div class="col-12 col-sm-auto">
                                            <button class="btn btn-sm btn-primary w-100"><i class="bi bi-cart-plus"></i> Masukkan</button>
                                        </div>
                                    </div>
                                </form>
                            @endif
                        @endauth
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-muted">Restoran ini belum memiliki menu.</p>
        @endforelse
    </div>

    <div class="col-lg-4">
        <div class="card sticky-summary">
            <div class="card-body">
                <h2 class="h5 fw-bold mb-3">Ulasan pembeli</h2>
                @forelse ($reviews as $review)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between">
                            <strong class="small">{{ $review->user->name }}</strong>
                            <span class="small text-warning">
                                @for ($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>@endfor
                            </span>
                        </div>
                        @if ($review->comment)<div class="small mt-1">{{ $review->comment }}</div>@endif
                        <div class="small text-muted">{{ $review->created_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <p class="small text-muted mb-0">Belum ada ulasan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
