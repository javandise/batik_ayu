<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
final class ReviewController extends Controller
{
 public function index(Request $request): View
 {
  $q = trim((string) $request->query('q'));
  $reviews = Review::with('product')
   ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
    ->where('author_name', 'like', "%{$q}%")
    ->orWhereHas('product', fn ($p) => $p->where('name', 'like', "%{$q}%"))))
   ->latest()
   ->paginate(10)
   ->withQueryString();

  return view('admin.reviews.index', ['reviews' => $reviews, 'q' => $q]);
 }
 public function update(Request $request, Review $review): RedirectResponse { $review->update($request->validate(['is_published'=>'required|boolean'])); return back()->with('success','Ulasan diperbarui.'); }
 public function destroy(Review $review): RedirectResponse { $review->delete(); return back()->with('success','Ulasan dihapus.'); }
}
