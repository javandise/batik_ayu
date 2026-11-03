<header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-soga/10 bg-mori/95 backdrop-blur" {{ $attributes }}>
    <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 lg:px-8">
        <a href="{{ url('/') }}" class="font-display text-xl font-semibold text-soga-dark">Batik Ayu <span class="text-emas">Singhasari</span></a>
        <nav class="hidden items-center gap-7 text-sm font-medium md:flex">
            <a href="{{ url('/') }}" class="hover:text-emas">Beranda</a><a href="{{ url('/katalog') }}" class="hover:text-emas">Katalog</a><a href="{{ url('/artikel') }}" class="hover:text-emas">Cerita Batik</a><a href="{{ url('/tentang-kami') }}" class="hover:text-emas">Tentang Kami</a>
        </nav>
        <div class="hidden items-center gap-4 text-sm md:flex"><a href="{{ url('/keranjang') }}" class="hover:text-emas">Keranjang</a><a href="{{ url('/akun') }}" class="hover:text-emas">Akun</a></div>
        <button type="button" class="rounded p-2 md:hidden" @click="open = !open" :aria-expanded="open" aria-label="Buka menu"><span class="text-xl">☰</span></button>
    </div>
    <nav x-cloak x-show="open" x-transition class="border-t border-soga/10 px-5 py-4 md:hidden"><div class="flex flex-col gap-4 text-sm"><a href="{{ url('/') }}" @click="open=false">Beranda</a><a href="{{ url('/katalog') }}" @click="open=false">Katalog</a><a href="{{ url('/artikel') }}" @click="open=false">Cerita Batik</a><a href="{{ url('/tentang-kami') }}" @click="open=false">Tentang Kami</a><a href="{{ url('/keranjang') }}" @click="open=false">Keranjang</a></div></nav>
</header>
