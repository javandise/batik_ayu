<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;
final class DashboardController extends Controller { public function index(): View { return view('admin.dashboard', ['orders'=>Order::latest()->limit(10)->get(),'products'=>Product::count()]); } }
