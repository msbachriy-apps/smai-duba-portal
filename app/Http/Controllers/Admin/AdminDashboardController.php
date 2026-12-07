<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\AlumniTracer;
use App\Models\Article;
use App\Models\Feedback;
use App\Models\Survey;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $publishedArticles = Article::published()->count();
        $totalArticles = Article::count();

        $totalAchievements = Achievement::count();
        $featuredAchievements = Achievement::featured()->count();

        $approvedAlumni = AlumniTracer::approved()->count();
        $pendingAlumniCount = AlumniTracer::where('is_approved', false)->count();

        $surveyCount = Survey::count();
        $avgTeaching = $surveyCount > 0 ? round((float) Survey::avg('rating_teaching'), 2) : 0.0;
        $avgFacility = $surveyCount > 0 ? round((float) Survey::avg('rating_facility'), 2) : 0.0;
        $avgService = $surveyCount > 0 ? round((float) Survey::avg('rating_service'), 2) : 0.0;
        $avgOverall = $surveyCount > 0 ? round(($avgTeaching + $avgFacility + $avgService) / 3, 2) : 0.0;

        $newFeedbackCount = Feedback::where('status', 'baru')->count();

        $alumniChart = [
            'kuliah' => AlumniTracer::approved()->where('current_status', 'kuliah')->count(),
            'kerja' => AlumniTracer::approved()->whereIn('current_status', ['kerja', 'bekerja'])->count(),
            'wirausaha' => AlumniTracer::approved()->where('current_status', 'wirausaha')->count(),
            'pesantren' => AlumniTracer::approved()->where('current_status', 'pesantren')->count(),
        ];

        $pendingAlumni = AlumniTracer::where('is_approved', false)->latest('id')->take(5)->get();
        $newFeedbacks = Feedback::where('status', 'baru')->latest('id')->take(5)->get();

        return view('admin.dashboard', compact(
            'publishedArticles',
            'totalArticles',
            'totalAchievements',
            'featuredAchievements',
            'approvedAlumni',
            'pendingAlumniCount',
            'surveyCount',
            'avgTeaching',
            'avgFacility',
            'avgService',
            'avgOverall',
            'newFeedbackCount',
            'alumniChart',
            'pendingAlumni',
            'newFeedbacks'
        ));
    }
}
