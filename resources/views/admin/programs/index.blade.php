@extends('layouts.admin')

@section('title', 'Program & Kurikulum')
@section('subtitle', 'Kelola program unggulan, kurikulum nasional-pesantren, dan ekstrakurikuler')

@section('actions')
    <a href="{{ route('admin.programs.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-[#144718]">
        <span class="material-symbols-outlined text-[16px]">add</span>
        <span>Tambah Program</span>
    </a>
@endsection

@section('content')
<div class="rounded-xl bg-white border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-start text-[13px]">
            <thead class="bg-gray-50/90 border-b border-gray-200 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-start">Nama Program</th>
                    <th class="px-4 py-3 text-start">Jenis</th>
                    <th class="px-4 py-3 text-start">Badge</th>
                    <th class="px-4 py-3 text-start">Unggulan</th>
                    <th class="px-4 py-3 text-start">Urutan</th>
                    <th class="px-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($programs as $item)
                    <tr class="hover:bg-gray-50/70">
                        <td class="px-4 py-3.5 font-semibold text-gray-900">{{ $item->getTranslation('title', 'id') }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap"><span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-xs font-semibold">{{ ucfirst($item->type) }}</span></td>
                        <td class="px-4 py-3.5 text-xs text-gray-500 whitespace-nowrap">{{ $item->badge_label ?: '-' }}</td>
                        <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                            @if ($item->is_featured)
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 font-semibold">Unggulan</span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-xs tabular-nums text-gray-600 whitespace-nowrap">{{ $item->order }}</td>
                        <td class="px-4 py-3.5 text-end whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.programs.edit', $item) }}" class="px-2.5 py-1 rounded-md border border-gray-200 text-xs font-medium text-gray-700 hover:border-primary hover:text-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.programs.destroy', $item) }}" onsubmit="return confirm('Hapus program ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-medium text-red-600 hover:bg-red-50 cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-xs text-gray-400">Belum ada data program.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($programs->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50/50">{{ $programs->links() }}</div>
    @endif
</div>
@endsection
