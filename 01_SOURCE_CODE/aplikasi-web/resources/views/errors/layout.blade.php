@extends('layouts.app')
@section('title', $code.' · '.$heading)

@section('content')
<div class="row justify-content-center py-4 py-lg-5">
    <div class="col-md-8 col-lg-6 text-center">
        <div class="panel p-4 p-md-5">
            <span class="perk-icon mx-auto mb-3" style="width:72px;height:72px"><i class="bi bi-{{ $icon }} fs-2" aria-hidden="true"></i></span>
            <div class="eyebrow mb-2">Kesalahan {{ $code }}</div>
            <h1 class="h2 mb-2">{{ $heading }}</h1>
            <p class="text-muted mb-4">{{ $message }}</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="{{ auth()->check() ? auth()->user()->homeRoute() : route('home') }}" class="btn btn-primary"><i class="bi bi-house" aria-hidden="true"></i> Kembali ke beranda</a>
                <a href="javascript:history.back()" class="btn btn-light">Halaman sebelumnya</a>
            </div>
        </div>
    </div>
</div>
@endsection
