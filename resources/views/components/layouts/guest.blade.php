@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-layouts.head :title="$title" />
</head>
<body class="antialiased">
    <div class="grid min-h-screen lg:grid-cols-[1.15fr_1fr]">
        <section class="relative hidden flex-col justify-between overflow-hidden border-r-[2.5px] border-navy bg-sun p-12 lg:flex">
            <span class="wordmark self-start bg-panel">{{ config('app.name') }}</span>

            <div>
                <h2 class="display max-w-[11ch] text-[clamp(4rem,8vw,7.5rem)]">Alles wat nog moet, op één plek.</h2>

                <div class="mt-12 max-w-md space-y-4">
                    <div class="demo demo-run" style="--cat: #2f6be8; --d: 1.1s">
                        <span class="demo-check"></span>
                        <span class="demo-title">Huisverzekering vergelijken</span>
                    </div>
                    <div class="demo demo-run ml-8" style="--cat: #e5322d; --d: 1.9s">
                        <span class="demo-check"></span>
                        <span class="demo-title">Foto's van de schade uploaden</span>
                    </div>
                    <div class="demo" style="--cat: #1e9e72">
                        <span class="demo-check"></span>
                        <span class="demo-title">Tandarts bellen</span>
                    </div>
                </div>
            </div>

            <p class="max-w-sm text-lg font-semibold">Taken met subtaken, deadlines, kleuren en bijlagen. Elke taak een eigen paneel.</p>
        </section>

        <section class="flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-sm">
                <span class="wordmark mb-8 lg:hidden">{{ config('app.name') }}</span>

                <x-flash />

                {{ $slot }}
            </div>
        </section>
    </div>
</body>
</html>
