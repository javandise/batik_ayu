<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class AccountController extends Controller
{
    public function index(Request $request): View
    {
        return view('account.index', ['user' => $request->user(), 'orders' => $request->user()->orders()->latest()->paginate(10)]);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return view('account.orders.show', ['order' => $order->load('items')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate(['name' => 'required|string|max:120', 'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)], 'phone' => 'nullable|string|max:40', 'address' => 'nullable|string|max:500', 'city' => 'nullable|string|max:120', 'postal_code' => 'nullable|string|max:12']);
        $user->update($data);

        return back()->with('success', 'Profil diperbarui.');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        abort_unless(in_array($order->status, ['menunggu_pembayaran', 'diproses'], true), 422); // ponytail: VA tetap hidup sampai expiryPeriod; batalkan via portal Duitku bila perlu
        $order->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Pesanan dibatalkan.');
    }

    public function storeReview(Request $request): RedirectResponse
    {
        $data = $request->validate(['product_id' => 'required|exists:products,id', 'rating' => 'required|integer|min:1|max:5', 'body' => 'required|string|max:2000', 'city' => 'nullable|string|max:120']);
        Review::create($data + ['user_id' => $request->user()->id, 'author_name' => $request->user()->name, 'is_published' => true]);
        $reviews = Review::query()->where('product_id', $data['product_id'])->where('is_published', true);
        Product::query()->whereKey($data['product_id'])->update(['rating' => round((float) $reviews->avg('rating'), 1), 'reviews_count' => $reviews->count()]);

        return back()->with('success','Ulasan dikirim.');
    }
}
