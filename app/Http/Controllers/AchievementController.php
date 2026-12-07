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
        $hallOfFame = $achievements->where('is_featured', true)->take(3);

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
