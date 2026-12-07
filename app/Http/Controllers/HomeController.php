<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\AlumniTracer;
use App\Models\Article;
use App\Models\Program;
use App\Models\SchoolProfile;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        class_exists(Collection::class);
        class_exists(SchoolProfile::class);
        class_exists(Staff::class);
        class_exists(Program::class);
        class_exists(Achievement::class);
        class_exists(Article::class);
        class_exists(AlumniTracer::class);

        $sambutan = Cache::remember('public.home.sambutan', 3600, fn () => SchoolProfile::where('key', 'sambutan')->first());
        $identitas = Cache::remember('public.home.identitas', 3600, fn () => SchoolProfile::where('key', 'identitas')->first());
        $principal = Staff::where('category', 'pimpinan')->orderBy('order')->first();
        $featuredPrograms = Program::featured()->orderBy('order')->take(3)->get();
        $achievements = Achievement::featured()->latest('year')->take(3)->get();
        $articles = Cache::remember('public.home.articles', 3600, fn () => Article::published()->with('category')->latest('published_at')->take(5)->get());
        $featuredAlumniList = Cache::remember('public.home.alumni', 3600, fn () => AlumniTracer::approved()->featured()->latest('graduation_year')->take(6)->get());

        return view('pages.home', compact(
            'sambutan',
            'identitas',
            'principal',
            'featuredPrograms',
            'achievements',
            'articles',
            'featuredAlumniList'
        ));
    }
}
