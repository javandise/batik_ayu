<?php

declare(strict_types=1);
namespace App\Http\Controllers;
use App\Models\Article;
use Illuminate\View\View;
final class BlogController extends Controller
{
 public function index(): View { return view('blog.index', ['articles'=>Article::query()->whereNotNull('published_at')->latest('published_at')->paginate(12)]); }
 public function show(Article $article): View
 {
  abort_unless($article->published_at !== null, 404);
  $related = Article::query()->whereKeyNot($article->id)->whereNotNull('published_at')->latest('published_at')->limit(3)->get();
  return view('blog.show', compact('article', 'related'));
 }
}
