@props(['src' => null, 'name' => '', 'icon' => 'shop', 'size' => 'md'])
@php($hue = crc32($name) % 360)
@if ($src)
    <img src="{{ $src }}" alt="{{ $name }}" {{ $attributes->merge(['class' => 'thumb thumb-'.$size]) }} loading="lazy">
@else
    <div {{ $attributes->merge(['class' => 'thumb thumb-'.$size.' thumb-placeholder']) }}
         style="--hue: {{ $hue }}" role="img" aria-label="{{ $name }}">
        <i class="bi bi-{{ $icon }}"></i>
    </div>
@endif
