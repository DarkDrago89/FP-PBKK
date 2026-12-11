@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
<x-page-header title="Keranjang" subtitle="Menu dikelompokkan per restoran. Semua dibayar dalam satu checkout." />

@if ($groups->isEmpty())
    <div class="card"><div class="card-body text-center py-5">
        <i class="bi bi-cart-x fs-1 text-muted d-block mb-2"></i>
        <p class="text-muted">Keranjang Anda masih kosong.</p>
        <a href="{{ route('home') }}" class="btn btn-primary">Cari makanan</a>
    </div></div>
@else
<div class="row g-4">
    <div class="col-lg-8">
        @foreach ($groups as $group)
            <div class="card mb-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <a href="{{ route('restaurants.show', $group->restaurant) }}" class="fw-bold text-reset text-decoration-none">
                        <i class="bi bi-shop text-primary me-1"></i>{{ $group->restaurant->name }}
                    </a>
                    @unless ($group->restaurant->canAcceptOrders())<span class="badge text-bg-secondary">Tutup</span>@endunless
                </div>
                <div class="card-body">
                    @foreach ($group->items as $item)
                        @php($reason = $item->unavailableReason())
                        <div class="menu-row {{ $reason ? 'is-soldout' : '' }}">
                            <div class="d-flex gap-3">
                                <x-thumb :src="$item->menu->photoUrl()" :name="$item->menu->name" icon="egg-fried" size="sm" />
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex justify-content-between gap-2">
                                        <span class="fw-semibold">{{ $item->menu->name }}</span>
                                        <span class="fw-bold text-nowrap">{{ rupiah($item->lineTotal()) }}</span>
                                    </div>
                                    <div class="small text-muted">{{ rupiah($item->menu->price) }} / porsi</div>
                                    @if ($reason)<span class="badge text-bg-danger mt-1">{{ $reason }}: tidak bisa di-checkout</span>@endif
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-2 ms-sm-5 ps-sm-3">
                                <form method="POST" action="{{ route('cart.update', $item) }}" class="d-flex flex-wrap gap-2 flex-grow-1">
                                    @csrf @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="50" class="form-control form-control-sm" style="width: 80px" aria-label="Jumlah">
                                    <input type="text" name="note" value="{{ $item->note }}" maxlength="150" class="form-control form-control-sm flex-grow-1" style="min-width: 140px; width: auto" placeholder="Catatan">
                                    <button class="btn btn-sm btn-outline-secondary">Simpan</button>
                                </form>
                                <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="card-footer bg-white d-flex justify-content-between">
                    <span class="text-muted">Subtotal</span><strong>{{ rupiah($group->subtotal) }}</strong>
                </div>
            </div>
        @endforeach
    </div>
    <div class="col-lg-4">
        <div class="card sticky-summary">
            <div class="card-body">
                <h2 class="h5 fw-bold">Ringkasan</h2>
                @foreach ($groups as $group)
                    <div class="d-flex justify-content-between small mb-1"><span class="text-truncate me-2">{{ $group->restaurant->name }}</span><span>{{ rupiah($group->subtotal) }}</span></div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between fs-5 fw-bold mb-3"><span>Total</span><span>{{ rupiah($total) }}</span></div>
                @if ($canCheckout)
                    <a href="{{ route('checkout.create') }}" class="btn btn-primary w-100">Lanjut ke checkout</a>
                @else
                    <button class="btn btn-primary w-100" disabled>Lanjut ke checkout</button>
                    <div class="small text-danger mt-2">Hapus dulu item yang ditandai merah.</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
@endsection
