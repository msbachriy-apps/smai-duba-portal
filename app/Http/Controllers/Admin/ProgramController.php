<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    use HandlesImageUpload;

    public function index(): View
    {
        $programs = Program::orderBy('order')->orderBy('id')->paginate(15);

        return view('admin.programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.programs.form', ['program' => new Program(['type' => 'unggulan', 'order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProgram($request);
        $data['image'] = $this->handleImageUpload($request, 'image', 'programs');

        Program::create($data);

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.form', compact('program'));
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $data = $this->validateProgram($request);
        $data['image'] = $this->handleImageUpload($request, 'image', 'programs', $program->image);

        $program->update($data);

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $this->deleteStoredImage($program->image);
        $program->delete();

        return redirect()->route('admin.programs.index')->with('success', 'Program berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProgram(Request $request): array
    {
        $v = $request->validate([
            'type' => ['required', 'string', 'in:unggulan,kurikulum,ekstrakurikuler'],
            'category' => ['nullable', 'string', 'max:80'],
            'badge_label' => ['nullable', 'string', 'max:60'],
            'order' => ['nullable', 'integer', 'min:0'],
            'title' => ['required', 'array'],
            'title.id' => ['required', 'string', 'max:150'],
            'description' => ['required', 'array'],
            'description.id' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        return [
            'type' => $v['type'],
            'category' => $v['category'] ?? null,
            'badge_label' => $v['badge_label'] ?? null,
            'order' => (int) ($v['order'] ?? 0),
            'is_featured' => $request->boolean('is_featured'),
            'title' => [
                'id' => $v['title']['id'],
                'en' => ($v['title']['en'] ?? null) ?: $v['title']['id'],
                'ar' => ($v['title']['ar'] ?? null) ?: $v['title']['id'],
            ],
            'description' => [
                'id' => $v['description']['id'],
                'en' => ($v['description']['en'] ?? null) ?: $v['description']['id'],
                'ar' => ($v['description']['ar'] ?? null) ?: $v['description']['id'],
            ],
        ];
    }
}
