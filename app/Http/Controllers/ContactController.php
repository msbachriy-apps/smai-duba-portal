<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFeedbackRequest;
use App\Http\Requests\StoreSurveyRequest;
use App\Models\Faq;
use App\Models\Feedback;
use App\Models\SchoolProfile;
use App\Models\Survey;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        class_exists(Collection::class);
        class_exists(Faq::class);
        class_exists(SchoolProfile::class);

        $faqs = Cache::remember('public.contact.faqs', 3600, function () {
            return Faq::active()
                ->orderBy('order')
                ->orderBy('id')
                ->get();
        });

        $faqCategories = $faqs->pluck('category')
            ->filter()
            ->unique()
            ->values();

        $identitas = Cache::remember('public.contact.identitas', 3600, fn () => SchoolProfile::where('key', 'identitas')->first());

        $surveyStats = Cache::remember('public.contact.survey_stats', 3600, function (): array {
            $surveyCount = Survey::count();

            return [
                'count' => $surveyCount,
                'avg_teaching' => $surveyCount > 0 ? round((float) Survey::avg('rating_teaching'), 1) : null,
                'avg_facility' => $surveyCount > 0 ? round((float) Survey::avg('rating_facility'), 1) : null,
                'avg_service' => $surveyCount > 0 ? round((float) Survey::avg('rating_service'), 1) : null,
            ];
        });

        return view('pages.contact', compact(
            'faqs',
            'faqCategories',
            'identitas',
            'surveyStats'
        ));
    }

    public function storeFeedback(StoreFeedbackRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $isAnonymous = (bool) ($validated['is_anonymous'] ?? false);
        $senderName = ($isAnonymous || empty($validated['sender_name']))
            ? 'Anonim'
            : $validated['sender_name'];

        Feedback::create([
            'sender_name' => $senderName,
            'sender_role' => $validated['sender_role'],
            'category' => $validated['category'],
            'message' => $validated['message'],
            'status' => 'baru',
        ]);

        return redirect()
            ->to(route('contact', ['locale' => app()->getLocale()]).'#layanan-publik')
            ->with('feedback_success', __('feedback_form_success'))
            ->with('active_service_tab', 'feedback');
    }

    public function storeSurvey(StoreSurveyRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Survey::create([
            'respondent_role' => $validated['respondent_role'],
            'rating_teaching' => (int) $validated['rating_teaching'],
            'rating_facility' => (int) $validated['rating_facility'],
            'rating_service' => (int) $validated['rating_service'],
            'suggestion' => $validated['suggestion'] ?? null,
        ]);

        return redirect()
            ->to(route('contact', ['locale' => app()->getLocale()]).'#layanan-publik')
            ->with('survey_success', __('survey_form_success'))
            ->with('active_service_tab', 'survey');
    }
}
