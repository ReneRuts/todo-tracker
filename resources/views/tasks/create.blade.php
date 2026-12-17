<x-layouts.app :title="$task->parent_id ? 'Nieuwe subtaak' : 'Nieuwe taak'">
    <div class="mx-auto max-w-3xl">
        <h1 class="display pop mb-6 text-6xl">{{ $task->parent_id ? 'Nieuwe subtaak' : 'Nieuwe taak' }}</h1>

        <x-card class="pop" style="--i: 2">
            <x-task-form :task="$task" :labels="$labels" :categories="$categories" :parents="$parents" :other-in-progress="$otherInProgress" :action="route('tasks.store')" />
        </x-card>
    </div>
</x-layouts.app>
