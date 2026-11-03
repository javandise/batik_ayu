<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin — Batik Ayu Singhasari' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-mori text-soga-ink">
<div class="flex min-h-screen">
    <aside class="hidden w-64 shrink-0 bg-soga-dark p-5 text-mori lg:block">
        <a href="{{ route('admin.dashboard') }}" class="font-display text-2xl">Batik Ayu</a>
        <nav class="mt-8 grid gap-1 text-sm">
            @foreach (['dashboard' => 'Dasbor', 'products.index' => 'Produk', 'categories.index' => 'Kategori', 'articles.index' => 'Artikel', 'orders.index' => 'Pesanan', 'reservations.index' => 'Reservasi', 'newsletters.index' => 'Newsletter', 'reviews.index' => 'Ulasan'] as $route => $label)
                <a class="rounded px-3 py-2 hover:bg-soga" href="{{ route('admin.'.$route) }}">{{ $label }}</a>
            @endforeach
        </nav>
    </aside>
    <div class="min-w-0 flex-1">
        <header class="flex items-center justify-between border-b border-soga/10 bg-parchment px-5 py-4">
            <h1 class="font-display text-2xl text-soga-dark">{{ $heading ?? 'Administrasi' }}</h1>
            <form method="POST" action="{{ route('auth.logout') }}">
                @csrf
                <button class="text-sm text-soga hover:underline">Keluar</button>
            </form>
        </header>
        <main class="mx-auto max-w-7xl p-5">
            @if (session('success'))
                <div class="mb-5 rounded border border-olive-wilis/30 bg-olive-wilis/10 p-4 text-olive-wilis">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded border border-red-300 bg-red-50 p-4 text-red-700">
                    <p class="font-semibold">Periksa isian berikut:</p>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>
</div>
<x-ui.toast-host />
</body>
</html>
