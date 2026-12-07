@extends('layouts.admin')

@section('title', $program->exists ? 'Edit Program' : 'Tambah Program')

@section('content')
<form method="POST"
      action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}"
      enctype="multipart/form-data"
      class="space-y-6">
    @csrf
    @if ($program->exists) @method('PUT') @endif

    <div class="rounded-2xl bg-surface border border-border-subtle p-5 sm:p-6 space-y-4 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Tipe Program <span class="text-red-600">*</span></label>
                <select name="type" required class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                    @foreach (['unggulan' => 'Program Unggulan', 'kurikulum' => 'Kurikulum', 'ekstrakurikuler' => 'Ekstrakurikuler'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('type', $program->type) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kategori (Untuk Ekstrakurikuler)</label>
                <input name="category" type="text" value="{{ old('category', $program->category) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Badge Khusus (mis. PETA ADAB)</label>
                <input name="badge_label" type="text" value="{{ old('badge_label', $program->badge_label) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Urutan</label>
                    <input name="order" type="number" min="0" value="{{ old('order', $program->order ?? 0) }}"
                           class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                </div>
                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $program->is_featured)) class="rounded text-primary">
                        <span>Tampilkan di Beranda</span>
                    </label>
                </div>
            </div>
        </div>

        <x-admin.image-upload name="image" label="Foto Program" :currentUrl="$program->exists ? $program->image_url : null" :hasCurrent="(bool) $program->image" />
    </div>

    <x-admin.translatable-tabs title="Nama & Deskripsi Program (3 Bahasa)">
        @foreach (['id', 'en', 'ar'] as $loc)
            <x-slot :name="$loc">
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Nama Program ({{ strtoupper($loc) }}) @if($loc === 'id')<span class="text-red-600">*</span>@endif</label>
                    <input name="title[{{ $loc }}]" type="text" @if($loc === 'id') required @endif
                           value="{{ old("title.{$loc}", $program->getTranslation('title', $loc, false)) }}"
                           class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Deskripsi ({{ strtoupper($loc) }}) @if($loc === 'id')<span class="text-red-600">*</span>@endif</label>
                    <textarea name="description[{{ $loc }}]" rows="3" @if($loc === 'id') required @endif
                              class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">{{ old("description.{$loc}", $program->getTranslation('description', $loc, false)) }}</textarea>
                </div>
            </x-slot>
        @endforeach
    </x-admin.translatable-tabs>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.programs.index') }}" class="px-4 py-2.5 rounded-xl border border-border-subtle text-sm font-semibold text-on-surface-muted hover:text-on-surface">Batal</a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-on-primary text-sm font-semibold hover:opacity-90 cursor-pointer">Simpan Program</button>
    </div>
</form>
@endsection
