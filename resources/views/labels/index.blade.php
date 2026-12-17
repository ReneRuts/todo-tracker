<x-layouts.app title="Labels">
    <div class="mx-auto max-w-3xl space-y-8">
        <div class="pop">
            <h1 class="display text-6xl">Labels</h1>
            <p class="mt-3 max-w-xl text-lg">Extra stickers met een eigen kleur, bijvoorbeeld "Financieel" of "Bij mama thuis". Een taak kan er meerdere hebben en je kan erop filteren.</p>
        </div>

        <x-taxonomy-manager :items="$labels" prefix="labels" bag-prefix="label" new-title="Nieuw label"
                            placeholder="Naam, bijvoorbeeld Bij mama thuis"
                            delete-confirm="Dit label verwijderen? Het wordt van alle taken gehaald." />
    </div>
</x-layouts.app>
