@props(['task', 'byParent' => null, 'depth' => 0, 'showParent' => false, 'index' => 0])

@php
    $children = $byParent ? $byParent->get($task->id, collect()) : collect();
    $done = $task->status === 'done';
    $subtaskCount = $children->isNotEmpty() ? $children->count() : ($task->children_count ?? 0);

    // Deadline in words: "morgen", "2 dagen te laat".
    $days = $task->due_date ? (int) today()->diffInDays($task->due_date, false) : null;
    $overdue = ! $done && $days !== null && $days < 0;
    $dueSoon = ! $done && $days !== null && $days >= 0 && $days <= 3;
    $relative = match (true) {
        $days === null => null,
        $days === 0 => 'vandaag',
        $days === 1 => 'morgen',
        $days > 1 => 'over '.$days.' dagen',
        $days === -1 => '1 dag te laat',
        default => abs($days).' dagen te laat',
    };
    $fmt = fn ($date) => $date->copy()->locale('nl')->isoFormat($date->year === now()->year ? 'D MMM' : 'D MMM YYYY');

    $flipClass = $done ? 'is-undoing' : 'is-doing';
@endphp

<div x-data="{ open: true, flipping: false }" class="pop" style="--i: {{ min($index, 14) }}">
    <article class="task {{ $depth ? 'task-sub' : '' }} {{ $done ? 'is-done' : '' }}"
             style="--cat: {{ $task->category?->color ?? '#8da0bd' }}"
             :class="flipping ? '{{ $flipClass }}' : ''">
        {{-- Check off or undo; the panel animates first, then the form is sent --}}
        <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="shrink-0 pt-0.5"
              @submit.prevent="flipping = true; setTimeout(() => $el.submit(), 320)">
            @csrf
            @method('PATCH')
            <button type="submit" class="check"
                    title="{{ $done ? 'Markeer opnieuw als open' : 'Afvinken' }}"
                    aria-label="{{ $done ? 'Markeer opnieuw als open' : 'Afvinken' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.5 12.75l6 6 9-13.5" pathLength="24" /></svg>
            </button>
        </form>

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-start justify-between gap-x-3 gap-y-1">
                <a href="{{ route('tasks.edit', $task) }}" class="task-title display break-words text-[1.5rem] leading-[1.05]">{{ $task->title }}</a>

                <span class="flex flex-wrap items-center gap-1.5 pt-1">
                    <x-status-badge :status="$task->status" />
                    <x-priority-badge :priority="$task->priority" />
                </span>
            </div>

            @if ($task->next_step && ! $done)
                <p class="mt-1.5 flex items-start gap-2 text-[0.9375rem] font-medium">
                    <x-icon name="arrow-right" class="mt-1 h-4 w-4 shrink-0 text-signal" />
                    <span>{{ $task->next_step }}</span>
                </p>
            @endif

            <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-sm text-navy-soft">
                @if ($task->due_date)
                    <span class="inline-flex items-center gap-1.5 font-semibold {{ $overdue ? 'text-rocket' : ($dueSoon ? 'text-tangerine' : '') }}" title="Deadline">
                        <x-icon name="calendar" class="h-4 w-4" />
                        {{ $fmt($task->due_date) }}@if (! $done), {{ $relative }}@endif
                    </span>
                @endif

                @if ($task->target_date && ! $done)
                    <span class="inline-flex items-center gap-1.5" title="Streefdatum, je eigen eerdere deadline">
                        <x-icon name="clock" class="h-4 w-4" /> Streef {{ $fmt($task->target_date) }}
                    </span>
                @endif

                @if ($subtaskCount)
                    <span>
                        @if ($children->isNotEmpty())
                            {{ $children->where('status', 'done')->count() }} van {{ $subtaskCount }} subtaken klaar
                        @else
                            {{ $subtaskCount }} {{ $subtaskCount === 1 ? 'subtaak' : 'subtaken' }}
                        @endif
                    </span>
                @endif

                @if ($task->attachments_count)
                    <span class="inline-flex items-center gap-1" title="Bijlagen">
                        <x-icon name="paper-clip" class="h-4 w-4" /> {{ $task->attachments_count }}
                    </span>
                @endif

                @if ($showParent && $task->parent)
                    <span>Subtaak van <a href="{{ route('tasks.edit', $task->parent) }}" class="font-semibold text-signal underline">{{ $task->parent->title }}</a></span>
                @endif
            </div>

            @if ($task->category || $task->labels->isNotEmpty())
                <div class="mt-2.5 flex flex-wrap items-center gap-1.5">
                    @if ($task->category)
                        <x-label-badge :label="$task->category" :square="true" />
                    @endif
                    @foreach ($task->labels as $label)
                        <x-label-badge :label="$label" />
                    @endforeach
                </div>
            @endif
        </div>

        <div class="flex shrink-0 flex-col items-center gap-0.5 sm:flex-row sm:items-start">
            @if ($children->isNotEmpty())
                <button type="button" @click="open = ! open" class="icon-btn" title="Subtaken in- of uitklappen" aria-label="Subtaken in- of uitklappen">
                    <span class="inline-block transition-transform" :class="open ? '' : '-rotate-90'"><x-icon name="chevron-down" /></span>
                </button>
            @endif

            <a href="{{ route('tasks.create', ['parent' => $task->id]) }}" class="icon-btn" title="Subtaak toevoegen" aria-label="Subtaak toevoegen"><x-icon name="plus" /></a>
            <a href="{{ route('tasks.edit', $task) }}" class="icon-btn" title="Bewerken" aria-label="Bewerken"><x-icon name="pencil" /></a>

            <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                  @submit="if (! confirm('Deze taak en al zijn subtaken verwijderen?')) $event.preventDefault()">
                @csrf
                @method('DELETE')
                <button type="submit" class="icon-btn icon-btn-danger" title="Verwijderen" aria-label="Verwijderen"><x-icon name="trash" /></button>
            </form>
        </div>
    </article>

    @if ($children->isNotEmpty())
        <div x-show="open" x-transition.opacity class="children">
            @foreach ($children as $child)
                <x-task-item :task="$child" :by-parent="$byParent" :depth="$depth + 1" :index="$index + $loop->iteration" />
            @endforeach
        </div>
    @endif
</div>
