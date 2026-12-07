@extends('layouts.admin')

@section('title', 'Pengaturan Umum & Beranda')
@section('subtitle', 'Kelola identitas sekolah, logo, banner hero, teks hero, statistik beranda, kontak resmi, dan media sosial')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- Identitas & Media Utama --}}
    <div class="rounded-2xl bg-surface border border-border-subtle p-5 sm:p-6 space-y-5 shadow-xs">
        <h2 class="text-sm font-bold text-on-surface uppercase tracking-wider border-b border-border-subtle pb-3">Identitas &amp; Media Utama</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="school_name" class="block text-xs font-semibold text-on-surface mb-1.5">Nama Sekolah <span class="text-red-600">*</span></label>
                <input id="school_name" name="school_name" type="text" required
                       value="{{ old('school_name', $meta['school_name'] ?? 'SMA AL-ITSBATIYAH') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="school_subtitle" class="block text-xs font-semibold text-on-surface mb-1.5">Subjudul / Yayasan <span class="text-red-600">*</span></label>
                <input id="school_subtitle" name="school_subtitle" type="text" required
                       value="{{ old('school_subtitle', $meta['school_subtitle'] ?? 'Darul Ulum Banyuanyar') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="npsn" class="block text-xs font-semibold text-on-surface mb-1.5">NPSN <span class="text-red-600">*</span></label>
                <input id="npsn" name="npsn" type="text" required
                       value="{{ old('npsn', $meta['npsn'] ?? '69774631') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="akreditasi" class="block text-xs font-semibold text-on-surface mb-1.5">Status Akreditasi <span class="text-red-600">*</span></label>
                <input id="akreditasi" name="akreditasi" type="text" required
                       value="{{ old('akreditasi', $meta['akreditasi'] ?? 'AKREDITASI BAIK') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 pt-2">
            @php
                $logoUrl = ! empty($meta['logo_path']) ? asset('storage/' . $meta['logo_path']) : asset('images/logo-smai.png');
                $heroImages = is_array($meta['hero_images'] ?? null)
                    ? $meta['hero_images']
                    : array_values(array_filter([$identitas?->image]));
            @endphp
            <x-admin.image-upload name="logo" label="Logo Sekolah" :currentUrl="$logoUrl" :hasCurrent="! empty($meta['logo_path'])" />

            {{-- Multi-Image Banner Hero Beranda --}}
            <div x-data="{
                previews: [],
                handleFiles(e) {
                    this.previews = [];
                    const files = Array.from(e.target.files || []);
                    files.forEach(file => {
                        const reader = new FileReader();
                        reader.onload = ev => this.previews.push({ name: file.name, url: ev.target.result });
                        reader.readAsDataURL(file);
                    });
                }
            }" class="space-y-2.5">
                <label class="block text-xs font-semibold text-on-surface">
                    Banner Hero Beranda <span class="text-on-surface-subtle font-normal">(Bisa pilih lebih dari 1 gambar untuk slider, maks. 8 gambar)</span>
                </label>

                @if (! empty($heroImages))
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        @foreach ($heroImages as $hImg)
                            <label class="group relative block overflow-hidden rounded-xl border border-border-subtle bg-surface-alabaster cursor-pointer">
                                <img src="{{ asset('storage/' . $hImg) }}" alt="Banner Hero" class="aspect-video w-full object-cover">
                                <div class="flex items-center justify-between gap-1.5 bg-surface px-2.5 py-1.5 border-t border-border-subtle text-[11px]">
                                    <span class="inline-flex items-center gap-1.5 text-red-600 font-semibold">
                                        <input type="checkbox" name="remove_hero_images[]" value="{{ $hImg }}" class="rounded border-border-subtle text-red-600 focus:ring-red-500">
                                        <span>Hapus</span>
                                    </span>
                                    <span class="text-[10px] text-on-surface-subtle">Tersimpan</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                @endif

                <label class="flex flex-col items-center justify-center gap-1.5 rounded-xl border border-dashed border-border-subtle bg-surface-alabaster px-4 py-4 text-center cursor-pointer transition hover:border-primary/50 hover:bg-primary-container/20">
                    <span class="text-xs font-semibold text-primary">+ Pilih 1 atau Banyak Gambar Banner</span>
                    <span class="text-[11px] text-on-surface-subtle">Format JPG, PNG, WEBP (maks. 2MB per gambar)</span>
                    <input type="file"
                           name="hero_images[]"
                           multiple
                           accept="image/jpeg,image/png,image/webp"
                           @change="handleFiles($event)"
                           class="sr-only">
                </label>

                <template x-if="previews.length > 0">
                    <div class="space-y-1.5">
                        <p class="text-[11px] font-semibold text-primary" x-text="previews.length + ' gambar baru siap diupload:'"></p>
                        <div class="grid grid-cols-3 gap-2">
                            <template x-for="(p, idx) in previews" :key="'prev-' + idx">
                                <div class="overflow-hidden rounded-lg border border-primary/40 bg-surface">
                                    <img :src="p.url" :alt="p.name" class="aspect-video w-full object-cover">
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- Teks Hero Beranda (3 Bahasa) --}}
    <x-admin.translatable-tabs title="Teks Hero Beranda (3 Bahasa)">
        <x-slot:id>
            <div>
                <label class="block text-xs font-semibold text-on-surface mb-1.5">Judul Hero (ID)</label>
                <input name="hero_title[id]" type="text"
                       value="{{ old('hero_title.id', $identitas?->getTranslation('title', 'id', false) ?: __('hero_title', [], 'id')) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface mb-1.5">Subjudul Hero (ID)</label>
                <textarea name="hero_subtitle[id]" rows="2"
                          class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">{{ old('hero_subtitle.id', $identitas?->getTranslation('subtitle', 'id', false) ?: __('hero_subtitle', [], 'id')) }}</textarea>
            </div>
        </x-slot:id>
        <x-slot:en>
            <div>
                <label class="block text-xs font-semibold text-on-surface mb-1.5">Hero Title (EN)</label>
                <input name="hero_title[en]" type="text"
                       value="{{ old('hero_title.en', $identitas?->getTranslation('title', 'en', false) ?: __('hero_title', [], 'en')) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface mb-1.5">Hero Subtitle (EN)</label>
                <textarea name="hero_subtitle[en]" rows="2"
                          class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">{{ old('hero_subtitle.en', $identitas?->getTranslation('subtitle', 'en', false) ?: __('hero_subtitle', [], 'en')) }}</textarea>
            </div>
        </x-slot:en>
        <x-slot:ar>
            <div>
                <label class="block text-xs font-semibold text-on-surface mb-1.5">عنوان الواجهة الرئيسية (AR)</label>
                <input name="hero_title[ar]" type="text" dir="rtl"
                       value="{{ old('hero_title.ar', $identitas?->getTranslation('title', 'ar', false) ?: __('hero_title', [], 'ar')) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm font-arabic focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface mb-1.5">الوصف الفرعي (AR)</label>
                <textarea name="hero_subtitle[ar]" rows="2" dir="rtl"
                          class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm font-arabic focus:border-primary focus:bg-surface focus:outline-none">{{ old('hero_subtitle.ar', $identitas?->getTranslation('subtitle', 'ar', false) ?: __('hero_subtitle', [], 'ar')) }}</textarea>
            </div>
        </x-slot:ar>
    </x-admin.translatable-tabs>

    {{-- Statistik Beranda, Kontak Resmi & Sosial Media --}}
    <div class="rounded-2xl bg-surface border border-border-subtle p-5 sm:p-6 space-y-5 shadow-xs">
        <h2 class="text-sm font-bold text-on-surface uppercase tracking-wider border-b border-border-subtle pb-3">Kontak Resmi, Alamat, Maps &amp; Media Sosial</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label for="address" class="block text-xs font-semibold text-on-surface mb-1.5">Alamat Lengkap Sekolah <span class="text-red-600">*</span></label>
                <input id="address" name="address" type="text" required
                       value="{{ old('address', $meta['address'] ?? __('footer_address', [], 'id')) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="email" class="block text-xs font-semibold text-on-surface mb-1.5">Email Resmi <span class="text-red-600">*</span></label>
                <input id="email" name="email" type="email" required
                       value="{{ old('email', $meta['email'] ?? 'smaitsbatiyahduba@gmail.com') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="phone" class="block text-xs font-semibold text-on-surface mb-1.5">Nomor Telepon</label>
                <input id="phone" name="phone" type="text"
                       value="{{ old('phone', $meta['phone'] ?? '0878-6192-0666') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="whatsapp" class="block text-xs font-semibold text-on-surface mb-1.5">WhatsApp (Tampil) <span class="text-red-600">*</span></label>
                <input id="whatsapp" name="whatsapp" type="text" required
                       value="{{ old('whatsapp', $meta['whatsapp'] ?? '0878-6192-0666') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="whatsapp_url" class="block text-xs font-semibold text-on-surface mb-1.5">Tautan WhatsApp (wa.me) <span class="text-red-600">*</span></label>
                <input id="whatsapp_url" name="whatsapp_url" type="url" required
                       value="{{ old('whatsapp_url', $meta['whatsapp_url'] ?? 'https://wa.me/6287861920666') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="hours" class="block text-xs font-semibold text-on-surface mb-1.5">Jam Layanan Sekolah <span class="text-red-600">*</span></label>
                <input id="hours" name="hours" type="text" required
                       value="{{ old('hours', $meta['hours'] ?? 'Sabtu – Kamis, 07.00 – 14.00 WIB') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="stat_founded" class="block text-xs font-semibold text-on-surface mb-1.5">Statistik Beranda: Tahun Berdiri</label>
                <input id="stat_founded" name="stat_founded" type="text"
                       value="{{ old('stat_founded', $meta['stat_founded'] ?? '2014') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="maps_url" class="block text-xs font-semibold text-on-surface mb-1.5">Tautan Google Maps</label>
                <input id="maps_url" name="maps_url" type="url"
                       value="{{ old('maps_url', $meta['maps_url'] ?? 'https://maps.google.com/?q=Pondok+Pesantren+Darul+Ulum+Banyuanyar+Pamekasan') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="maps_embed" class="block text-xs font-semibold text-on-surface mb-1.5">URL Google Maps Embed</label>
                <input id="maps_embed" name="maps_embed" type="url"
                       value="{{ old('maps_embed', $meta['maps_embed'] ?? 'https://www.google.com/maps?q=Pondok+Pesantren+Darul+Ulum+Banyuanyar+Pamekasan&output=embed') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="instagram_url" class="block text-xs font-semibold text-on-surface mb-1.5">Instagram URL</label>
                <input id="instagram_url" name="instagram_url" type="url"
                       value="{{ old('instagram_url', $meta['instagram_url'] ?? 'https://www.instagram.com/smaitsbatiyah.duba/') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="youtube_url" class="block text-xs font-semibold text-on-surface mb-1.5">YouTube URL</label>
                <input id="youtube_url" name="youtube_url" type="url"
                       value="{{ old('youtube_url', $meta['youtube_url'] ?? 'https://www.youtube.com/@smaitsbatiyahduba') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="tiktok_url" class="block text-xs font-semibold text-on-surface mb-1.5">TikTok URL</label>
                <input id="tiktok_url" name="tiktok_url" type="url"
                       value="{{ old('tiktok_url', $meta['tiktok_url'] ?? 'https://www.tiktok.com/@smaitsbatiyah.duba') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label for="facebook_url" class="block text-xs font-semibold text-on-surface mb-1.5">Facebook URL</label>
                <input id="facebook_url" name="facebook_url" type="url"
                       value="{{ old('facebook_url', $meta['facebook_url'] ?? 'https://www.facebook.com/smaitsbatiyah.duba') }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary text-on-primary text-sm font-semibold shadow-sm hover:opacity-90 cursor-pointer">
            <span class="material-symbols-outlined text-[18px]">save</span>
            <span>Simpan Semua Pengaturan</span>
        </button>
    </div>
</form>
@endsection
