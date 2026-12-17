@props(['items', 'prefix', 'bagPrefix', 'newTitle', 'placeholder', 'deleteConfirm', 'square' => false])

<x-card class="pop">
    <h2 class="display mb-4 text-3xl">{{ $newTitle }}</h2>
    <x-label-form :action="route($prefix.'.store')" bag="create" submit="Toevoegen" :placeholder="$placeholder" />
</x-card>

<x-card :flush="true" class="pop" style="--i: 2">
    @forelse ($items as $item)
        <div x-data="{ editing: {{ $errors->hasBag($bagPrefix.'-'.$item->id) ? 'true' : 'false' }} }" class="border-b-2 border-navy/15 p-4 last:border-b-0">
            <div x-show="! editing" class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <x-label-badge :label="$item" :square="$square" />
                    <span class="text-sm text-navy-soft">{{ $item->tasks_count }} {{ $item->tasks_count === 1 ? 'taak' : 'taken' }}</span>
                </div>

                <div class="flex items-center gap-1">
                    <button type="button" @click="editing = true" class="icon-btn" title="Bewerken" aria-label="Bewerken"><x-icon name="pencil" /></button>

                    <form method="POST" action="{{ route($prefix.'.destroy', $item) }}"
                          @submit="if (! confirm(@js($deleteConfirm))) $event.preventDefault()">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="icon-btn icon-btn-danger" title="Verwijderen" aria-label="Verwijderen"><x-icon name="trash" /></button>
                    </form>
                </div>
            </div>

            <div x-show="editing" x-cloak>
                <x-label-form :action="route($prefix.'.update', $item)" method="PUT" :label="$item" :bag="$bagPrefix.'-'.$item->id" :placeholder="$placeholder">
                    <x-button type="button" variant="ghost" @click="editing = false">Annuleren</x-button>
                </x-label-form>
            </div>
        </div>
    @empty
        <x-empty-state class="m-4">Nog niets aangemaakt. Voeg hierboven je eerste toe.</x-empty-state>
    @endforelse
</x-card>
