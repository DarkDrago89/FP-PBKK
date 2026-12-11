@extends('layouts.app')
@section('title', $order->number())

@section('content')
@php
    $steps = [
        ['menunggu_pembayaran', 'Bayar', 'wallet2'],
        ['menunggu_konfirmasi', 'Konfirmasi', 'hourglass-split'],
        ['diproses', 'Diproses', 'fire'],
        ['siap', 'Siap', 'bell'],
        ['selesai', 'Selesai', 'check-lg'],
    ];
    $current = array_search($order->status->value, array_column($steps, 0));
@endphp
<a href="{{ route('orders.index') }}" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Pesanan saya</a>

<div class="row g-4 mt-1">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-4">
                    <div>
                        <h1 class="h4 fw-bold mb-0">{{ $order->restaurant->name }}</h1>
                        <div class="text-muted small">{{ $order->number() }} · {{ $order->created_at->translatedFormat('d M Y, H:i') }}</div>
                    </div>
                    <span id="orderStatus" data-url="{{ route('orders.status', $order) }}"><x-status-badge :status="$order->status" class="fs-6" /></span>
                </div>

                @if ($order->status->value === 'dibatalkan')
                    <div class="alert alert-danger mb-0"><i class="bi bi-x-circle me-1"></i>Pesanan dibatalkan. {{ $order->cancel_reason }}</div>
                @else
                    <ol class="timeline">
                        @foreach ($steps as $i => [$value, $label, $icon])
                            <li class="{{ $current !== false && $i <= $current ? 'done' : '' }}"><span class="dot"><i class="bi bi-{{ $icon }}"></i></span>{{ $label }}</li>
                        @endforeach
                    </ol>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h2 class="h6 fw-bold">Detail pesanan</h2>
                <p class="small mb-3">
                    <span class="badge text-bg-light border">{{ $order->order_type->label() }}</span>
                    @if ($order->table_number)<span class="badge text-bg-light border">Meja {{ $order->table_number }}</span>@endif
                </p>
                @foreach ($order->items as $item)
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <div>
                            <div>{{ $item->quantity }}× {{ $item->menu_name }}</div>
                            @if ($item->note)<div class="small text-muted">Catatan: {{ $item->note }}</div>@endif
                        </div>
                        <div>{{ rupiah($item->lineTotal()) }}</div>
                    </div>
                @endforeach
                <div class="d-flex justify-content-between pt-3 fw-bold"><span>Subtotal</span><span>{{ rupiah($order->subtotal) }}</span></div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        @if ($order->review)
            <div class="card">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Ulasan Anda</h2>
                    <div class="text-warning fs-5">@for ($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $order->review->rating ? '-fill' : '' }}"></i>@endfor</div>
                    @if ($order->review->comment)<p class="mb-0 mt-2">{{ $order->review->comment }}</p>@endif
                </div>
            </div>
        @elseif ($order->status->value === 'selesai')
            <div class="card border-primary">
                <div class="card-body">
                    <h2 class="h6 fw-bold">Beri rating</h2>
                    <form method="POST" action="{{ route('reviews.store', $order) }}" novalidate>
                        @csrf
                        <div class="rating-input mb-2">
                            @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" @checked(old('rating') == $i)>
                                <label for="star{{ $i }}" title="{{ $i }} bintang"><i class="bi bi-star-fill"></i></label>
                            @endfor
                        </div>
                        @error('rating')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                        <textarea name="comment" rows="3" maxlength="500" class="form-control mb-2 @error('comment') is-invalid @enderror" placeholder="Ceritakan pengalamanmu (opsional)">{{ old('comment') }}</textarea>
                        <button class="btn btn-primary w-100">Kirim ulasan</button>
                    </form>
                </div>
            </div>
        @else
            <div class="card"><div class="card-body small text-muted">
                <i class="bi bi-info-circle"></i> Halaman ini memperbarui status otomatis. Anda juga akan mendapat pop-up saat status berubah.
            </div></div>
        @endif
        <a href="{{ route('transactions.show', $order->transaction) }}" class="btn btn-link w-100 mt-2">Lihat transaksi {{ $order->transaction->code }}</a>
    </div>
</div>
@endsection

@push('scripts')
@if ($order->status->isActive())
<script>
    // Saat ada notifikasi baru, muat ulang halaman jika status pesanan ini berubah (FR-25).
    const holder = document.getElementById('orderStatus');
    const initial = @json($order->status->value);
    document.addEventListener('notifications:new', async () => {
        const res = await fetch(holder.dataset.url, { headers: { Accept: 'application/json' } });
        if (res.ok && (await res.json()).status !== initial) location.reload();
    });
</script>
@endif
@endpush
