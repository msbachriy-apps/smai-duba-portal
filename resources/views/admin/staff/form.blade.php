@extends('layouts.admin')

@section('title', $staff->exists ? 'Edit Guru / Tendik' : 'Tambah Guru / Tendik')

@section('content')
<form method="POST"
      action="{{ $staff->exists ? route('admin.staff.update', $staff) : route('admin.staff.store') }}"
      enctype="multipart/form-data"
      class="space-y-6">
    @csrf
    @if ($staff->exists) @method('PUT') @endif

    <div class="rounded-2xl bg-surface border border-border-subtle p-5 sm:p-6 space-y-4 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Nama Lengkap <span class="text-red-600">*</span></label>
                <input name="name" type="text" required value="{{ old('name', $staff->name) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">NIP / NUPTK</label>
                <input name="nip_nuptk" type="text" value="{{ old('nip_nuptk', $staff->nip_nuptk) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kategori <span class="text-red-600">*</span></label>
                <select name="category" required class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                    @foreach (['pimpinan' => 'Pimpinan', 'guru' => 'Dewan Guru', 'tendik' => 'Tenaga Kependidikan'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('category', $staff->category) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Urutan Tampil</label>
                    <input name="order" type="number" min="0" value="{{ old('order', $staff->order ?? 0) }}"
                           class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                </div>
                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $staff->is_active ?? true)) class="rounded text-primary">
                        <span>Aktif Tampil</span>
                    </label>
                </div>
            </div>
        </div>

        <x-admin.image-upload name="photo" label="Foto Profil (Wajah)" :currentUrl="$staff->exists ? $staff->image_url : null" :hasCurrent="(bool) $staff->photo" />
    </div>

    <x-admin.translatable-tabs title="Jabatan, Bidang Studi & Kutipan (3 Bahasa)">
        @foreach (['id', 'en', 'ar'] as $loc)
            <x-slot :name="$loc">
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Jabatan ({{ strtoupper($loc) }}) @if($loc === 'id')<span class="text-red-600">*</span>@endif</label>
                    <input name="position[{{ $loc }}]" type="text" @if($loc === 'id') required @endif
                           value="{{ old("position.{$loc}", $staff->getTranslation('position', $loc, false)) }}"
                           class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Mata Pelajaran / Bidang ({{ strtoupper($loc) }})</label>
                    <input name="subject[{{ $loc }}]" type="text"
                           value="{{ old("subject.{$loc}", $staff->getTranslation('subject', $loc, false)) }}"
                           class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Kutipan / Quotes ({{ strtoupper($loc) }})</label>
                    <textarea name="quote[{{ $loc }}]" rows="2"
                              class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">{{ old("quote.{$loc}", $staff->getTranslation('quote', $loc, false)) }}</textarea>
                </div>
            </x-slot>
        @endforeach
    </x-admin.translatable-tabs>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.staff.index') }}" class="px-4 py-2.5 rounded-xl border border-border-subtle text-sm font-semibold text-on-surface-muted hover:text-on-surface">Batal</a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-on-primary text-sm font-semibold hover:opacity-90 cursor-pointer">Simpan Data</button>
    </div>
</form>
@endsection
