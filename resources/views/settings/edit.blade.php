<x-layouts.app title="Instellingen">
    <div class="mx-auto max-w-3xl space-y-8">
        <h1 class="display pop text-6xl">Instellingen</h1>

        <x-card class="pop" style="--i: 2">
            <form method="POST" action="{{ route('settings.update') }}">
                @csrf
                @method('PUT')

                <x-form.section title="Herinneringen" hint="Een mail wanneer een deadline dichtbij komt, samen met je taken die te laat zijn.">
                    <x-form.checkbox name="reminders_enabled" label="Stuur me herinneringen" :checked="$user->reminders_enabled" />
                    <x-form.select name="reminder_days" label="Standaard herinneren" :options="\App\Models\Task::REMINDER_DAYS" :value="$user->reminder_days" />
                    <p class="text-sm text-navy-soft">Per taak kan je dit aanpassen. Mails worden overdag verstuurd, vanaf 08:00.</p>
                </x-form.section>

                <x-form.section title="Weekoverzicht" hint="Elke zondag om 17:00. Een week loopt van maandag 00:00 tot zondag 23:59.">
                    <x-form.checkbox name="weekly_overview" label="Stuur me elke week een overzicht" :checked="$user->weekly_overview" />
                    <p class="text-sm text-navy-soft">Met de taken die je die week afrondde en de deadlines van de week erna.</p>
                </x-form.section>

                <div class="border-t-[2.5px] border-navy pt-6">
                    <x-button>Instellingen opslaan</x-button>
                </div>
            </form>
        </x-card>

        <x-card class="pop" style="--i: 3">
            <h2 class="display text-3xl">Testmail</h2>
            <p class="mt-2">Controleer of mailen werkt. De mail gaat naar {{ $user->email }}.</p>

            @error('mail')
                <x-notice tone="danger" class="mt-4">{{ $message }}</x-notice>
            @enderror

            <form method="POST" action="{{ route('settings.test-mail') }}" class="mt-4">
                @csrf
                <x-button variant="secondary">Testmail versturen</x-button>
            </form>
        </x-card>
    </div>
</x-layouts.app>
