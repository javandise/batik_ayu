<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $status = (string) $request->query('status');
        $from = (string) $request->query('from');
        $to = (string) $request->query('to');
        $orders = Order::query()
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('number', 'like', "%{$q}%")
                ->orWhere('customer_name', 'like', "%{$q}%")))
            ->when($from !== '' && strtotime($from) !== false, fn ($query) => $query->where('created_at', '>=', $from.' 00:00:00'))
            ->when($to !== '' && strtotime($to) !== false, fn ($query) => $query->where('created_at', '<=', $to.' 23:59:59'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', ['orders' => $orders, 'q' => $q, 'from' => $from, 'to' => $to]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load('items')]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $order->update($request->validate(['status' => ['required', Rule::in(['menunggu_pembayaran', 'dibayar', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])], 'tracking_number' => 'nullable|string|max:120']));

        return back()->with('success', 'Pesanan diperbarui.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return to_route('admin.orders.index')->with('success', 'Pesanan dihapus.');
    }
}
