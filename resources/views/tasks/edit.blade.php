<x-layouts.app title="Taak bewerken">
    <div class="mx-auto max-w-3xl">
        <h1 class="display pop mb-6 text-6xl">Taak bewerken</h1>

        <x-card class="pop" style="--i: 2">
            <x-task-form :task="$task" :labels="$labels" :categories="$categories" :parents="$parents" :other-in-progress="$otherInProgress" :action="route('tasks.update', $task)" method="PUT" />
        </x-card>

        <section class="mt-10">
            <div class="mb-4 flex items-center justify-between gap-4">
                <h2 class="display text-4xl">Subtaken</h2>
                <x-button variant="secondary" :href="route('tasks.create', ['parent' => $task->id])"><x-icon name="plus" /> Subtaak toevoegen</x-button>
            </div>

            <div class="space-y-4">
                @forelse ($subtasks as $subtask)
                    <x-task-item :task="$subtask" :by-parent="$byParent" :depth="1" />
                @empty
                    <x-empty-state>Nog geen subtaken. Splits een grote taak op in kleine stappen.</x-empty-state>
                @endforelse
            </div>
        </section>

        <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="mt-10 flex justify-end"
              x-data @submit="if (! confirm('Deze taak en al zijn subtaken verwijderen?')) $event.preventDefault()">
            @csrf
            @method('DELETE')
            <x-button variant="danger"><x-icon name="trash" /> Taak verwijderen</x-button>
        </form>
    </div>

    {{-- One form per attachment, outside the task form (forms can't be nested). --}}
    @foreach ($task->attachments as $attachment)
        <form id="delete-attachment-{{ $attachment->id }}" method="POST" action="{{ route('attachments.destroy', $attachment) }}">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
</x-layouts.app>
