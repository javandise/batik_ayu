<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
final class CategoryController extends Controller
{
 public function index(Request $request): View
 {
  $q = trim((string) $request->query('q'));
  $categories = Category::query()
   ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
    ->where('name', 'like', "%{$q}%")
    ->orWhere('slug', 'like', "%{$q}%")))
   ->orderBy('sort')
   ->paginate(10)
   ->withQueryString();

  return view('admin.categories.index', ['categories' => $categories, 'q' => $q]);
 }
 public function create(): View { return view('admin.categories.create', ['category'=>new Category]); }
 public function store(Request $request): RedirectResponse { Category::create($this->data($request)); return to_route('admin.categories.index')->with('success','Kategori dibuat.'); }
 public function edit(Category $category): View { return view('admin.categories.edit', compact('category')); }
 public function update(Request $request, Category $category): RedirectResponse { $category->update($this->data($request, $category)); return to_route('admin.categories.index')->with('success','Kategori diperbarui.'); }
 public function destroy(Category $category): RedirectResponse { $category->delete(); return to_route('admin.categories.index')->with('success','Kategori dihapus.'); }
 /** @return array<string, mixed> */
 private function data(Request $request, ?Category $category = null): array
 {
  $data = $request->validate(['type'=>'required|in:motif,kategori,bahan','name'=>'required|string|max:120','slug'=>['nullable','string','max:120','unique:categories,slug'.($category ? ','.$category->id : '')],'description'=>'nullable|string','philosophy'=>'nullable|string','sort'=>'nullable|integer|min:0','is_active'=>'nullable|boolean']);
  $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
  $data['is_active'] = $request->boolean('is_active');
  $data['sort'] = (int) $request->input('sort', 0);
  return $data;
 }
}
