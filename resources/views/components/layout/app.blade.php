<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name', 'Batik Ayu Singhasari') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-mori text-soga-ink">
    <x-layout.header />
    <main>{{ $slot }}</main>
    <x-layout.footer />
    <x-ui.toast-host />
    @stack('scripts')
</body>
</html>
