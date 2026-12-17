<x-mail.layout title="Je weekoverzicht">
    <p style="margin:0;font-size:14px;">Hallo {{ $user->name }}, de week zit erop. Dit is je overzicht.</p>

    <x-mail.task-list heading="Afgerond deze week" :tasks="$done" color="#1e9e72" empty="Deze week heb je geen taken afgerond." />
    <x-mail.task-list heading="Deadlines volgende week" :tasks="$upcoming" color="#2f6be8" empty="Volgende week staan er geen deadlines gepland." />
</x-mail.layout>
