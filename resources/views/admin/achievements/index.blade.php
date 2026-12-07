@extends('layouts.admin')

@section('title', 'Prestasi Siswa')
@section('subtitle', 'Kelola pencapaian lomba akademik, non-akademik, dan sorotan Hall of Fame')

@section('actions')
    <a href="{{ route('admin.achievements.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-[#144718]">
        <span class="material-symbols-outlined text-[16px]">add</span>
        <span>Tambah Prestasi</span>
    </a>
@endsection

@section('content')
<div class="rounded-xl bg-white border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-start text-[13px]">
            <thead class="bg-gray-50/90 border-b border-gray-200 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-start">Judul &amp; Siswa</th>
                    <th class="px-4 py-3 text-start">Peringkat &amp; Tingkat</th>
                    <th class="px-4 py-3 text-start">Tahun</th>
                    <th class="px-4 py-3 text-start">Hall of Fame</th>
                    <th class="px-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($achievements as $item)
                    <tr class="hover:bg-gray-50/70">
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->image_url }}" alt="{{ $item->getTranslation('title', 'id') }}" class="w-12 h-9 rounded-md object-cover border border-gray-200 shrink-0">
                                <div class="min-w-0">
                                    <p class="font-semibold text-gray-900">{{ $item->getTranslation('title', 'id') }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->student_name }} {{ $item->student_class ? '('.$item->student_class.')' : '' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-xs whitespace-nowrap">{{ $item->rank }} &bull; <span class="font-semibold text-primary">{{ ucfirst($item->level) }}</span></td>
                        <td class="px-4 py-3.5 text-xs tabular-nums whitespace-nowrap">{{ $item->year }}</td>
                        <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                            @if ($item->is_featured)
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 font-semibold">Sorotan</span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-end whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.achievements.edit', $item) }}" class="px-2.5 py-1 rounded-md border border-gray-200 text-xs font-medium text-gray-700 hover:border-primary hover:text-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.achievements.destroy', $item) }}" onsubmit="return confirm('Hapus prestasi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-medium text-red-600 hover:bg-red-50 cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-xs text-gray-400">Belum ada data prestasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($achievements->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50/50">{{ $achievements->links() }}</div>
    @endif
</div>
@endsection
