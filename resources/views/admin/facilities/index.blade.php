@extends('layouts.admin')

@section('title', 'Sarana & Prasarana')
@section('subtitle', 'Kelola fasilitas akademik, ibadah, asrama, dan olahraga sekolah')

@section('actions')
    <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-[#144718]">
        <span class="material-symbols-outlined text-[16px]">add</span>
        <span>Tambah Fasilitas</span>
    </a>
@endsection

@section('content')
<div class="rounded-xl bg-white border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-start text-[13px]">
            <thead class="bg-gray-50/90 border-b border-gray-200 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-start">Foto &amp; Nama</th>
                    <th class="px-4 py-3 text-start">Kategori</th>
                    <th class="px-4 py-3 text-start">Jumlah</th>
                    <th class="px-4 py-3 text-start">Urutan</th>
                    <th class="px-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($facilities as $item)
                    <tr class="hover:bg-gray-50/70">
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->image_url }}" alt="{{ $item->getTranslation('name', 'id') }}" class="w-12 h-9 rounded-md object-cover border border-gray-200 shrink-0">
                                <span class="font-semibold text-gray-900">{{ $item->getTranslation('name', 'id') }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap"><span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-xs font-semibold">{{ ucfirst($item->category) }}</span></td>
                        <td class="px-4 py-3.5 text-xs tabular-nums text-gray-600 whitespace-nowrap">{{ $item->quantity }}</td>
                        <td class="px-4 py-3.5 text-xs tabular-nums text-gray-600 whitespace-nowrap">{{ $item->order }}</td>
                        <td class="px-4 py-3.5 text-end whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.facilities.edit', $item) }}" class="px-2.5 py-1 rounded-md border border-gray-200 text-xs font-medium text-gray-700 hover:border-primary hover:text-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.facilities.destroy', $item) }}" onsubmit="return confirm('Hapus fasilitas ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-medium text-red-600 hover:bg-red-50 cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-xs text-gray-400">Belum ada data fasilitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($facilities->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50/50">{{ $facilities->links() }}</div>
    @endif
</div>
@endsection
