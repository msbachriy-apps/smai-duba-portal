<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Survey extends Model
{
    public const CACHE_KEYS = [
        'public.contact.survey_stats',
    ];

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
        'respondent_role',
        'rating_teaching',
        'rating_facility',
        'rating_service',
        'suggestion',
    ];

    protected $casts = [
        'rating_teaching' => 'integer',
        'rating_facility' => 'integer',
        'rating_service' => 'integer',
    ];
}
