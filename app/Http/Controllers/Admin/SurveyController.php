<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SurveyController extends Controller
{
    public function index(): View
    {
        $surveys = Survey::latest('id')->paginate(15);

        $total = Survey::count();
        $avgTeaching = $total > 0 ? round((float) Survey::avg('rating_teaching'), 2) : 0.0;
        $avgFacility = $total > 0 ? round((float) Survey::avg('rating_facility'), 2) : 0.0;
        $avgService = $total > 0 ? round((float) Survey::avg('rating_service'), 2) : 0.0;
        $avgOverall = $total > 0 ? round(($avgTeaching + $avgFacility + $avgService) / 3, 2) : 0.0;

        return view('admin.surveys.index', compact(
            'surveys',
            'total',
            'avgTeaching',
            'avgFacility',
            'avgService',
            'avgOverall'
        ));
    }

    public function destroy(Survey $survey): RedirectResponse
    {
        $survey->delete();

        return redirect()->route('admin.surveys.index')->with('success', 'Data survei berhasil dihapus.');
    }
}
