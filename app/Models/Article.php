<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Spatie\Translatable\HasTranslations;

class Article extends Model
{
    use HasTranslations;

    public const CACHE_KEYS = [
        'public.home.articles',
        'public.articles.categories',
        'public.articles.total_published',
        'public.articles.featured',
        'public.articles.popular',
        'public.sitemap.articles',
    ];

    public array $translatable = ['title', 'excerpt', 'content'];

    protected static function booted(): void
    {
        static::saved(function (self $article): void {
            if ($article->wasChanged() && $article->getChanges() === ['views' => $article->views]) {
                Cache::forget('public.articles.popular');

                return;
            }

            self::clearPublicCache();
        });

        static::deleted(fn () => self::clearPublicCache());
    }

    public static function clearPublicCache(): void
    {
        foreach (self::CACHE_KEYS as $key) {
            Cache::forget($key);
        }
    }

    protected $fillable = [
        'article_category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'thumbnail',
        'author_name',
        'is_featured',
        'is_published',
        'published_at',
        'views',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'views' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class, 'article_category_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(function (Builder $q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->thumbnail
            ? asset('storage/'.$this->thumbnail)
            : asset('storage/seeders/artikel-kegiatan.jpg');
    }
}
