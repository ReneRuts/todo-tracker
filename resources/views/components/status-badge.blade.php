@props(['status'])

{{-- "Niet gestart" is the default and stays quiet. --}}
@if ($status !== 'todo')
    @php
        $style = ['in_progress' => 'sticker-progress', 'on_hold' => 'sticker-hold', 'done' => 'sticker-done'][$status] ?? '';
    @endphp
    <span {{ $attributes->merge(['class' => 'sticker '.$style]) }} title="Status">{{ \App\Models\Task::STATUSES[$status] ?? $status }}</span>
@endif
