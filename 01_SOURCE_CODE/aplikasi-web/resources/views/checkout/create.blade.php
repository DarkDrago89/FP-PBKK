@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<x-page-header title="Checkout" subtitle="Pilih dine-in atau takeaway untuk setiap restoran." />

<form method="POST" action="{{ route('checkout.store') }}" novalidate>
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            @foreach ($groups as $restaurantId => $group)
                @php($type = old("orders.$restaurantId.order_type", 'dine_in'))
                <div class="card mb-3 order-type-card" data-group>
                    <div class="card-header bg-white fw-bold"><i class="bi bi-shop text-primary me-1"></i>{{ $group->restaurant->name }}</div>
                    <div class="card-body">
                        <ul class="list-unstyled small mb-3">
                            @foreach ($group->items as $item)
                                <li class="d-flex justify-content-between">
                                    <span>{{ $item->quantity }}× {{ $item->menu->name }} @if($item->note)<em class="text-muted">— {{ $item->note }}</em>@endif</span>
                                    <span>{{ rupiah($item->lineTotal()) }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="row g-3 align-items-start">
                            <div class="col-sm-7">
                                <div class="btn-group w-100" role="group" aria-label="Tipe pesanan">
                                    <input type="radio" class="btn-check" name="orders[{{ $restaurantId }}][order_type]" id="dine-{{ $restaurantId }}" value="dine_in" @checked($type === 'dine_in') data-type>
                                    <label class="btn btn-outline-primary" for="dine-{{ $restaurantId }}"><i class="bi bi-cup-hot"></i> Dine-in</label>
                                    <input type="radio" class="btn-check" name="orders[{{ $restaurantId }}][order_type]" id="take-{{ $restaurantId }}" value="takeaway" @checked($type === 'takeaway') data-type>
                                    <label class="btn btn-outline-primary" for="take-{{ $restaurantId }}"><i class="bi bi-bag"></i> Takeaway</label>
                                </div>
                            </div>
                            <div class="col-sm-5" data-table @if($type !== 'dine_in') hidden @endif>
                                <input type="text" name="orders[{{ $restaurantId }}][table_number]" value="{{ old("orders.$restaurantId.table_number") }}"
                                       class="form-control @error("orders.$restaurantId.table_number") is-invalid @enderror" placeholder="Nomor meja" maxlength="10" aria-label="Nomor meja">
                                @error("orders.$restaurantId.table_number")<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between"><span class="text-muted">Subtotal</span><strong>{{ rupiah($group->subtotal) }}</strong></div>
                </div>
            @endforeach
        </div>
        <div class="col-lg-4">
            <div class="card sticky-summary">
                <div class="card-body">
                    <h2 class="h5 fw-bold">Total bayar</h2>
                    <div class="display-6 fw-bold text-primary mb-2">{{ rupiah($total) }}</div>
                    <p class="small text-muted">Satu pembayaran untuk {{ $groups->count() }} restoran. Batas waktu bayar {{ config('services.midtrans.expiry_minutes') }} menit.</p>
                    <button class="btn btn-primary w-100 btn-lg"><i class="bi bi-credit-card"></i> Buat pesanan &amp; bayar</button>
                    <a href="{{ route('cart.index') }}" class="btn btn-link w-100 mt-1">Kembali ke keranjang</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-group]').forEach(group => {
        const table = group.querySelector('[data-table]');
        group.querySelectorAll('[data-type]').forEach(radio => radio.addEventListener('change', () => {
            table.hidden = radio.value !== 'dine_in';
        }));
    });
</script>
@endpush
