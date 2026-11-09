<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
final class NewsletterController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $newsletters = Newsletter::query()
            ->when($q !== '', fn ($query) => $query->where('email', 'like', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.newsletters.index', ['newsletters' => $newsletters, 'q' => $q]);
    }

    public function destroy(Newsletter $newsletter): RedirectResponse { $newsletter->delete(); return back()->with('success','Email dihapus.'); }
}
