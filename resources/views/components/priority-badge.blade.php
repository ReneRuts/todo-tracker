@props(['priority'])

{{-- Normal priority is the default and stays quiet; only the exceptions get a sticker. --}}
@if ($priority !== 2)
    @php
        $style = [1 => 'sticker-low', 3 => 'sticker-high', 4 => 'sticker-urgent'][$priority] ?? '';
    @endphp
    <span {{ $attributes->merge(['class' => 'sticker '.$style]) }} title="Prioriteit">{{ \App\Models\Task::PRIORITIES[$priority] ?? '' }}</span>
@endif
