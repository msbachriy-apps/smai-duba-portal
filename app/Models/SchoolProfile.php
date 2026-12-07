<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\Translatable\HasTranslations;

class SchoolProfile extends Model
{
    use HasTranslations;

    public const CACHE_KEYS = [
        'public.home.sambutan',
        'public.home.identitas',
        'public.profile.sections',
        'public.profile.identitas',
        'public.contact.identitas',
    ];

    public array $translatable = ['title', 'subtitle', 'content'];

    protected static function booted(): void
    {
        static::saved(fn () => self::clearPublicCache());
        static::deleted(fn () => self::clearPublicCache());
    }

    public static function clearPublicCache(): void
    {
        foreach (self::CACHE_KEYS as $key) {
            Cache::forget($key);
        }
    }

    protected $fillable = [
        'key',
        'title',
        'subtitle',
        'content',
        'image',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/'.$this->image)
            : asset('storage/seeders/hero-building.jpg');
    }
}
