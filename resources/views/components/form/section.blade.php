@props(['title', 'hint' => null])

<section {{ $attributes->merge(['class' => 'grid gap-4 border-t-[2.5px] border-navy py-7 first:border-t-0 first:pt-0 md:grid-cols-[11rem_minmax(0,1fr)] md:gap-8']) }}>
    <header>
        <h2 class="display text-3xl">{{ $title }}</h2>
        @if ($hint)
            <p class="mt-2 text-sm text-navy-soft">{{ $hint }}</p>
        @endif
    </header>

    <div class="space-y-5">{{ $slot }}</div>
</section>
