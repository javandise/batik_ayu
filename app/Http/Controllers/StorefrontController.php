<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CartRequest;
use App\Http\Requests\CheckoutRequest;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

final class StorefrontController extends Controller
{
    private const CART_KEY = 'cart';

    public function home(): View
    {
        $featured = Product::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderByDesc('sold_count')
            ->limit(8)
            ->get();

        $latest = Product::query()
            ->where('is_active', true)
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        return view('storefront.home', [
            'featured' => $featured,
            'latest' => $latest,
            'cartCount' => $this->cartCount(),
            'wishlistCount' => count(session('wishlist', [])),
        ]);
    }

    public function catalog(Request $request): View
    {
        $filters = ['q' => $request->string('q')->toString(), 'sort' => $request->string('sort')->toString(), 'category' => array_map('intval', (array) $request->input('category', [])), 'process' => $request->string('process')->toString(), 'max_price' => $request->filled('max_price') ? (int) $request->input('max_price') : null];
        $products = Product::query()->where('is_active', true)
            ->when($filters['q'] !== '', fn ($q) => $q->where('name', 'like', '%'.$filters['q'].'%'))
            ->when($filters['category'] !== [], fn ($q) => $q->whereHas('categories', fn ($c) => $c->whereIn('categories.id', $filters['category'])))
            ->when($filters['process'] !== '', fn ($q) => $q->where('process', $filters['process']))
            ->when($filters['max_price'] !== null, fn ($q) => $q->where('price', '<=', $filters['max_price']))
            ->when($filters['sort'] === 'harga_asc', fn ($q) => $q->orderBy('price'))
            ->when($filters['sort'] === 'harga_desc', fn ($q) => $q->orderByDesc('price'))
            ->when($filters['sort'] === 'terbaru', fn ($q) => $q->orderByDesc('created_at'))
            ->when($filters['sort'] !== 'harga_asc' && $filters['sort'] !== 'harga_desc' && $filters['sort'] !== 'terbaru', fn ($q) => $q->orderByDesc('sold_count'))
            ->paginate(12)->withQueryString();
        $categories = Category::query()->where('is_active', true)->orderBy('type')->orderBy('sort')->get()->groupBy('type');
        return view('storefront.catalog', ['products' => $products, 'categories' => $categories, 'filters' => $filters, 'cartCount' => $this->cartCount(), 'wishlistCount' => count(session('wishlist', []))]);
    }

    public function product(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $related = Product::query()
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where('process', $product->process)
            ->limit(4)
            ->get();

        return view('storefront.product', [
            'product' => $product,
            'related' => $related,
            'cartCount' => $this->cartCount(),
        ]);
    }

    public function cart(): View
    {
        return view('storefront.cart', [
            'items' => $this->cartItems(),
            'subtotal' => $this->cartSubtotal(),
            'cartCount' => $this->cartCount(),
        ]);
    }

    public function add(CartRequest $request): RedirectResponse
    {
        $cart = session()->get(self::CART_KEY, []);
        $id = (int) $request->integer('product_id');
        $qty = (int) $request->integer('quantity');

        $current = isset($cart[$id]) ? (int) $cart[$id]['quantity'] : 0;
        $cart[$id] = [
            'quantity' => min($current + $qty, 99),
            'variant' => $request->input('variant'),
        ];

        session()->put(self::CART_KEY, $cart);

        return back()->with('status', 'Produk masuk keranjang.');
    }

    public function update(CartRequest $request): RedirectResponse
    {
        $cart = session()->get(self::CART_KEY, []);
        $id = (int) $request->integer('product_id');
        $qty = (int) $request->integer('quantity');

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $qty;
            $cart[$id]['variant'] = $request->input('variant', $cart[$id]['variant'] ?? null);
            session()->put(self::CART_KEY, $cart);
        }

