@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Kategori Artikel' : 'Tambah Kategori Artikel')

@section('content')
<form method="POST"
      action="{{ $category->exists ? route('admin.article-categories.update', $category) : route('admin.article-categories.store') }}"
      class="space-y-6">
    @csrf
    @if ($category->exists) @method('PUT') @endif

    <div class="rounded-2xl bg-surface border border-border-subtle p-5 sm:p-6 shadow-xs">
        <div class="max-w-md">
            <label class="block text-xs font-semibold mb-1.5">Slug URL (otomatis jika kosong)</label>
            <input name="slug" type="text" value="{{ old('slug', $category->slug) }}" placeholder="contoh: berita-sekolah"
                   class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
        </div>
    </div>

    <x-admin.translatable-tabs title="Nama Kategori (3 Bahasa)">
        @foreach (['id', 'en', 'ar'] as $loc)
            <x-slot :name="$loc">
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Nama Kategori ({{ strtoupper($loc) }}) @if($loc === 'id')<span class="text-red-600">*</span>@endif</label>
                    <input name="name[{{ $loc }}]" type="text" @if($loc === 'id') required @endif
                           value="{{ old("name.{$loc}", $category->getTranslation('name', $loc, false)) }}"
                           class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                </div>
            </x-slot>
        @endforeach
    </x-admin.translatable-tabs>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.article-categories.index') }}" class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-semibold hover:bg-surface-alabaster">Batal</a>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:opacity-90 cursor-pointer">
            {{ $category->exists ? 'Simpan Perubahan' : 'Tambah Kategori' }}
        </button>
    </div>
</form>
@endsection
