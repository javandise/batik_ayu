<x-admin.layout heading="Tambah produk" title="Tambah produk — Admin">
    <x-ui.breadcrumb :items="['Admin' => route('admin.dashboard'), 'Produk' => route('admin.products.index'), 'Tambah' => null]" />

    <h2 class="mb-6 font-display text-3xl font-semibold text-soga-dark">Tambah produk</h2>

    <form method="POST" action="{{ route('admin.products.store') }}" class="surface-card p-6">
        @csrf
        @include('admin.products._form')
        <div class="mt-6 flex gap-3">
            <x-ui.button type="submit">Simpan</x-ui.button>
            <x-ui.button :href="route('admin.products.index')" variant="secondary">Batal</x-ui.button>
        </div>
    </form>
</x-admin.layout>
