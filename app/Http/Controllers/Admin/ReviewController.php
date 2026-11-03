<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
final class ReviewController extends Controller
{
 public function index(): View { return view('admin.reviews.index',['reviews'=>Review::with('product')->latest()->paginate(20)]); }
 public function update(Request $request, Review $review): RedirectResponse { $review->update($request->validate(['is_published'=>'required|boolean'])); return back()->with('success','Ulasan diperbarui.'); }
 public function destroy(Review $review): RedirectResponse { $review->delete(); return back()->with('success','Ulasan dihapus.'); }
}
