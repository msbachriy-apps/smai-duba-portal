<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request): View
    {
        $query = Article::with('category')->latest('published_at')->latest('id');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim()->value();
            $query->where('title->id', 'like', "%{$search}%");
        }

        if ($request->filled('category')) {
            $query->where('article_category_id', $request->integer('category'));
        }

        $articles = $query->paginate(15)->withQueryString();
        $categories = ArticleCategory::orderBy('id')->get();

        return view('admin.articles.index', compact('articles', 'categories'));
    }

    public function create(): View
    {
        $article = new Article([
            'is_published' => true,
            'published_at' => now(),
            'author_name' => auth()->user()?->name ?? 'Tim Humas SMAI',
        ]);
        $categories = ArticleCategory::orderBy('id')->get();

        return view('admin.articles.form', compact('article', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateArticle($request);
        $data['thumbnail'] = $this->handleImageUpload($request, 'thumbnail', 'articles');

        Article::create($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diterbitkan.');
    }

    public function edit(Article $article): View
    {
        $categories = ArticleCategory::orderBy('id')->get();

        return view('admin.articles.form', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validateArticle($request, $article);
        $data['thumbnail'] = $this->handleImageUpload($request, 'thumbnail', 'articles', $article->thumbnail);

        $article->update($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->deleteStoredImage($article->thumbnail);
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateArticle(Request $request, ?Article $article = null): array
    {
        if (! $request->filled('slug') && $request->filled('title.id')) {
            $request->merge(['slug' => Str::slug((string) $request->input('title.id'))]);
        }

        $v = $request->validate([
            'article_category_id' => ['required', 'integer', 'exists:article_categories,id'],
            'slug' => ['required', 'string', 'max:200', Rule::unique('articles', 'slug')->ignore($article?->id)],
            'author_name' => ['required', 'string', 'max:120'],
            'published_at' => ['nullable', 'date'],
            'title' => ['required', 'array'],
            'title.id' => ['required', 'string', 'max:220'],
            'excerpt' => ['nullable', 'array'],
            'content' => ['required', 'array'],
            'content.id' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        return [
            'article_category_id' => (int) $v['article_category_id'],
            'slug' => Str::slug($v['slug']),
            'author_name' => $v['author_name'],
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
            'published_at' => $v['published_at'] ?: now(),
            'title' => [
                'id' => $v['title']['id'],
                'en' => ($v['title']['en'] ?? null) ?: $v['title']['id'],
                'ar' => ($v['title']['ar'] ?? null) ?: $v['title']['id'],
            ],
            'excerpt' => [
                'id' => $v['excerpt']['id'] ?? '',
                'en' => ($v['excerpt']['en'] ?? null) ?: ($v['excerpt']['id'] ?? ''),
                'ar' => ($v['excerpt']['ar'] ?? null) ?: ($v['excerpt']['id'] ?? ''),
            ],
            'content' => [
                'id' => $v['content']['id'],
                'en' => ($v['content']['en'] ?? null) ?: $v['content']['id'],
                'ar' => ($v['content']['ar'] ?? null) ?: $v['content']['id'],
            ],
        ];
    }
}
