@extends('layouts.admin')

@section('title', 'Kategori Artikel')
@section('subtitle', 'Kelola pengelompokan berita dan publikasi sekolah')

@section('actions')
    <a href="{{ route('admin.article-categories.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-[#144718]">
        <span class="material-symbols-outlined text-[16px]">add</span>
        <span>Tambah Kategori</span>
    </a>
@endsection

@section('content')
<div class="rounded-xl bg-white border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-start text-[13px]">
            <thead class="bg-gray-50/90 border-b border-gray-200 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-start">Nama Kategori (ID / EN / AR)</th>
                    <th class="px-4 py-3 text-start">Slug</th>
                    <th class="px-4 py-3 text-start">Jumlah Artikel</th>
                    <th class="px-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($categories as $item)
                    <tr class="hover:bg-gray-50/70">
                        <td class="px-4 py-3.5">
                            <p class="font-semibold text-gray-900">{{ $item->getTranslation('name', 'id') }}</p>
                            <p class="text-xs text-gray-500">{{ $item->getTranslation('name', 'en') }} &bull; <span class="font-arabic">{{ $item->getTranslation('name', 'ar') }}</span></p>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-gray-500 whitespace-nowrap">{{ $item->slug }}</td>
                        <td class="px-4 py-3.5 text-xs font-semibold text-gray-700 whitespace-nowrap tabular-nums">{{ $item->articles_count }} artikel</td>
                        <td class="px-4 py-3.5 text-end whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.article-categories.edit', $item) }}" class="px-2.5 py-1 rounded-md border border-gray-200 text-xs font-medium text-gray-700 hover:border-primary hover:text-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.article-categories.destroy', $item) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-medium text-red-600 hover:bg-red-50 cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-xs text-gray-400">Belum ada kategori artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($categories->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50/50">{{ $categories->links() }}</div>
    @endif
</div>
@endsection
