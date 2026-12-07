@extends('layouts.admin')

@section('title', $achievement->exists ? 'Edit Prestasi' : 'Tambah Prestasi')

@section('content')
<form method="POST"
      action="{{ $achievement->exists ? route('admin.achievements.update', $achievement) : route('admin.achievements.store') }}"
      enctype="multipart/form-data"
      class="space-y-6">
    @csrf
    @if ($achievement->exists) @method('PUT') @endif

    <div class="rounded-2xl bg-surface border border-border-subtle p-5 sm:p-6 space-y-4 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Nama Siswa <span class="text-red-600">*</span></label>
                <input name="student_name" type="text" required value="{{ old('student_name', $achievement->student_name) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kelas</label>
                <input name="student_class" type="text" value="{{ old('student_class', $achievement->student_class) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Peringkat / Juara <span class="text-red-600">*</span></label>
                <input name="rank" type="text" required value="{{ old('rank', $achievement->rank) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Tingkat <span class="text-red-600">*</span></label>
                <select name="level" required class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                    @foreach (['kabupaten' => 'Kabupaten', 'provinsi' => 'Provinsi', 'nasional' => 'Nasional', 'internasional' => 'Internasional'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('level', $achievement->level) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kategori <span class="text-red-600">*</span></label>
                <select name="category" required class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                    @foreach (['akademik' => 'Akademik & Sains', 'non_akademik' => 'Seni, Dakwah & Olahraga'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('category', $achievement->category) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Tahun <span class="text-red-600">*</span></label>
                    <input name="year" type="number" min="2014" required value="{{ old('year', $achievement->year ?? date('Y')) }}"
                           class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                </div>
                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $achievement->is_featured)) class="rounded text-primary">
                        <span>Hall of Fame</span>
                    </label>
                </div>
            </div>
        </div>

        <x-admin.image-upload name="image" label="Foto Dokumentasi / Piala" :currentUrl="$achievement->exists ? $achievement->image_url : null" :hasCurrent="(bool) $achievement->image" />
    </div>

    <x-admin.translatable-tabs title="Judul & Deskripsi Prestasi (3 Bahasa)">
        @foreach (['id', 'en', 'ar'] as $loc)
            <x-slot :name="$loc">
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Judul Prestasi ({{ strtoupper($loc) }}) @if($loc === 'id')<span class="text-red-600">*</span>@endif</label>
                    <input name="title[{{ $loc }}]" type="text" @if($loc === 'id') required @endif
                           value="{{ old("title.{$loc}", $achievement->getTranslation('title', $loc, false)) }}"
                           class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Deskripsi Singkat ({{ strtoupper($loc) }})</label>
                    <textarea name="description[{{ $loc }}]" rows="3"
                              class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">{{ old("description.{$loc}", $achievement->getTranslation('description', $loc, false)) }}</textarea>
                </div>
            </x-slot>
        @endforeach
    </x-admin.translatable-tabs>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.achievements.index') }}" class="px-4 py-2.5 rounded-xl border border-border-subtle text-sm font-semibold text-on-surface-muted hover:text-on-surface">Batal</a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-on-primary text-sm font-semibold hover:opacity-90 cursor-pointer">Simpan Prestasi</button>
    </div>
</form>
@endsection
