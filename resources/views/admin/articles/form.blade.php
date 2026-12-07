@extends('layouts.admin')

@section('title', $article->exists ? 'Edit Artikel' : 'Tulis Artikel Baru')

@section('content')
<form method="POST"
      action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
      enctype="multipart/form-data"
      class="space-y-6">
    @csrf
    @if ($article->exists) @method('PUT') @endif

    <div class="rounded-2xl bg-surface border border-border-subtle p-5 sm:p-6 space-y-4 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kategori <span class="text-red-600">*</span></label>
                <select name="article_category_id" required class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((int) old('article_category_id', $article->article_category_id) === $cat->id)>{{ $cat->getTranslation('name', 'id') }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Slug URL (otomatis jika kosong)</label>
                <input name="slug" type="text" value="{{ old('slug', $article->slug) }}" placeholder="contoh: prestasi-nasional-2026"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Penulis <span class="text-red-600">*</span></label>
                <input name="author_name" type="text" required value="{{ old('author_name', $article->author_name) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Tanggal Tayang</label>
                <input name="published_at" type="datetime-local"
                       value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i')) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-6 pt-1">
            <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->is_published ?? true)) class="rounded text-primary">
                <span>Terbitkan ke Publik</span>
            </label>
            <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured)) class="rounded text-primary">
                <span>Tampilkan sebagai Berita Utama</span>
            </label>
        </div>

        <x-admin.image-upload name="thumbnail" label="Thumbnail / Foto Sampul Artikel" :currentUrl="$article->exists ? $article->thumbnail_url : null" :hasCurrent="(bool) $article->thumbnail" />
    </div>

    <x-admin.translatable-tabs title="Konten Artikel (3 Bahasa)">
        @foreach (['id', 'en', 'ar'] as $loc)
            <x-slot :name="$loc">
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Judul Artikel ({{ strtoupper($loc) }}) @if($loc === 'id')<span class="text-red-600">*</span>@endif</label>
                    <input name="title[{{ $loc }}]" type="text" @if($loc === 'id') required @endif
                           value="{{ old("title.{$loc}", $article->getTranslation('title', $loc, false)) }}"
                           class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Ringkasan / Excerpt ({{ strtoupper($loc) }})</label>
                    <textarea name="excerpt[{{ $loc }}]" rows="2"
                              class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">{{ old("excerpt.{$loc}", $article->getTranslation('excerpt', $loc, false)) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Isi Lengkap Artikel ({{ strtoupper($loc) }}) @if($loc === 'id')<span class="text-red-600">*</span>@endif</label>
                    <textarea name="content[{{ $loc }}]" rows="10" @if($loc === 'id') required @endif
                              class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">{{ old("content.{$loc}", $article->getTranslation('content', $loc, false)) }}</textarea>
                </div>
            </x-slot>
        @endforeach
    </x-admin.translatable-tabs>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.articles.index') }}" class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-semibold hover:bg-surface-alabaster">Batal</a>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:opacity-90 cursor-pointer">
            {{ $article->exists ? 'Simpan Perubahan' : 'Terbitkan Artikel' }}
        </button>
    </div>
</form>
@endsection
