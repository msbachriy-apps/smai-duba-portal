<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\Translatable\HasTranslations;

class Achievement extends Model
{
    use HasTranslations;

    public const CACHE_KEYS = [
        'public.home.achievements',
        'public.achievements.all',
    ];

    public array $translatable = ['title', 'description'];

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
        'title',
        'student_name',
        'student_class',
        'category',
        'level',
        'rank',
        'year',
        'description',
        'image',
        'is_featured',
    ];

    protected $casts = [
        'year' => 'integer',
        'is_featured' => 'boolean',
    ];

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/'.$this->image)
            : asset('storage/seeders/prestasi-akademik.jpg');
    }

    public function getLocalizedRankAttribute(): string
    {
        $map = [
            'juara 1' => 'ach_rank_1',
            'juara 2' => 'ach_rank_2',
            'juara 3' => 'ach_rank_3',
            'juara umum' => 'ach_rank_overall',
            'finalis nasional' => 'ach_rank_national_finalist',
            'medali emas' => 'ach_rank_gold',
            'medali perak' => 'ach_rank_silver',
            'medali perunggu' => 'ach_rank_bronze',
        ];

        $normalized = strtolower(trim((string) $this->rank));

        return isset($map[$normalized]) ? __($map[$normalized]) : (string) $this->rank;
    }
}
