<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function index(): View
    {
        class_exists(Collection::class);
        class_exists(Achievement::class);

        $achievements = Cache::remember('public.achievements.all', 3600, fn () => Achievement::latest('year')->latest('id')->get());
        $levelOrder = ['internasional' => 1, 'nasional' => 2, 'provinsi' => 3, 'kabupaten' => 4];
        $hallOfFame = $achievements
            ->sortBy([
                fn ($a, $b) => $b->is_featured <=> $a->is_featured,
                fn ($a, $b) => ($levelOrder[$a->level] ?? 9) <=> ($levelOrder[$b->level] ?? 9),
                fn ($a, $b) => $b->year <=> $a->year,
            ])
            ->take(6)
            ->values();

        $stats = [
            'total' => $achievements->count(),
            'nasional' => $achievements->where('level', 'nasional')->count(),
            'provinsi' => $achievements->where('level', 'provinsi')->count(),
            'kabupaten' => $achievements->where('level', 'kabupaten')->count(),
        ];

        $years = $achievements->pluck('year')->unique()->sortDesc()->values();

        return view('pages.achievements', compact('achievements', 'hallOfFame', 'stats', 'years'));
    }
}
