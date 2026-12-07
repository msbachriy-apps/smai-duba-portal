<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class ArticleCategory extends Model
{
    use HasTranslations;

    public array $translatable = ['name'];

    protected static function booted(): void
    {
        static::saved(fn () => Article::clearPublicCache());
        static::deleted(fn () => Article::clearPublicCache());
    }

    protected $fillable = [
        'name',
        'slug',
    ];

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
