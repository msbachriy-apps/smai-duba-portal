<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Models\SchoolProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WebsiteSettingsController extends Controller
{
    use HandlesImageUpload;

    public function edit(): View
    {
        $identitas = SchoolProfile::where('key', 'identitas')->first();
        $meta = is_array($identitas?->meta) ? $identitas->meta : [];

        return view('admin.settings.edit', compact('identitas', 'meta'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'school_subtitle' => ['required', 'string', 'max:150'],
            'npsn' => ['required', 'string', 'max:30'],
            'akreditasi' => ['required', 'string', 'max:60'],
            'address' => ['required', 'string', 'max:300'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
            'whatsapp' => ['required', 'string', 'max:40'],
            'whatsapp_url' => ['required', 'url', 'max:255'],
            'hours' => ['required', 'string', 'max:120'],
            'maps_url' => ['nullable', 'url', 'max:500'],
            'maps_embed' => ['nullable', 'url', 'max:600'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'tiktok_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'hero_title' => ['nullable', 'array'],
            'hero_subtitle' => ['nullable', 'array'],
            'stat_founded' => ['nullable', 'string', 'max:30'],
            'stat_accreditation' => ['nullable', 'string', 'max:60'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hero_images' => ['nullable', 'array', 'max:8'],
            'hero_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_hero_images' => ['nullable', 'array'],
        ]);

        $identitas = SchoolProfile::firstOrCreate(
            ['key' => 'identitas'],
            [
                'title' => ['id' => 'Identitas Sekolah', 'en' => 'School Identity', 'ar' => 'هوية المدرسة'],
                'content' => ['id' => '<p>SMA Al-Itsbatiyah Darul Ulum Banyuanyar</p>', 'en' => '<p>SMA Al-Itsbatiyah Darul Ulum Banyuanyar</p>', 'ar' => '<p>مدرسة الإثباتية الثانوية دار العلوم بانيوانيار</p>'],
            ]
        );

        $existingMeta = is_array($identitas->meta) ? $identitas->meta : [];
        $logoPath = $this->handleImageUpload($request, 'logo', 'school-profiles', $existingMeta['logo_path'] ?? null);
        $currentHeroImages = is_array($existingMeta['hero_images'] ?? null)
            ? $existingMeta['hero_images']
            : array_values(array_filter([$identitas->image]));
        $heroImages = $this->handleMultipleImageUploads($request, 'hero_images', 'school-profiles', $currentHeroImages);

        $identitas->image = $heroImages[0] ?? null;
        $identitas->title = [
            'id' => $validated['hero_title']['id'] ?? ($identitas->getTranslation('title', 'id') ?: $validated['school_name']),
            'en' => $validated['hero_title']['en'] ?? ($identitas->getTranslation('title', 'en') ?: $validated['school_name']),
            'ar' => $validated['hero_title']['ar'] ?? ($identitas->getTranslation('title', 'ar') ?: $validated['school_name']),
        ];
        $identitas->subtitle = [
            'id' => $validated['hero_subtitle']['id'] ?? $identitas->getTranslation('subtitle', 'id'),
            'en' => $validated['hero_subtitle']['en'] ?? $identitas->getTranslation('subtitle', 'en'),
            'ar' => $validated['hero_subtitle']['ar'] ?? $identitas->getTranslation('subtitle', 'ar'),
        ];

        $metaFields = collect($validated)->except(['logo', 'hero_images', 'remove_hero_images', 'hero_title', 'hero_subtitle'])->toArray();
        $metaFields['logo_path'] = $logoPath;
        $metaFields['hero_images'] = $heroImages;

        $identitas->meta = array_merge($existingMeta, $metaFields);
        $identitas->save();

        SchoolProfile::clearPublicCache();

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan umum, logo, banner hero, dan kontak website berhasil disimpan.');
    }
}
