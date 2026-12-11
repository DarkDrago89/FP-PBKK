@props(['value' => 0, 'count' => null])
<span {{ $attributes->merge(['class' => 'stars text-nowrap']) }}>
    <i class="bi bi-star-fill text-warning"></i>
    <strong>{{ $value ? number_format($value, 1, ',', '.') : '–' }}</strong>
    @if (! is_null($count))<span class="text-muted">({{ $count }})</span>@endif
</span>
