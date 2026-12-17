@props(['task', 'labels', 'categories', 'parents', 'action', 'method' => 'POST', 'otherInProgress' => 0])

@php
    $selectedLabels = array_map('intval', (array) old('labels', $task->exists ? $task->labels->pluck('id')->all() : []));
    $statusValue = old('status', $task->status);
    $originalStatus = $task->exists ? $task->status : null;
    $overrideOld = (bool) old('override_limit');
    $max = \App\Models\Task::IN_PROGRESS_MAX;
    $warnAt = \App\Models\Task::IN_PROGRESS_WARN;
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data"
      x-data="{
          selected: @js($selectedLabels),
          status: @js($statusValue),
          original: @js($originalStatus),
          others: {{ (int) $otherInProgress }},
          max: {{ $max }},
          warnAt: {{ $warnAt }},
          override: @js($overrideOld),
          toggle(id) {
              this.selected = this.selected.includes(id) ? this.selected.filter(i => i !== id) : [...this.selected, id];
          },
          get adding() { return this.status === 'in_progress' && this.original !== 'in_progress'; },
          get blocked() { return this.adding && this.others >= this.max && ! this.override; },
          get warn() { return this.adding && ! this.blocked && this.others + 1 > this.warnAt; },
          askOverride() {
              for (let i = 1; i <= 3; i++) {
                  if (! confirm('Je hebt al ' + this.others + ' taken in progress (maximum ' + this.max + '). Zeker dat je doorgaat? Bevestiging ' + i + ' van 3.')) {
                      return;
                  }
              }
              this.override = true;
          },
      }">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <x-notice tone="danger" class="mb-6">
            <p class="font-bold">Dit moet je nog aanpassen:</p>
            <ul class="mt-1 list-inside list-disc text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-notice>
    @endif

    <x-form.section title="De taak">
        <x-form.input name="title" label="Wat moet er gebeuren?" :value="$task->title" :display="true" required maxlength="255" autofocus />
        <x-form.input name="next_step" label="Volgende stap" :value="$task->next_step" maxlength="255" placeholder="De eerstvolgende concrete actie" />

        <div>
            <label for="description" class="field-label">Opmerkingen</label>
            <textarea id="description" name="description" rows="4" class="field">{{ old('description', $task->description) }}</textarea>
        </div>
    </x-form.section>

    <x-form.section title="Planning" hint="Je streefdatum is je eigen, eerdere deadline. De deadline is de echte.">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-form.select name="status" label="Status" :options="\App\Models\Task::STATUSES" :value="$task->status" x-model="status" />
            <x-form.select name="priority" label="Prioriteit" :options="\App\Models\Task::PRIORITIES" :value="$task->priority" />
            <x-form.input type="date" name="target_date" label="Streefdatum" :value="$task->target_date?->format('Y-m-d')" />
            <x-form.input type="date" name="due_date" label="Deadline" :value="$task->due_date?->format('Y-m-d')" />
        </div>

        <x-form.select name="reminder_days" label="E-mailherinnering"
                       :options="[\App\Models\Task::NO_REMINDER => 'Geen herinnering'] + \App\Models\Task::REMINDER_DAYS"
                       :value="$task->reminder_days"
                       :placeholder="'Standaard ('.auth()->user()->reminder_days.' dag(en) vooraf)'" />

        <x-notice tone="danger" x-show="blocked" x-cloak>
            <p>Je hebt al <strong x-text="others"></strong> taken in progress. Het maximum is <strong x-text="max"></strong>. Rond eerst een taak af, kies een andere status, of ga bewust door.</p>
            <button type="button" @click="askOverride()" class="mt-2 font-bold underline">Toch doorgaan (3 keer bevestigen)</button>
        </x-notice>
        <x-notice tone="warn" x-show="warn" x-cloak>
            Let op: je hebt dan <strong x-text="others + 1"></strong> taken in progress. De richtlijn is maximaal <strong x-text="warnAt"></strong>.
        </x-notice>
        <template x-if="override">
            <input type="hidden" name="override_limit" value="1">
        </template>
    </x-form.section>

    <x-form.section title="Indeling">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-form.select name="category_id" label="Categorie" :options="$categories" :value="$task->category_id" placeholder="Geen categorie" />
            <x-form.select name="parent_id" label="Subtaak van" :options="$parents" :value="$task->parent_id" placeholder="Geen, dit is een hoofdtaak" />
        </div>

        <div>
            <span class="field-label">Extra labels</span>

            <div class="flex flex-wrap gap-2">
                @foreach ($labels as $label)
                    <button type="button" @click="toggle({{ $label->id }})" class="chip-btn" :class="selected.includes({{ $label->id }}) ? 'is-on' : 'is-off'">
                        <x-label-badge :label="$label" />
                    </button>
                @endforeach
            </div>

            <template x-for="id in selected" :key="id">
                <input type="hidden" name="labels[]" :value="id">
            </template>

            <div class="mt-4 flex flex-wrap items-center gap-3">
                <label for="new_label" class="text-sm font-semibold">Of maak een nieuw label</label>
                <input id="new_label" name="new_label" type="text" value="{{ old('new_label') }}" maxlength="50" placeholder="Bijvoorbeeld: Bij mama thuis" class="field max-w-64">
                <input name="new_label_color" type="color" value="{{ old('new_label_color', '#2f6be8') }}" aria-label="Kleur van het nieuwe label" class="swatch">
            </div>
        </div>
    </x-form.section>

    <x-form.section title="Bijlagen" hint="Documenten of foto's als context voor deze taak.">
        @if ($task->exists && $task->attachments->isNotEmpty())
            <ul class="panel panel-flat divide-y-2 divide-navy/15">
                @foreach ($task->attachments as $attachment)
                    <li class="flex items-center justify-between gap-3 px-4 py-2.5">
                        <a href="{{ route('attachments.download', $attachment) }}" class="flex min-w-0 items-center gap-2 font-semibold text-signal hover:underline">
                            <x-icon name="paper-clip" />
                            <span class="truncate">{{ $attachment->original_name }}</span>
                            <span class="shrink-0 text-sm font-normal text-navy-soft">{{ $attachment->humanSize() }}</span>
                        </a>
                        {{-- Submits the separate delete form (see edit view); forms can't be nested. --}}
                        <button type="submit" form="delete-attachment-{{ $attachment->id }}" class="icon-btn icon-btn-danger" title="Bijlage verwijderen" aria-label="Bijlage verwijderen"
                                @click="if (! confirm('Deze bijlage verwijderen?')) $event.preventDefault()">
                            <x-icon name="trash" />
                        </button>
                    </li>
                @endforeach
            </ul>
        @endif

        <div>
            <label for="attachments" class="field-label">Bestanden toevoegen</label>
            <input id="attachments" name="attachments[]" type="file" multiple class="field cursor-pointer file:mr-3 file:cursor-pointer file:rounded-full file:border-2 file:border-navy file:bg-sun file:px-3 file:py-1 file:font-bold">
            <p class="mt-1 text-sm text-navy-soft">Maximaal 10 bestanden van elk 10 MB.</p>
        </div>
    </x-form.section>

    <div class="flex flex-wrap items-center gap-3 border-t-[2.5px] border-navy pt-6">
        <x-button ::disabled="blocked">Taak opslaan</x-button>
        <x-button variant="ghost" :href="route('tasks.index')">Annuleren</x-button>
    </div>
</form>
