<x-layouts.guest title="Inloggen">
    <h1 class="display pop mb-6 text-6xl">Inloggen</h1>

    <x-card class="pop" style="--i: 2">
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <x-form.input name="email" label="E-mailadres" type="email" required autofocus autocomplete="username" />
            <x-form.input name="password" label="Wachtwoord" type="password" required autocomplete="current-password" />
            <x-form.checkbox name="remember" label="Blijf ingelogd" />

            <x-button class="w-full">Inloggen</x-button>
        </form>
    </x-card>

    <p class="mt-6 font-semibold">Nog geen account? <a href="{{ route('register') }}" class="text-signal underline">Maak er een aan</a></p>
</x-layouts.guest>
