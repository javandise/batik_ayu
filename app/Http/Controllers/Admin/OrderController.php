<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
final class OrderController extends Controller
{
 public function index(): View { return view('admin.orders.index',['orders'=>Order::latest()->paginate(20)]); }
 public function show(Order $order): View { return view('admin.orders.show',['order'=>$order->load('items')]); }
 public function update(Request $request, Order $order): RedirectResponse { $order->update($request->validate(['status'=>'required|string|max:40','tracking_number'=>'nullable|string|max:120'])); return back()->with('success','Pesanan diperbarui.'); }
 public function destroy(Order $order): RedirectResponse { $order->delete(); return to_route('admin.orders.index')->with('success','Pesanan dihapus.'); }
}
