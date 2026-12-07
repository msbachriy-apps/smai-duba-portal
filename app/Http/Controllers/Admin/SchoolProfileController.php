<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\SchoolProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolProfileController extends Controller
{
    use HandlesImageUpload;

    public function edit(): View
    {
        $sections = SchoolProfile::whereIn('key', ['sambutan', 'sejarah', 'visi', 'misi'])
            ->get()
            ->keyBy('key');

        return view('admin.school-profiles.edit', compact('sections'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'section_key' => ['required', 'string', 'in:sambutan,sejarah,visi,misi'],
            'title' => ['required', 'array'],
            'title.id' => ['required', 'string', 'max:200'],
            'title.en' => ['nullable', 'string', 'max:200'],
            'title.ar' => ['nullable', 'string', 'max:200'],
            'subtitle' => ['nullable', 'array'],
            'content' => ['required', 'array'],
            'content.id' => ['required', 'string'],
            'content.en' => ['nullable', 'string'],
            'content.ar' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $key = $validated['section_key'];
        $record = SchoolProfile::firstOrNew(['key' => $key]);

        if ($key === 'sambutan') {
            $record->image = $this->handleImageUpload($request, 'image', 'school-profiles', $record->image);
        }

        $record->title = [
            'id' => $validated['title']['id'],
            'en' => $validated['title']['en'] ?: $validated['title']['id'],
            'ar' => $validated['title']['ar'] ?: $validated['title']['id'],
        ];
        $record->subtitle = [
            'id' => $validated['subtitle']['id'] ?? null,
            'en' => $validated['subtitle']['en'] ?? ($validated['subtitle']['id'] ?? null),
            'ar' => $validated['subtitle']['ar'] ?? ($validated['subtitle']['id'] ?? null),
        ];
        $record->content = [
            'id' => $validated['content']['id'],
            'en' => $validated['content']['en'] ?: $validated['content']['id'],
            'ar' => $validated['content']['ar'] ?: $validated['content']['id'],
        ];
        $record->save();

        SchoolProfile::clearPublicCache();

        return redirect()
            ->route('admin.school-profiles.edit', ['tab' => $key])
            ->with('success', 'Konten bagian '.ucfirst($key).' berhasil diperbarui.');
    }
}