        return back()->with('status', 'Keranjang diperbarui.');
    }

    public function remove(Request $request): RedirectResponse
    {
        $cart = session()->get(self::CART_KEY, []);
        unset($cart[(int) $request->input('product_id')]);
        session()->put(self::CART_KEY, $cart);

        return back()->with('status', 'Item dihapus.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget(self::CART_KEY);

        return back()->with('status', 'Keranjang dikosongkan.');
    }

    public function checkout(CheckoutRequest $request): RedirectResponse
    {
        $items = $this->cartItems();

        if ($items->isEmpty()) {
            return back()->with('status', 'Keranjang kosong.');
        }

        $order = DB::transaction(function () use ($request, $items): Order {
            $subtotal = $items->sum(fn ($item) => $item['subtotal']);

            $order = Order::create([
                'user_id' => $request->user()?->id,
                'number' => $this->generateOrderNumber(),
                'customer_name' => $request->string('customer_name')->toString(),
                'email' => $request->string('email')->toString(),
                'phone' => $request->input('phone'),
                'shipping_address' => $request->string('shipping_address')->toString(),
                'shipping_city' => $request->string('shipping_city')->toString(),
                'shipping_postal_code' => $request->string('shipping_postal_code')->toString(),
                'courier' => $request->input('courier'),
                'shipping_cost' => (int) $request->integer('shipping_cost'),
                'subtotal' => $subtotal,
                'total' => $subtotal + (int) $request->integer('shipping_cost'),
                'status' => 'menunggu_pembayaran',
                'notes' => $request->input('notes'),
            ]);

            foreach ($items as $item) {
                $locked = Product::query()->whereKey($item['product']->id)->lockForUpdate()->first();
                if ($locked === null || $locked->stock < $item['quantity']) {
                    throw ValidationException::withMessages(['cart' => 'Stok tidak cukup untuk '.$item['product']->name.'.']);
                }
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'variant' => $item['variant'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['product']->price,
                    'subtotal' => $item['subtotal'],
                ]);
                $locked->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        session()->forget(self::CART_KEY);

        return redirect()
            ->route('storefront.order', ['number' => $order->number])
            ->with('status', 'Pesanan dibuat.');
    }

    public function order(string $number): View
    {
        $order = Order::query()
            ->with('items')
            ->where('number', $number)
            ->firstOrFail();

        return view('storefront.order', [
            'order' => $order,
            'timeline' => $this->orderTimeline($order),
            'cartCount' => $this->cartCount(),
        ]);
    }

    /**
     * @return array<int, array{label:string, description:string, at:string|null, done:bool}>
     */
    private function orderTimeline(Order $order): array
    {
        $steps = [
            'menunggu_pembayaran' => ['Pesanan diterima', 'Menunggu konfirmasi pembayaran dari pelanggan.'],
            'dibayar' => ['Pembayaran terverifikasi', 'Dana diterima, karya masuk antre kurasi.'],
            'diproses' => ['Nyungging & njaplak', 'Malam memetakan pola, siang memindahkan malam ke mori.'],
            'dikirim' => ['Dikirim kurir', 'Wastra dibungkus kayu jati dan diserahkan ke kurir.'],
            'selesai' => ['Pesanan selesai', 'Karya diterima pelanggan.'],
            'dibatalkan' => ['Pesanan dibatalkan', 'Pesanan dibatalkan sebelum pengiriman.'],
        ];
        $flow = ['menunggu_pembayaran', 'dibayar', 'diproses', 'dikirim', 'selesai'];
        $reached = $order->status === 'dibatalkan' ? ['dibatalkan'] : array_slice($flow, 0, max(1, array_search($order->status, $flow, true) + 1));
        $at = ['dibayar' => $order->paid_at, 'dikirim' => $order->shipped_at];

        return array_map(fn (string $key): array => [
            'label' => $steps[$key][0],
            'description' => $steps[$key][1],
            'at' => isset($at[$key]) && $at[$key] !== null ? $at[$key]->translatedFormat('d F Y, H:i') : null,
            'done' => in_array($key, $reached, true),
        ], array_keys($steps));
    }

    public function track(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'number' => ['required', 'string', 'max:64'],
            'email' => ['required', 'email'],
        ]);

        $order = Order::query()
            ->with('items')
            ->where('number', $data['number'])
            ->where('email', $data['email'])
            ->first();

        if ($order === null) {
            return back()->withErrors(['number' => 'Pesanan tidak ditemukan.']);
        }

        return view('storefront.order', [
            'order' => $order,
            'cartCount' => $this->cartCount(),
        ]);
    }

    private function cartItems(): \Illuminate\Support\Collection
    {
        $cart = session()->get(self::CART_KEY, []);

        if (! is_array($cart) || $cart === []) {
            return collect();
        }

        $ids = array_map('intval', array_keys($cart));

        return Product::query()
            ->where('is_active', true)
            ->whereIn('id', $ids)
            ->get()
            ->map(function (Product $product) use ($cart): array {
                $id = (string) $product->id;
                $quantity = (int) ($cart[$id]['quantity'] ?? 1);

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'variant' => $cart[$id]['variant'] ?? null,
                    'subtotal' => $product->price * $quantity,
                ];
            })
            ->values();
    }

    private function cartSubtotal(): int
    {
        return $this->cartItems()->sum(fn (array $item): int => $item['subtotal']);
    }

    private function cartCount(): int
    {
        return $this->cartItems()->sum(fn (array $item): int => $item['quantity']);
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-'.now()->format('Ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
        } while (Order::query()->where('number', $number)->exists());

        return $number;
    }
}
