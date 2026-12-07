<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArticleCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleCategoryController extends Controller
{
    public function index(): View
    {
        $categories = ArticleCategory::withCount('articles')->orderBy('id')->paginate(15);

        return view('admin.article-categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.article-categories.form', ['category' => new ArticleCategory()]);
    }

    public function store(Request $request): RedirectResponse
    {
        ArticleCategory::create($this->validateCategory($request));

        return redirect()->route('admin.article-categories.index')->with('success', 'Kategori artikel berhasil ditambahkan.');
    }

    public function edit(ArticleCategory $articleCategory): View
    {
        return view('admin.article-categories.form', ['category' => $articleCategory]);
    }

    public function update(Request $request, ArticleCategory $articleCategory): RedirectResponse
    {
        $articleCategory->update($this->validateCategory($request, $articleCategory));

        return redirect()->route('admin.article-categories.index')->with('success', 'Kategori artikel berhasil diperbarui.');
    }

    public function destroy(ArticleCategory $articleCategory): RedirectResponse
    {
        if ($articleCategory->articles()->exists()) {
            return back()->with('error', 'Kategori masih memiliki artikel. Hapus atau pindahkan artikel terlebih dahulu.');
        }

        $articleCategory->delete();

        return redirect()->route('admin.article-categories.index')->with('success', 'Kategori artikel berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateCategory(Request $request, ?ArticleCategory $category = null): array
    {
        if (! $request->filled('slug') && $request->filled('name.id')) {
            $request->merge(['slug' => Str::slug((string) $request->input('name.id'))]);
        }

        $v = $request->validate([
            'slug' => ['required', 'string', 'max:120', Rule::unique('article_categories', 'slug')->ignore($category?->id)],
            'name' => ['required', 'array'],
            'name.id' => ['required', 'string', 'max:120'],
        ]);

        return [
            'slug' => Str::slug($v['slug']),
            'name' => [
                'id' => $v['name']['id'],
                'en' => ($v['name']['en'] ?? null) ?: $v['name']['id'],
                'ar' => ($v['name']['ar'] ?? null) ?: $v['name']['id'],
            ],
        ];
    }
}
