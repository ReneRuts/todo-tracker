@if (session('status'))
    <x-notice tone="ok" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4500)" x-transition.opacity
              class="mb-6 flex items-center justify-between gap-4">
        <span>{{ session('status') }}</span>
        <button type="button" @click="show = false" class="text-sm font-bold underline">Sluiten</button>
    </x-notice>
@endif
