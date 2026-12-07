<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlumniTracerRequest;
use App\Models\AlumniTracer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AlumniController extends Controller
{
    public function index(Request $request): View
    {
        $selectedStatus = trim(strip_tags((string) $request->query('status', '')));
        $selectedYear = trim(strip_tags((string) $request->query('tahun', '')));
        $search = trim(strip_tags((string) $request->query('q', '')));

        $stats = Cache::remember('public.alumni.stats', 3600, function (): array {
            $approvedBase = AlumniTracer::approved();

            return [
                'total' => (clone $approvedBase)->count(),
                'kuliah' => (clone $approvedBase)->where('current_status', 'kuliah')->count(),
                'kerja' => (clone $approvedBase)->whereIn('current_status', ['kerja', 'bekerja'])->count(),
                'wirausaha' => (clone $approvedBase)->where('current_status', 'wirausaha')->count(),
                'pesantren' => (clone $approvedBase)->where('current_status', 'pesantren')->count(),
            ];
        });

        $graduationYears = AlumniTracer::approved()
            ->select('graduation_year')
            ->distinct()
            ->orderByDesc('graduation_year')
            ->pluck('graduation_year');

        $formYears = range((int) date('Y'), 2014);

        $alumni = AlumniTracer::approved()
            ->when($selectedStatus !== '', function (Builder $query) use ($selectedStatus): void {
                if ($selectedStatus === 'kerja') {
                    $query->whereIn('current_status', ['kerja', 'bekerja']);
                } else {
                    $query->where('current_status', $selectedStatus);
                }
            })
            ->when($selectedYear !== '' && ctype_digit($selectedYear), function (Builder $query) use ($selectedYear): void {
                $query->where('graduation_year', (int) $selectedYear);
            })
            ->when($search !== '', function (Builder $query) use ($search): void {
                $escaped = addcslashes($search, '%_\\');
                $like = '%'.$escaped.'%';

                $query->where(function (Builder $q) use ($like): void {
                    $q->where('full_name', 'like', $like)
                        ->orWhere('institution_name', 'like', $like)
                        ->orWhere('major_or_role', 'like', $like);
                });
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('graduation_year')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('pages.alumni', compact(
            'stats',
            'graduationYears',
            'formYears',
            'alumni',
            'selectedStatus',
            'selectedYear',
            'search'
        ));
    }

    public function store(StoreAlumniTracerRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $extension = strtolower($file->extension() ?: 'jpg');
            $hashedFilename = Str::uuid()->toString().'.'.$extension;
            $photoPath = $file->storeAs('alumni', $hashedFilename, 'public');
        }

        $testimonialText = $validated['testimonial'] ?? null;
        $testimonialPayload = $testimonialText !== null
            ? [
                'id' => $testimonialText,
                'en' => $testimonialText,
                'ar' => $testimonialText,
            ]
            : null;

        AlumniTracer::create([
            'full_name' => $validated['full_name'],
            'graduation_year' => (int) $validated['graduation_year'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'current_status' => $validated['current_status'],
            'education_level' => $validated['education_level'] ?? null,
            'education_institution' => $validated['education_institution'] ?? null,
            'education_major' => $validated['education_major'] ?? null,
            'institution_name' => $validated['institution_name'] ?? null,
            'major_or_role' => $validated['major_or_role'] ?? null,
            'testimonial' => $testimonialPayload,
            'photo' => $photoPath,
            'is_approved' => false,
            'is_featured' => false,
        ]);

        return redirect()
            ->to(route('alumni.index', ['locale' => app()->getLocale()]).'#tracer-study')
            ->with('alumni_success', __('alumni_form_success'));
    }
}
