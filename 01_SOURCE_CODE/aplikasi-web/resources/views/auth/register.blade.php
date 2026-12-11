@extends('layouts.app')
@section('title', 'Daftar pembeli')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 fw-bold mb-1">Daftar sebagai pembeli</h1>
                <p class="text-muted mb-4">Pesan dari banyak restoran dalam satu checkout.</p>
                <form method="POST" action="{{ route('register') }}" novalidate>
                    @csrf
                    @include('auth._account-fields')
                    <button class="btn btn-primary w-100 mt-4">Daftar</button>
                </form>
                <p class="small text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
