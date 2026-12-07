<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $selectedCategory = trim(strip_tags((string) $request->query('kategori', '')));
        $search = trim(strip_tags((string) $request->query('q', '')));

        $categories = ArticleCategory::query()
            ->withCount(['articles' => fn (Builder $q) => $q->published()])
            ->orderBy('id')
            ->get();

        $totalPublished = Cache::remember('public.articles.total_published', 3600, fn () => Article::published()->count());
        $featuredArticle = null;
        if ($selectedCategory === '' && $search === '') {
            $featuredArticle = Article::published()
                ->with('category')
                ->orderByDesc('is_featured')
                ->latest('published_at')
                ->latest('id')
                ->first();
        }

        $articlesQuery = Article::published()
            ->with('category')
            ->when($featuredArticle !== null && $totalPublished > 1, function (Builder $query) use ($featuredArticle): void {
                $query->where('id', '!=', $featuredArticle->id);
            })
            ->when($selectedCategory !== '', function (Builder $query) use ($selectedCategory): void {
                $query->whereHas('category', fn (Builder $q) => $q->where('slug', $selectedCategory));
            })
            ->when($search !== '', function (Builder $query) use ($search): void {
                $escaped = addcslashes($search, '%_\\');
                $like = '%'.$escaped.'%';

                $query->where(function (Builder $q) use ($like): void {
                    $q->where('title', 'like', $like)
                        ->orWhere('excerpt', 'like', $like)
                        ->orWhere('content', 'like', $like)
                        ->orWhere('author_name', 'like', $like);
                });
            })
            ->latest('published_at')
            ->latest('id');

        $articles = $articlesQuery->paginate(6)->withQueryString();

        $popularArticles = Article::published()
            ->with('category')
            ->orderByDesc('views')
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('pages.articles.index', compact(
            'categories',
            'featuredArticle',
            'articles',
            'popularArticles',
            'selectedCategory',
            'search'
        ));
    }

    public function show(Request $request, string $locale, string $slug): View
    {
        $article = Article::published()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        // Increment view counter without altering updated_at timestamp
        Article::withoutTimestamps(fn () => $article->increment('views'));

        $relatedArticles = Article::published()
            ->with('category')
            ->where('id', '!=', $article->id)
            ->orderByRaw('CASE WHEN article_category_id = ? THEN 0 ELSE 1 END', [$article->article_category_id])
            ->latest('published_at')
            ->take(3)
            ->get();

        $popularArticles = Article::published()
            ->with('category')
            ->where('id', '!=', $article->id)
            ->orderByDesc('views')
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('pages.articles.show', compact(
            'article',
            'relatedArticles',
            'popularArticles'
        ));
    }
}
