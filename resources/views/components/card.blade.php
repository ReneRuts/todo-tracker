@props(['flush' => false, 'compact' => false])

<div {{ $attributes->merge(['class' => 'panel '.($flush ? '' : ($compact ? 'p-4' : 'p-6'))]) }}>
    {{ $slot }}
</div>
