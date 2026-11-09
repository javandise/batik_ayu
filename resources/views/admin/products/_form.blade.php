@php
    $product = $product ?? null;
    $selectedCategories = old('category_ids', $product?->categories->pluck('id')->all() ?? []);
    $processes = ['tulis_alus' => 'Tulis halus', 'cap_tembaga' => 'Cap tembaga', 'pewarna_alami' => 'Pewarna alami'];
    $allCategories = \App\Models\Category::query()->orderBy('type')->orderBy('sort')->get();
@endphp

<div class="grid gap-5 lg:grid-cols-2">
    <div class="space-y-5">
        <x-ui.input label="Nama produk" name="name" :value="old('name', $product?->name)" required />
        <x-ui.input label="Slug" name="slug" :value="old('slug', $product?->slug)" required />
        <x-ui.input label="SKU" name="sku" :value="old('sku', $product?->sku)" />
        <x-ui.input label="Subjudul / koleksi" name="subtitle" :value="old('subtitle', $product?->subtitle)" />
        <x-ui.input label="Harga (Rp)" name="price" type="number" :value="old('price', $product?->price)" required />
        <x-ui.input label="Harga pembanding (Rp)" name="compare_price" type="number" :value="old('compare_price', $product?->compare_price)" />
        <x-ui.input label="Stok" name="stock" type="number" :value="old('stock', $product?->stock ?? 0)" required />
        <x-ui.input label="Berat (gram)" name="weight_grams" type="number" :value="old('weight_grams', $product?->weight_grams)" />
    </div>

    <div class="space-y-5">
        <x-ui.select label="Proses" name="process" :options="$processes" :value="old('process', $product?->process)" required />
        <x-ui.input label="Bahan" name="fabric" :value="old('fabric', $product?->fabric)" />
        <x-ui.textarea label="URL gambar (satu per baris)" name="images" rows="3">{{ old('images', $product?->images ? implode(PHP_EOL, (array) $product->images) : '') }}</x-ui.textarea>
        <div class="space-y-3">
            <p class="text-sm font-semibold text-soga">Kategori</p>
            @forelse($allCategories as $category)
                <x-ui.checkbox name="category_ids[]" :value="$category->id" :checked="in_array($category->id, $selectedCategories, true)" :label="$category->name.' ('.$category->type.')'" />
            @empty
                <p class="text-sm text-soga-muted">Belum ada kategori.</p>
            @endforelse
        </div>
        <div class="flex flex-wrap gap-6">
            <div>
                <input type="hidden" name="is_active" value="0">
                <x-ui.checkbox label="Aktif" name="is_active" value="1" :checked="(bool) old('is_active', $product?->is_active ?? true)" />
            </div>
            <div>
                <input type="hidden" name="is_featured" value="0">
                <x-ui.checkbox label="Unggulan" name="is_featured" value="1" :checked="(bool) old('is_featured', $product?->is_featured ?? false)" />
            </div>
        </div>
    </div>
</div>

<div class="mt-5 grid gap-5">
    <x-ui.textarea label="Deskripsi" name="description" rows="4">{{ old('description', $product?->description) }}</x-ui.textarea>
    <x-ui.textarea label="Kisah / filosofi" name="story" rows="5">{{ old('story', $product?->story) }}</x-ui.textarea>
</div>
