<x-layouts.app title="Categorieën">
    <div class="mx-auto max-w-3xl space-y-8">
        <div class="pop">
            <h1 class="display text-6xl">Categorieën</h1>
            <p class="mt-3 max-w-xl text-lg">Elke taak hoort in één categorie, zoals Werk of Privé. De kleur zie je terug aan de rand van elke taak en in het overzicht.</p>
        </div>

        <x-taxonomy-manager :items="$categories" prefix="categories" bag-prefix="category" new-title="Nieuwe categorie"
                            placeholder="Naam, bijvoorbeeld Opruimen" :square="true"
                            delete-confirm="Deze categorie verwijderen? Taken blijven bestaan, maar zonder categorie." />
    </div>
</x-layouts.app>
