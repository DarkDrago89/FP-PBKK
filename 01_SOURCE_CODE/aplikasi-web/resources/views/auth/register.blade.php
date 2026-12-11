@extends('layouts.app')
@section('title', 'Daftar pembeli')

@section('content')
<x-auth-shell>
                <h1 class="h2 mb-1">Daftar sebagai pembeli</h1>
                <p class="text-muted mb-4">Pesan dari banyak restoran dalam satu checkout.</p>
                <form method="POST" action="{{ route('register') }}" novalidate>
                    @csrf
                    @include('auth._account-fields')
                    <button class="btn btn-primary w-100 mt-4">Daftar</button>
                </form>
                <p class="small text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
            </x-auth-shell>
@endsection
