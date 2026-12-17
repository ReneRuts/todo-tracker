<x-mail.layout title="Deze taken vragen je aandacht">
    <p style="margin:0;font-size:14px;">Hallo {{ $user->name }}, dit komt eraan of is al voorbij.</p>

    <x-mail.task-list heading="Binnenkort" :tasks="$due" color="#f08a24" />
    <x-mail.task-list heading="Verlopen" :tasks="$overdue" color="#e5322d" />
</x-mail.layout>
