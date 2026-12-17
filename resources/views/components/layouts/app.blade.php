@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-layouts.head :title="$title" />
</head>
<body class="antialiased">
    <header class="border-b-[2.5px] border-navy pt-5">
        <div class="mx-auto flex max-w-6xl flex-wrap items-end gap-x-8 gap-y-3 px-5 sm:px-8">
            <a href="{{ route('tasks.index') }}" class="wordmark mb-3">{{ config('app.name') }}</a>

            <nav class="-mb-[2.5px] flex flex-wrap items-end gap-1.5" aria-label="Hoofdmenu">
                <x-nav-link :href="route('tasks.index')" :active="request()->routeIs('tasks.*')">Taken</x-nav-link>
                <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">Categorieën</x-nav-link>
                <x-nav-link :href="route('labels.index')" :active="request()->routeIs('labels.*')">Labels</x-nav-link>
                <x-nav-link :href="route('settings.edit')" :active="request()->routeIs('settings.*')">Instellingen</x-nav-link>
            </nav>

            <div class="mb-3 ml-auto flex items-center gap-2">
                <span class="hidden text-sm font-semibold text-navy-soft sm:inline">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-button variant="ghost">Uitloggen</x-button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-5 py-8 sm:px-8 lg:py-12">
        <x-flash />

        {{ $slot }}
    </main>
</body>
</html>
