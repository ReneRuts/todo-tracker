@props(['name', 'items', 'active' => [], 'square' => false])

<div {{ $attributes->merge(['class' => 'flex flex-wrap gap-2']) }}>
    @foreach ($items as $item)
        <label class="cursor-pointer">
            <input type="checkbox" name="{{ $name }}[]" value="{{ $item->id }}" class="chip-input sr-only" @checked(in_array($item->id, $active))>
            <x-label-badge :label="$item" :square="$square"><span class="tag-count">{{ $item->open_tasks_count }}</span></x-label-badge>
        </label>
    @endforeach
</div>
