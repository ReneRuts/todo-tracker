@props(['label', 'square' => false])

@php
    // Dark or light text, depending on how bright the colour is.
    [$r, $g, $b] = array_map('hexdec', str_split(ltrim($label->color, '#'), 2));
    $fg = ((0.299 * $r + 0.587 * $g + 0.114 * $b) / 255) > 0.6 ? '#14233b' : '#fdfeff';
@endphp

<span {{ $attributes->merge(['class' => 'tag '.($square ? 'tag-tab' : 'tag-hl')]) }} style="--c: {{ $label->color }}; --fg: {{ $fg }}">{{ $label->name }}{{ $slot }}</span>
