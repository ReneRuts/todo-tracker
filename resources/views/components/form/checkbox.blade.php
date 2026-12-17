@props(['name', 'label', 'checked' => false])

@php
    $isChecked = count(old()) ? (bool) old($name) : (bool) $checked;
@endphp

<label class="flex cursor-pointer items-center gap-3 font-semibold">
    <input type="checkbox" name="{{ $name }}" value="1" @checked($isChecked) {{ $attributes->merge(['class' => 'cbx']) }}>
    <span>{{ $label }}</span>
</label>
