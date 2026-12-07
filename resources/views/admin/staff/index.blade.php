@extends('layouts.admin')

@section('title', 'Guru & Tenaga Kependidikan')
@section('subtitle', 'Kelola data pimpinan, dewan guru, dan staf kependidikan')

@section('actions')
    <a href="{{ route('admin.staff.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-[#144718]">
        <span class="material-symbols-outlined text-[16px]">add</span>
        <span>Tambah Guru / Tendik</span>
    </a>
@endsection

@section('content')
<div class="flex flex-wrap gap-1.5">
    @foreach (['' => 'Semua', 'pimpinan' => 'Pimpinan', 'guru' => 'Dewan Guru', 'tendik' => 'Tendik'] as $k => $lbl)
        <a href="{{ route('admin.staff.index', array_filter(['category' => $k])) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ $category === $k ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300' }}">
            {{ $lbl }}
        </a>
    @endforeach
</div>

<div class="rounded-xl bg-white border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-start text-[13px]">
            <thead class="bg-gray-50/90 border-b border-gray-200 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-start">Foto &amp; Nama</th>
                    <th class="px-4 py-3 text-start">Jabatan</th>
                    <th class="px-4 py-3 text-start">Kategori</th>
                    <th class="px-4 py-3 text-start">Urutan</th>
                    <th class="px-4 py-3 text-start">Status</th>
                    <th class="px-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($staffs as $item)
                    <tr class="hover:bg-gray-50/70">
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-9 h-9 rounded-full object-cover object-top border border-gray-200 shrink-0">
                                <div class="min-w-0">
                                    <p class="font-semibold text-gray-900">{{ $item->name }}</p>
                                    @if ($item->nip_nuptk)
                                        <p class="text-xs text-gray-500 tabular-nums">{{ $item->nip_nuptk }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-gray-600">{{ $item->getTranslation('position', 'id') }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap"><span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-xs font-semibold">{{ ucfirst($item->category) }}</span></td>
                        <td class="px-4 py-3.5 text-xs tabular-nums text-gray-600 whitespace-nowrap">{{ $item->order }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-md text-xs font-semibold {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-end whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.staff.edit', $item) }}" class="px-2.5 py-1 rounded-md border border-gray-200 text-xs font-medium text-gray-700 hover:border-primary hover:text-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.staff.destroy', $item) }}" onsubmit="return confirm('Hapus data staf ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-medium text-red-600 hover:bg-red-50 cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-xs text-gray-400">Belum ada data guru &amp; tendik.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($staffs->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50/50">{{ $staffs->links() }}</div>
    @endif
</div>
@endsection
