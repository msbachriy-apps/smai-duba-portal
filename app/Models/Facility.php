<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\Translatable\HasTranslations;

class Facility extends Model
{
    use HasTranslations;

    public const CACHE_KEYS = [
        'public.profile.facilities',
    ];

    public array $translatable = ['name', 'description'];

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
        'name',
        'description',
        'category',
        'quantity',
        'image',
        'order',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'order' => 'integer',
    ];

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/'.$this->image)
            : asset('storage/seeders/facility-kelas.jpg');
    }
}
