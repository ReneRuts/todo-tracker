@props(['title' => null])

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#d3e7f4">
<title>{{ $title ? $title.' | ' : '' }}{{ config('app.name') }}</title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' fill='%23ffc72c'/%3E%3Crect x='1.5' y='1.5' width='29' height='29' fill='none' stroke='%2314233b' stroke-width='3'/%3E%3Cpath d='M8 17l5 5 11-12' stroke='%2314233b' stroke-width='4' fill='none'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anybody:wdth,wght@50..150,100..900&family=Schibsted+Grotesk:wght@400..800&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
