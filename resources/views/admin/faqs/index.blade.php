@extends('layouts.admin')

@section('title', 'FAQ Sekolah & PPDB')
@section('subtitle', 'Pertanyaan yang sering diajukan dalam 3 bahasa')

@section('actions')
    <a href="{{ route('admin.faqs.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-[#144718]">
        <span class="material-symbols-outlined text-[16px]">add</span>
        <span>Tambah FAQ</span>
    </a>
@endsection

@section('content')
<div class="rounded-xl bg-white border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-start text-[13px]">
            <thead class="bg-gray-50/90 border-b border-gray-200 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-start">Pertanyaan</th>
                    <th class="px-4 py-3 text-start">Kategori</th>
                    <th class="px-4 py-3 text-start">Urutan</th>
                    <th class="px-4 py-3 text-start">Status</th>
                    <th class="px-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($faqs as $item)
                    <tr class="hover:bg-gray-50/70">
                        <td class="px-4 py-3.5">
                            <p class="font-semibold text-gray-900">{{ $item->getTranslation('question', 'id') }}</p>
                            <p class="text-xs text-gray-500 line-clamp-1">{{ Str::limit(strip_tags($item->getTranslation('answer', 'id')), 90) }}</p>
                        </td>
                        <td class="px-4 py-3.5 text-xs uppercase font-semibold text-gray-600 whitespace-nowrap">{{ $item->category }}</td>
                        <td class="px-4 py-3.5 text-xs tabular-nums text-gray-600 whitespace-nowrap">{{ $item->order }}</td>
                        <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                            @if ($item->is_active)
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold">Aktif</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-gray-100 text-gray-600 font-semibold">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-end whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.faqs.edit', $item) }}" class="px-2.5 py-1 rounded-md border border-gray-200 text-xs font-medium text-gray-700 hover:border-primary hover:text-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.faqs.destroy', $item) }}" onsubmit="return confirm('Hapus FAQ ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-medium text-red-600 hover:bg-red-50 cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-xs text-gray-400">Belum ada FAQ.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($faqs->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50/50">{{ $faqs->links() }}</div>
    @endif
</div>
@endsection
