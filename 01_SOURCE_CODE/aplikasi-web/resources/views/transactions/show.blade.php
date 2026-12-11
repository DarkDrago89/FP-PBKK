@extends('layouts.app')
@section('title', 'Pembayaran '.$transaction->code)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                    <div>
                        <div class="small text-muted">Kode transaksi</div>
                        <div class="fw-bold">{{ $transaction->code }}</div>
                    </div>
                    <x-status-badge :status="$transaction->payment_status" class="align-self-start fs-6" />
                </div>

                <div class="text-center py-3">
                    <div class="text-muted">Total pembayaran</div>
                    <div class="display-6 fw-bold">{{ rupiah($transaction->total_amount) }}</div>
                </div>

                @if ($transaction->isPending())
                    <p class="text-center text-muted mb-3">
                        Bayar sebelum <strong>{{ $transaction->expired_at->translatedFormat('H:i') }}</strong>
                        (<span id="countdown" data-deadline="{{ $transaction->expired_at->toIso8601String() }}">--:--</span> lagi)
                    </p>
                    @if ($snapError)
                        <div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-1"></i>{{ $snapError }}</div>
                    @else
                        <button id="payButton" class="btn btn-primary btn-lg w-100 mb-2"><i class="bi bi-qr-code-scan"></i> Bayar sekarang</button>
                    @endif
                    <form method="POST" action="{{ route('transactions.check', $transaction) }}" id="checkForm">
                        @csrf
                        <button class="btn btn-outline-secondary w-100"><i class="bi bi-arrow-repeat"></i> Cek status pembayaran</button>
                    </form>
                    <p class="small text-muted text-center mt-2 mb-0">Mode Sandbox: gunakan simulator Midtrans, tidak ada uang sungguhan yang berpindah.</p>
                @elseif ($transaction->payment_status->value === 'paid')
                    <div class="alert alert-success text-center mb-0">
                        <i class="bi bi-check-circle-fill"></i> Pembayaran berhasil{{ $transaction->payment_method ? ' via '.str_replace('_', ' ', $transaction->payment_method) : '' }}. Pesanan diteruskan ke restoran.
                    </div>
                @else
                    <div class="alert alert-danger text-center mb-0"><i class="bi bi-x-circle-fill"></i> Pembayaran gagal atau kedaluwarsa. Semua pesanan dibatalkan.</div>
                @endif
            </div>
        </div>

        <h2 class="h5 fw-bold mb-3">Pesanan dalam transaksi ini</h2>
        @foreach ($transaction->orders as $order)
            <a href="{{ route('orders.show', $order) }}" class="card mb-2 text-reset text-decoration-none resto-card">
                <div class="card-body d-flex justify-content-between align-items-center gap-2">
                    <div class="min-w-0">
                        <div class="fw-semibold">{{ $order->restaurant->name }}</div>
                        <div class="small text-muted">{{ $order->number() }} · {{ $order->order_type->label() }}{{ $order->table_number ? ' meja '.$order->table_number : '' }} · {{ $order->items->sum('quantity') }} item</div>
                    </div>
                    <div class="text-end">
                        <x-status-badge :status="$order->status" />
                        <div class="fw-bold">{{ rupiah($order->subtotal) }}</div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
@if ($transaction->isPending() && ! $snapError)
    <script src="{{ $midtrans->snapJsUrl() }}" data-client-key="{{ $midtrans->clientKey() }}"></script>
    <script>
        const checkForm = document.getElementById('checkForm');
        document.getElementById('payButton').addEventListener('click', () => {
            window.snap.pay(@json($transaction->snap_token), {
                // Setelah bayar di simulator, langsung tarik status dari API Midtrans (cadangan bila webhook tidak sampai ke localhost).
                onSuccess: () => checkForm.submit(),
                onPending: () => checkForm.submit(),
                onError: () => checkForm.submit(),
            });
        });
    </script>
@endif
<script>
    const cd = document.getElementById('countdown');
    if (cd) {
        const deadline = new Date(cd.dataset.deadline).getTime();
        const tick = () => {
            const left = Math.max(0, Math.floor((deadline - Date.now()) / 1000));
            cd.textContent = String(Math.floor(left / 60)).padStart(2, '0') + ':' + String(left % 60).padStart(2, '0');
            if (left === 0) { clearInterval(timer); setTimeout(() => location.reload(), 1500); }
        };
        const timer = setInterval(tick, 1000);
        tick();
    }
</script>
@endpush
