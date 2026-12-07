@extends('layouts.admin')

@section('title', 'Halaman Profil Sekolah')
@section('subtitle', 'Kelola Sambutan Kepala Sekolah, Sejarah Singkat, Visi, dan Misi dalam 3 bahasa')

@section('content')
@php
    $activeTab = request('tab', 'sambutan');
    $sectionLabels = [
        'sambutan' => 'Sambutan Kepala Sekolah',
        'sejarah' => 'Sejarah Singkat',
        'visi' => 'Visi Sekolah',
        'misi' => 'Misi Sekolah',
    ];
@endphp

<div x-data="{ tab: @js($activeTab) }" class="space-y-6">
    <div class="flex flex-wrap gap-2">
        @foreach ($sectionLabels as $key => $label)
            <button type="button"
                    @click="tab = '{{ $key }}'"
                    :class="tab === '{{ $key }}' ? 'bg-primary text-on-primary shadow-xs' : 'bg-surface border border-border-subtle text-on-surface-muted hover:text-primary'"
                    class="px-4 py-2 rounded-xl text-xs font-semibold transition-colors cursor-pointer">
                {{ $label }}
            </button>
        @endforeach
    </div>

    @foreach ($sectionLabels as $key => $label)
        @php $item = $sections->get($key); @endphp
        <form x-show="tab === '{{ $key }}'"
              x-cloak
              method="POST"
              action="{{ route('admin.school-profiles.update') }}"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="section_key" value="{{ $key }}">

            @if ($key === 'sambutan')
                <div class="rounded-2xl bg-surface border border-border-subtle p-5 shadow-xs">
                    <x-admin.image-upload name="image" label="Foto Kepala Sekolah" :currentUrl="$item?->image_url" :hasCurrent="(bool) $item?->image" />
                </div>
            @endif

            <x-admin.translatable-tabs :title="$label . ' (3 Bahasa)'">
                @foreach (['id', 'en', 'ar'] as $loc)
                    <x-slot :name="$loc">
                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1.5">Judul ({{ strtoupper($loc) }}) @if($loc === 'id')<span class="text-red-600">*</span>@endif</label>
                            <input name="title[{{ $loc }}]" type="text" @if($loc === 'id') required @endif
                                   value="{{ $item?->getTranslation('title', $loc, false) }}"
                                   class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1.5">Subjudul ({{ strtoupper($loc) }})</label>
                            <input name="subtitle[{{ $loc }}]" type="text"
                                   value="{{ $item?->getTranslation('subtitle', $loc, false) }}"
                                   class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1.5">Konten / Isi ({{ strtoupper($loc) }}) @if($loc === 'id')<span class="text-red-600">*</span>@endif</label>
                            <textarea name="content[{{ $loc }}]" rows="6" @if($loc === 'id') required @endif
                                      class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">{{ $item?->getTranslation('content', $loc, false) }}</textarea>
                            @if ($key === 'misi')
                                <p class="text-[11px] text-on-surface-muted mt-1">Gunakan tag HTML <code>&lt;ul&gt;&lt;li&gt;...&lt;/li&gt;&lt;/ul&gt;</code> untuk poin-poin misi.</p>
                            @endif
                        </div>
                    </x-slot>
                @endforeach
            </x-admin.translatable-tabs>

            <div class="flex justify-end">
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-primary text-on-primary text-sm font-semibold hover:opacity-90 cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span>Simpan {{ $label }}</span>
                </button>
            </div>
        </form>
    @endforeach
</div>
@endsection
