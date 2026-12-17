@props(['variant' => 'primary', 'href' => null])

@php
    $classes = 'btn '.match ($variant) {
        'primary' => 'btn-primary',
        'danger' => 'btn-danger',
        'ghost' => 'btn-quiet',
        default => '',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => $classes]) }}>{{ $slot }}</button>
@endif
