<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AchievementController extends Controller
{
    use HandlesImageUpload;

    public function index(): View
    {
        $achievements = Achievement::latest('year')->latest('id')->paginate(15);

        return view('admin.achievements.index', compact('achievements'));
    }

    public function create(): View
    {
        return view('admin.achievements.form', ['achievement' => new Achievement(['year' => (int) date('Y'), 'level' => 'kabupaten', 'category' => 'akademik'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAchievement($request);
        $data['image'] = $this->handleImageUpload($request, 'image', 'achievements');

        Achievement::create($data);

        return redirect()->route('admin.achievements.index')->with('success', 'Prestasi siswa berhasil ditambahkan.');
    }

    public function edit(Achievement $achievement): View
    {
        return view('admin.achievements.form', compact('achievement'));
    }

    public function update(Request $request, Achievement $achievement): RedirectResponse
    {
        $data = $this->validateAchievement($request);
        $data['image'] = $this->handleImageUpload($request, 'image', 'achievements', $achievement->image);

        $achievement->update($data);

        return redirect()->route('admin.achievements.index')->with('success', 'Prestasi siswa berhasil diperbarui.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $this->deleteStoredImage($achievement->image);
        $achievement->delete();

        return redirect()->route('admin.achievements.index')->with('success', 'Prestasi siswa berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateAchievement(Request $request): array
    {
        $v = $request->validate([
            'student_name' => ['required', 'string', 'max:150'],
            'student_class' => ['nullable', 'string', 'max:60'],
            'rank' => ['required', 'string', 'max:80'],
            'level' => ['required', 'string', 'in:kabupaten,provinsi,nasional,internasional'],
            'category' => ['required', 'string', 'in:akademik,non_akademik'],
            'year' => ['required', 'integer', 'min:2014', 'max:'.((int) date('Y') + 1)],
            'title' => ['required', 'array'],
            'title.id' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'array'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        return [
            'student_name' => $v['student_name'],
            'student_class' => $v['student_class'] ?? null,
            'rank' => $v['rank'],
            'level' => $v['level'],
            'category' => $v['category'],
            'year' => (int) $v['year'],
            'is_featured' => $request->boolean('is_featured'),
            'title' => [
                'id' => $v['title']['id'],
                'en' => ($v['title']['en'] ?? null) ?: $v['title']['id'],
                'ar' => ($v['title']['ar'] ?? null) ?: $v['title']['id'],
            ],
            'description' => [
                'id' => $v['description']['id'] ?? null,
                'en' => ($v['description']['en'] ?? null) ?: ($v['description']['id'] ?? null),
                'ar' => ($v['description']['ar'] ?? null) ?: ($v['description']['id'] ?? null),
            ],
        ];
    }
}
