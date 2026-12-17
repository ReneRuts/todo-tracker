<x-layouts.guest title="Account aanmaken">
    <h1 class="display pop mb-6 text-6xl">Account aanmaken</h1>

    <x-card class="pop" style="--i: 2">
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <x-form.input name="name" label="Naam" required autofocus autocomplete="name" />
            <x-form.input name="email" label="E-mailadres" type="email" required autocomplete="username" />
            <x-form.input name="password" label="Wachtwoord (minstens 8 tekens)" type="password" required autocomplete="new-password" />
            <x-form.input name="password_confirmation" label="Wachtwoord nogmaals" type="password" required autocomplete="new-password" />

            <x-button class="w-full">Account aanmaken</x-button>
        </form>
    </x-card>

    <p class="mt-6 font-semibold">Al een account? <a href="{{ route('login') }}" class="text-signal underline">Inloggen</a></p>
</x-layouts.guest>
