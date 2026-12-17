@props(['name', 'label', 'options', 'value' => null, 'placeholder' => null])

@php($current = (string) old($name, $value))

<div>
    <label for="{{ $name }}" class="field-label">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'field']) }}>
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $key => $text)
            <option value="{{ $key }}" @selected($current === (string) $key)>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="mt-1 text-sm font-bold text-rocket">{{ $message }}</p>
    @enderror
</div>
