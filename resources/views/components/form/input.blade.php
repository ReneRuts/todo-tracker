@props(['name', 'label', 'type' => 'text', 'value' => null, 'display' => false])

<div>
    <label for="{{ $name }}" class="field-label">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
           @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
           {{ $attributes->merge(['class' => 'field'.($display ? ' field-title' : '')]) }}>
    @error($name)
        <p class="mt-1 text-sm font-bold text-rocket">{{ $message }}</p>
    @enderror
</div>
