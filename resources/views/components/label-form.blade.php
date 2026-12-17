@props(['action', 'method' => 'POST', 'label' => null, 'bag' => 'default', 'submit' => 'Opslaan', 'placeholder' => 'Naam'])

@php
    $hasErrors = $errors->getBag($bag)->any();
    $nameValue = $hasErrors ? old('name') : $label?->name;
    $colorValue = ($hasErrors ? old('color') : null) ?? $label?->color ?? '#2f6be8';
    $uid = $label?->id ?? 'new';
@endphp

<form method="POST" action="{{ $action }}" {{ $attributes->merge(['class' => 'flex flex-wrap items-start gap-3']) }}>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="min-w-48 flex-1">
        <label for="label-name-{{ $uid }}" class="sr-only">Naam</label>
        <input id="label-name-{{ $uid }}" name="name" type="text" value="{{ $nameValue }}" placeholder="{{ $placeholder }}" required maxlength="50" class="field">
        @error('name', $bag)
            <p class="mt-1 text-sm font-bold text-rocket">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="label-color-{{ $uid }}" class="sr-only">Kleur</label>
        <input id="label-color-{{ $uid }}" name="color" type="color" value="{{ $colorValue }}" class="swatch">
    </div>

    <x-button>{{ $submit }}</x-button>

    {{ $slot }}
</form>
