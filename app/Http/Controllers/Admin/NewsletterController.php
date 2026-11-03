<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
final class NewsletterController extends Controller { public function index(): View { return view('admin.newsletters.index',['newsletters'=>Newsletter::latest()->paginate(30)]); } public function destroy(Newsletter $newsletter): RedirectResponse { $newsletter->delete(); return back()->with('success','Email dihapus.'); } }
