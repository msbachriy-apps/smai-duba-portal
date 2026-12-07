<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        class_exists(Collection::class);
        class_exists(Program::class);

        $featuredPrograms = Cache::remember('public.programs.featured', 3600, fn () => Program::featured()->orderBy('order')->get());
        $extracurriculars = Cache::remember('public.programs.extracurriculars', 3600, fn () => Program::where('type', 'ekstrakurikuler')->orderBy('order')->get());
        $categories = $extracurriculars->pluck('category')->filter()->unique()->values();

        return view('pages.programs', compact('featuredPrograms', 'extracurriculars', 'categories'));
    }
}
