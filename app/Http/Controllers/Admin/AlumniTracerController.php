<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\AlumniTracer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlumniTracerController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request): View
    {
        $query = AlumniTracer::latest('id');

        if ($request->filled('status')) {
            if ($request->string('status')->value() === 'pending') {
                $query->where('is_approved', false);
            } elseif ($request->string('status')->value() === 'approved') {
                $query->where('is_approved', true);
            }
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->trim()->value();
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('institution_name', 'like', "%{$search}%");
            });
        }

        $alumni = $query->paginate(15)->withQueryString();
        $pendingCount = AlumniTracer::where('is_approved', false)->count();

        return view('admin.alumni-tracers.index', compact('alumni', 'pendingCount'));
    }

    public function create(): View
    {
        return view('admin.alumni-tracers.form', [
            'alumnus' => new AlumniTracer([
                'graduation_year' => (int) date('Y') - 1,
                'current_status' => 'kuliah',
                'is_approved' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAlumni($request);
        $data['photo'] = $this->handleImageUpload($request, 'photo', 'alumni');

        AlumniTracer::create($data);

        return redirect()->route('admin.alumni-tracers.index')->with('success', 'Data alumni berhasil ditambahkan.');
    }

    public function edit(AlumniTracer $alumniTracer): View
    {
        return view('admin.alumni-tracers.form', ['alumnus' => $alumniTracer]);
    }

    public function update(Request $request, AlumniTracer $alumniTracer): RedirectResponse
    {
        $data = $this->validateAlumni($request);
        $data['photo'] = $this->handleImageUpload($request, 'photo', 'alumni', $alumniTracer->photo);

        $alumniTracer->update($data);

        return redirect()->route('admin.alumni-tracers.index')->with('success', 'Data alumni berhasil diperbarui.');
    }

    public function toggleApprove(AlumniTracer $alumniTracer): RedirectResponse
    {
        $alumniTracer->update(['is_approved' => ! $alumniTracer->is_approved]);

        $msg = $alumniTracer->is_approved ? 'Data alumni disetujui dan tampil di publik.' : 'Persetujuan alumni dibatalkan.';

        return back()->with('success', $msg);
    }

    public function bulkApprove(Request $request): RedirectResponse
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:alumni_tracers,id'],
        ])['ids'];

        AlumniTracer::whereIn('id', $ids)->update(['is_approved' => true]);
        AlumniTracer::clearPublicCache();

        return back()->with('success', count($ids).' data alumni berhasil disetujui sekaligus.');
    }

    public function destroy(AlumniTracer $alumniTracer): RedirectResponse
    {
        $this->deleteStoredImage($alumniTracer->photo);
        $alumniTracer->delete();

        return redirect()->route('admin.alumni-tracers.index')->with('success', 'Data alumni berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateAlumni(Request $request): array
    {
        $v = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'graduation_year' => ['required', 'integer', 'min:2014', 'max:'.((int) date('Y') + 1)],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
            'current_status' => ['required', 'string', 'in:kuliah,kerja,bekerja,wirausaha,pesantren,lainnya'],
            'education_level' => ['nullable', 'string', 'max:60'],
            'education_institution' => ['nullable', 'string', 'max:150'],
            'education_major' => ['nullable', 'string', 'max:150'],
            'institution_name' => ['nullable', 'string', 'max:180'],
            'major_or_role' => ['nullable', 'string', 'max:150'],
            'testimonial' => ['nullable', 'array'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        return [
            'full_name' => $v['full_name'],
            'graduation_year' => (int) $v['graduation_year'],
            'phone' => $v['phone'] ?? null,
            'email' => $v['email'] ?? null,
            'address' => $v['address'] ?? null,
            'current_status' => $v['current_status'],
            'education_level' => $v['education_level'] ?? null,
            'education_institution' => $v['education_institution'] ?? null,
            'education_major' => $v['education_major'] ?? null,
            'institution_name' => $v['institution_name'] ?? null,
            'major_or_role' => $v['major_or_role'] ?? null,
            'is_approved' => $request->boolean('is_approved'),
            'is_featured' => $request->boolean('is_featured'),
            'testimonial' => [
                'id' => $v['testimonial']['id'] ?? '',
                'en' => ($v['testimonial']['en'] ?? null) ?: ($v['testimonial']['id'] ?? ''),
                'ar' => ($v['testimonial']['ar'] ?? null) ?: ($v['testimonial']['id'] ?? ''),
            ],
        ];
    }
}
