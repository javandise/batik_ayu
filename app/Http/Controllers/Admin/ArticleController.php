<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $articles = Article::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('title', 'like', "%{$q}%")
                ->orWhere('category', 'like', "%{$q}%")
                ->orWhere('author', 'like', "%{$q}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.articles.index', ['articles' => $articles, 'q' => $q]);
    }
    public function create(): View { return view('admin.articles.create'); }
    public function store(ArticleRequest $request): RedirectResponse
    {
        Article::create($request->validated());
        return to_route('admin.articles.index')->with('success', 'Artikel berhasil dibuat.');
    }
    public function show(Article $article): View { return view('admin.articles.show', ['article' => $article]); }
    public function edit(Article $article): View { return view('admin.articles.edit', ['article' => $article]); }
    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $article->update($request->validated());
        return to_route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }
    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();
        return to_route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
