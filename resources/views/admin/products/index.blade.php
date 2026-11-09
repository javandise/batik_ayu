<x-admin.layout heading="Produk" title="Produk — Admin">
    <x-ui.breadcrumb :items="['Admin' => route('admin.dashboard'), 'Produk' => null]" />

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h2 class="font-display text-3xl font-semibold text-soga-dark">Produk</h2>
        <x-ui.button :href="route('admin.products.create')">Tambah produk</x-ui.button>
    </div>
    <form class="mb-5 flex flex-wrap gap-3" method="GET">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau SKU..." class="input-heritage w-64">
        <x-ui.button type="submit">Cari</x-ui.button>
    </form>

    <div class="surface-card overflow-hidden">
        @if($products->isEmpty())
            <x-ui.empty-state title="Belum ada produk" description="Tambahkan produk pertama untuk katalog." />
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-sm">
                    <thead class="bg-parchment text-left text-xs uppercase tracking-wider text-soga-muted">
                        <tr>
                            <th class="px-5 py-3">Nama</th>
                            <th class="px-5 py-3">SKU</th>
                            <th class="px-5 py-3">Harga</th>
                            <th class="px-5 py-3">Stok</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $product)
                        <tr class="border-t border-soga/10">
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.products.show', $product) }}" class="font-semibold text-soga hover:underline">{{ $product->name }}</a>
                                <p class="text-xs text-soga-muted">{{ $product->slug }}</p>
                            </td>
                            <td class="px-5 py-3 text-soga-muted">{{ $product->sku ?? '—' }}</td>
                            <td class="px-5 py-3">Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">{{ $product->stock }}</td>
                            <td class="px-5 py-3">
                                <x-ui.badge :variant="$product->is_active ? 'gold' : 'default'">{{ $product->is_active ? 'aktif' : 'nonaktif' }}</x-ui.badge>
                                @if($product->is_featured)<x-ui.chip class="ml-2">unggulan</x-ui.chip>@endif
                            </td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-2">
                                    <x-ui.button :href="route('admin.products.edit', $product)" variant="secondary" class="!px-3 !py-1.5 text-xs">Ubah</x-ui.button>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" x-data @submit="if (! confirm('Hapus produk ini?')) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.button type="submit" variant="ghost" class="!px-3 !py-1.5 text-xs text-red-700">Hapus</x-ui.button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-soga/10 px-5 py-4">{{ $products->links() }}</div>
        @endif
    </div>
</x-admin.layout>
