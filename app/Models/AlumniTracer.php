<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\Translatable\HasTranslations;

class AlumniTracer extends Model
{
    use HasTranslations;

    public const CACHE_KEYS = [
        'public.home.alumni',
        'public.alumni.stats',
        'public.alumni.years',
    ];

    public array $translatable = ['testimonial'];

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
        'full_name',
        'graduation_year',
        'phone',
        'email',
        'address',
        'current_status',
        'education_level',
        'education_institution',
        'education_major',
        'institution_name',
        'major_or_role',
        'testimonial',
        'photo',
        'is_approved',
        'is_featured',
    ];

    protected $casts = [
        'graduation_year' => 'integer',
        'is_approved' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('is_approved', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->photo
            ? asset('storage/'.$this->photo)
            : asset('storage/seeders/alumni-male.jpg');
    }
}
