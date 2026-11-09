<x-admin.layout heading="Dasbor" title="Dasbor — Admin">
    <x-ui.section-heading eyebrow="Ringkasan toko" title="Dasbor" description="Ringkasan aktivitas Batik Ayu Singhasari." />

    @php
        $stats = [
            ['label' => 'Produk', 'value' => $products, 'route' => 'admin.products.index'],
            ['label' => 'Artikel', 'value' => \App\Models\Article::count(), 'route' => 'admin.articles.index'],
            ['label' => 'Pesanan', 'value' => \App\Models\Order::count(), 'route' => 'admin.orders.index'],
            ['label' => 'Reservasi', 'value' => \App\Models\Reservation::count(), 'route' => 'admin.reservations.index'],
            ['label' => 'Newsletter', 'value' => \App\Models\Newsletter::count(), 'route' => 'admin.newsletters.index'],
            ['label' => 'Ulasan', 'value' => \App\Models\Review::count(), 'route' => null],
        ];
    @endphp

    <div class="grid gap-4 lg:grid-cols-3">
        <x-ui.card class="lg:col-span-1">
            <p class="text-xs font-bold uppercase tracking-widest text-soga-muted">Pendapatan</p>
            <p class="mt-2 font-display text-4xl text-soga-dark">Rp{{ number_format($revenue, 0, ',', '.') }}</p>
            <p class="mt-1 text-sm text-soga-muted">Pesanan non-dibatalkan &amp; non-menunggu pembayaran.</p>
        </x-ui.card>
        <x-ui.card class="lg:col-span-2">
            <p class="text-xs font-bold uppercase tracking-widest text-soga-muted">Pesanan per status</p>
            <div class="mt-3 flex flex-wrap gap-2">
                @forelse($statusCounts as $status => $count)
                    <span class="inline-flex items-center gap-1"><x-ui.badge>{{ $status }}</x-ui.badge><span class="font-display text-lg text-soga-dark">{{ $count }}</span></span>
                @empty
                    <p class="text-sm text-soga-muted">Belum ada pesanan.</p>
                @endforelse
            </div>
        </x-ui.card>
    </div>

    <div class="grid gap-4 mt-8 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($stats as $stat)
            <x-ui.card>
                <p class="text-xs font-bold uppercase tracking-widest text-soga-muted">{{ $stat['label'] }}</p>
                <p class="mt-2 font-display text-4xl text-soga-dark">{{ $stat['value'] }}</p>
                @if($stat['route'])
                    <a href="{{ route($stat['route']) }}" class="mt-3 inline-block text-sm text-soga hover:underline">Kelola {{ strtolower($stat['label']) }} &rarr;</a>
                @endif
            </x-ui.card>
        @endforeach
    </div>

    <div class="surface-card mt-8 overflow-hidden">
        <div class="border-b border-soga/10 px-5 py-4"><h2 class="font-display text-xl text-soga-dark">Pesanan terbaru</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[560px] text-sm">
                <thead class="bg-parchment text-left text-xs uppercase tracking-wider text-soga-muted">
                    <tr><th class="px-5 py-3">Nomor</th><th class="px-5 py-3">Pelanggan</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Tanggal</th></tr>
                </thead>
                <tbody>
                @forelse($orders as $order)
                    <tr class="border-t border-soga/10">
                        <td class="px-5 py-3"><a class="text-soga hover:underline" href="{{ route('admin.orders.show', $order) }}">{{ $order->number }}</a></td>
                        <td class="px-5 py-3">{{ $order->customer_name }}</td>
                        <td class="px-5 py-3">Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="px-5 py-3"><x-ui.badge>{{ $order->status }}</x-ui.badge></td>
                        <td class="px-5 py-3">{{ $order->created_at?->translatedFormat('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-soga-muted">Belum ada pesanan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin.layout>
