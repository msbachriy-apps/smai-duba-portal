@extends('layouts.admin')

@section('title', 'Artikel & Berita')
@section('subtitle', 'Kelola berita sekolah, opini, dan dokumentasi kegiatan 3 bahasa')

@section('actions')
    <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-[#144718]">
        <span class="material-symbols-outlined text-[16px]">add</span>
        <span>Tulis Artikel</span>
    </a>
@endsection

@section('content')
<form method="GET" action="{{ route('admin.articles.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul artikel..."
           class="w-full sm:w-64 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs focus:border-primary focus:outline-none">
    <select name="category" class="w-full sm:w-48 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs focus:border-primary focus:outline-none">
        <option value="">Semua Kategori</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" @selected((string) request('category') === (string) $cat->id)>{{ $cat->getTranslation('name', 'id') }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-3.5 py-1.5 rounded-lg border border-gray-200 bg-white text-xs font-semibold text-gray-700 hover:border-primary cursor-pointer self-start sm:self-auto">Filter</button>
</form>

<div class="rounded-xl bg-white border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-start text-[13px]">
            <thead class="bg-gray-50/90 border-b border-gray-200 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-start">Artikel</th>
                    <th class="px-4 py-3 text-start">Kategori</th>
                    <th class="px-4 py-3 text-start">Penulis &amp; Tayang</th>
                    <th class="px-4 py-3 text-start">Status</th>
                    <th class="px-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($articles as $item)
                    <tr class="hover:bg-gray-50/70">
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->thumbnail_url }}" alt="{{ $item->getTranslation('title', 'id') }}" class="w-12 h-9 rounded-md object-cover border border-gray-200 shrink-0">
                                <div class="min-w-0">
                                    <p class="font-semibold text-gray-900 truncate max-w-xs">{{ $item->getTranslation('title', 'id') }}</p>
                                    <p class="text-xs text-gray-500 truncate max-w-xs">/{{ $item->slug }} &bull; {{ number_format($item->views) }} views</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-gray-700 whitespace-nowrap">{{ $item->category?->getTranslation('name', 'id') ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                            <p class="font-medium text-gray-800">{{ $item->author_name }}</p>
                            <p class="text-gray-500">{{ $item->published_at?->format('d M Y') ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                            @if ($item->is_published)
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold">Terbit</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-gray-100 text-gray-600 font-semibold">Draf</span>
                            @endif
                            @if ($item->is_featured)
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 font-semibold ms-1">Utama</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-end whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.articles.edit', $item) }}" class="px-2.5 py-1 rounded-md border border-gray-200 text-xs font-medium text-gray-700 hover:border-primary hover:text-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.articles.destroy', $item) }}" onsubmit="return confirm('Hapus artikel ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-medium text-red-600 hover:bg-red-50 cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-xs text-gray-400">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($articles->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50/50">{{ $articles->links() }}</div>
    @endif
</div>
@endsection
