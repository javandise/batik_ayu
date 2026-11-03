<?php

declare(strict_types=1);
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
final class WishlistController extends Controller
{
 public function index(Request $request): View { $ids=array_map('intval',$request->session()->get('wishlist',[])); return view('wishlist.index',['products'=>Product::query()->whereIn('id',$ids)->get()]); }
 public function store(Request $request, Product $product): RedirectResponse { $ids=array_values(array_unique(array_merge(array_map('intval',$request->session()->get('wishlist',[])),[$product->id]))); $request->session()->put('wishlist',$ids); return back()->with('success','Wishlist diperbarui.'); }
 public function destroy(Request $request, Product $product): RedirectResponse { $request->session()->put('wishlist',array_values(array_diff(array_map('intval',$request->session()->get('wishlist',[])),[$product->id]))); return back()->with('success','Wishlist diperbarui.'); }
}
