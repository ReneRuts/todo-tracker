@php
    $statusOptions = ['open' => 'Alle openstaande'] + \App\Models\Task::STATUSES;
    $dueOptions = ['overdue' => 'Te laat', 'week' => 'Komende 7 dagen', 'none' => 'Zonder deadline'];
    $activeLabels = array_map('intval', (array) request('labels', []));
    $activeCategories = array_map('intval', (array) request('categories', []));
    $openByCategory = $categories->where('open_tasks_count', '>', 0);
    $openTotal = $openByCategory->sum('open_tasks_count');
    $warnAt = \App\Models\Task::IN_PROGRESS_WARN;

    // The overview is one sentence instead of a row of numbers.
    $plural = fn (int $n, string $one, string $many) => $n.' '.($n === 1 ? $one : $many);
    $sentence = $stats['open'] === 0
        ? 'Niets open. Tijd voor iets anders.'
        : 'Je hebt '.$plural($stats['open'], 'open taak', 'open taken').'.';
    if ($stats['overdue'] > 0) {
        $sentence .= ' '.($stats['overdue'] === 1 ? '1 is' : $stats['overdue'].' zijn').' te laat.';
    }
    if ($stats['week'] > 0) {
        $sentence .= ' '.$plural($stats['week'], 'deadline', 'deadlines').' binnen een week.';
    }
    if ($stats['in_progress'] > $warnAt) {
        $sentence .= ' Je werkt aan '.$stats['in_progress'].' dingen tegelijk. Rond er eerst een paar af.';
    }
    $bubbleTone = $stats['in_progress'] > $warnAt ? 'bubble-warn' : ($stats['overdue'] > 0 ? 'bubble-alert' : '');
@endphp

<x-layouts.app title="Taken">
    <div class="mb-12 flex flex-wrap items-end justify-between gap-x-8 gap-y-6">
        <div class="max-w-2xl">
            <p class="bubble pop {{ $bubbleTone }}">{{ $sentence }}</p>
            <h1 class="display pop mt-8 text-[clamp(3.25rem,9vw,6.5rem)] first-letter:uppercase" style="--i: 2">{{ now()->locale('nl')->translatedFormat('l j F') }}</h1>
        </div>

        <x-button :href="route('tasks.create')" class="pop" style="--i: 3"><x-icon name="plus" /> Nieuwe taak</x-button>
    </div>

    @if ($openTotal > 0)
        <section class="pop mb-10" style="--i: 3" aria-label="Open taken per categorie">
            <div class="flex h-7 overflow-hidden rounded-full border-[2.5px] border-navy bg-panel">
                @foreach ($openByCategory as $category)
                    <div title="{{ $category->name }}: {{ $category->open_tasks_count }}"
                         class="border-r-[2.5px] border-navy last:border-r-0"
                         style="width: {{ $category->open_tasks_count / $openTotal * 100 }}%; background-color: {{ $category->color }}"></div>
                @endforeach
            </div>
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach ($openByCategory as $category)
                    <x-label-badge :label="$category" :square="true"><span class="tag-count">{{ $category->open_tasks_count }}</span></x-label-badge>
                @endforeach
            </div>
        </section>
    @endif

    <div class="grid gap-10 lg:grid-cols-[16rem_minmax(0,1fr)]">
        {{-- Filters --}}
        <aside class="lg:sticky lg:top-6 lg:self-start" x-data="{ open: window.matchMedia('(min-width: 1024px)').matches }">
            <div class="flex items-center justify-between">
                <h2 class="display text-3xl">Filter</h2>
                <button type="button" @click="open = ! open" class="btn btn-quiet lg:hidden" x-text="open ? 'Verberg' : 'Toon'"></button>
            </div>

            <form method="GET" action="{{ route('tasks.index') }}" class="mt-4 space-y-5" x-show="open" x-data @change="$el.submit()">
                <x-form.input name="q" label="Zoeken" :value="request('q')" placeholder="Taak, stap of opmerking" />
                <x-form.select name="status" label="Status" :options="$statusOptions" :value="request('status')" placeholder="Alle" />
                <x-form.select name="priority" label="Prioriteit" :options="\App\Models\Task::PRIORITIES" :value="request('priority')" placeholder="Alle" />
                <x-form.select name="due" label="Deadline" :options="$dueOptions" :value="request('due')" placeholder="Alle" />

                <div>
                    <span class="field-label">Categorieën</span>
                    <x-filter-chips name="categories" :items="$categories" :active="$activeCategories" :square="true" />
                    <a href="{{ route('categories.index') }}" class="mt-2 inline-block text-sm font-semibold text-signal underline">Categorieën beheren</a>
                </div>

                <div>
                    <span class="field-label">Extra labels</span>
                    <x-filter-chips name="labels" :items="$labels" :active="$activeLabels" />
                    <a href="{{ route('labels.index') }}" class="mt-2 inline-block text-sm font-semibold text-signal underline">Labels beheren</a>
                </div>

                <noscript><x-button class="w-full">Filteren</x-button></noscript>
            </form>

            @if ($filtering)
                <x-button variant="secondary" :href="route('tasks.index')" class="mt-5 w-full">Filters wissen</x-button>
            @endif
        </aside>

        {{-- Task panels --}}
        <section class="space-y-4">
            @if ($filtering)
                <p class="font-semibold text-navy-soft">{{ $tasks->count() }} {{ $tasks->count() === 1 ? 'taak gevonden' : 'taken gevonden' }}</p>

                @forelse ($tasks as $task)
                    <x-task-item :task="$task" :show-parent="true" :index="$loop->index" />
                @empty
                    <x-empty-state>Geen taken met deze filters. Wis een filter om meer te zien.</x-empty-state>
                @endforelse
            @else
                @forelse ($roots as $task)
                    <x-task-item :task="$task" :by-parent="$byParent" :index="$loop->index + 3" />
                @empty
                    <x-empty-state>Nog geen taken. Maak je eerste taak aan.</x-empty-state>
                @endforelse
            @endif
        </section>
    </div>
</x-layouts.app>
