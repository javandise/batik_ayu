<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $products = Product::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('name', 'like', "%{$q}%")
                ->orWhere('sku', 'like', "%{$q}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', ['products' => $products, 'q' => $q]);
    }

    public function create(): View
    {
        return view('admin.products.create');
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $categories = $data['category_ids'] ?? [];
        unset($data['category_ids']);
        $data['images'] = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($data['images'] ?? '')))));
        $product = Product::create($data);
        $product->categories()->sync($categories);

        return to_route('admin.products.index')->with('success', 'Produk berhasil dibuat.');
    }

    public function show(Product $product): View
    {
        return view('admin.products.show', ['product' => $product]);
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', ['product' => $product]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $categories = $data['category_ids'] ?? null;
        unset($data['category_ids']);
        if (array_key_exists('images', $data)) {
            $data['images'] = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $data['images']))));
        }
        $product->update($data);
        if ($categories !== null) {
            $product->categories()->sync($categories);
        }

        return to_route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return to_route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
    public function storeVariant(Request $request, Product $product): RedirectResponse
    {
        $product->variants()->create($this->variantData($request));
        return back()->with('success', 'Varian dibuat.');
    }

    public function updateVariant(Request $request, \App\Models\ProductVariant $variant): RedirectResponse
    {
        $variant->update($this->variantData($request));
        return back()->with('success', 'Varian diperbarui.');
    }

    public function destroyVariant(\App\Models\ProductVariant $variant): RedirectResponse
    {
        $variant->delete();
        return back()->with('success', 'Varian dihapus.');
    }

    private function variantData(Request $request): array
    {
        $data = $request->validate(['type' => 'required|in:ukuran,bahan,kemasan', 'label' => 'required|string|max:120', 'price_delta' => 'required|integer', 'stock' => 'nullable|integer|min:0', 'measurements' => 'nullable|json', 'sort' => 'nullable|integer|min:0', 'is_active' => 'nullable|boolean']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort'] = (int) ($data['sort'] ?? 0);
        return $data;
    }

}
