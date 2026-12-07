@extends('layouts.admin')

@section('title', 'Rekap Survei Pelayanan')
@section('subtitle', 'Statistik kepuasan pengajaran, fasilitas, dan pelayanan sekolah')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="rounded-xl bg-white border border-gray-200 p-4 sm:p-5">
        <p class="text-xs font-medium text-gray-500">Rata-rata Keseluruhan</p>
        <p class="text-2xl font-bold text-primary mt-1.5 tabular-nums">{{ number_format($avgOverall, 2) }} <span class="text-xs font-normal text-gray-400">/ 5.00 ({{ $total }} responden)</span></p>
    </div>
    <div class="rounded-xl bg-white border border-gray-200 p-4 sm:p-5">
        <p class="text-xs font-medium text-gray-500">Kualitas Pengajaran</p>
        <p class="text-2xl font-bold text-gray-900 mt-1.5 tabular-nums">{{ number_format($avgTeaching, 2) }} <span class="text-xs font-normal text-gray-400">/ 5.00</span></p>
    </div>
    <div class="rounded-xl bg-white border border-gray-200 p-4 sm:p-5">
        <p class="text-xs font-medium text-gray-500">Sarana &amp; Fasilitas</p>
        <p class="text-2xl font-bold text-gray-900 mt-1.5 tabular-nums">{{ number_format($avgFacility, 2) }} <span class="text-xs font-normal text-gray-400">/ 5.00</span></p>
    </div>
    <div class="rounded-xl bg-white border border-gray-200 p-4 sm:p-5">
        <p class="text-xs font-medium text-gray-500">Pelayanan Sekolah</p>
        <p class="text-2xl font-bold text-gray-900 mt-1.5 tabular-nums">{{ number_format($avgService, 2) }} <span class="text-xs font-normal text-gray-400">/ 5.00</span></p>
    </div>
</div>

<div class="rounded-xl bg-white border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-start text-[13px]">
            <thead class="bg-gray-50/90 border-b border-gray-200 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-start">Peran Responden</th>
                    <th class="px-4 py-3 text-start">Pengajaran</th>
                    <th class="px-4 py-3 text-start">Fasilitas</th>
                    <th class="px-4 py-3 text-start">Pelayanan</th>
                    <th class="px-4 py-3 text-start">Saran / Masukan</th>
                    <th class="px-4 py-3 text-start">Tanggal</th>
                    <th class="px-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($surveys as $item)
                    <tr class="hover:bg-gray-50/70">
                        <td class="px-4 py-3.5 text-xs font-semibold capitalize whitespace-nowrap">{{ str_replace('_', ' ', $item->respondent_role) }}</td>
                        <td class="px-4 py-3.5 text-xs tabular-nums whitespace-nowrap">{{ $item->rating_teaching }} / 5</td>
                        <td class="px-4 py-3.5 text-xs tabular-nums whitespace-nowrap">{{ $item->rating_facility }} / 5</td>
                        <td class="px-4 py-3.5 text-xs tabular-nums whitespace-nowrap">{{ $item->rating_service }} / 5</td>
                        <td class="px-4 py-3.5 text-xs text-gray-700 max-w-md">{{ $item->suggestion ?: '-' }}</td>
                        <td class="px-4 py-3.5 text-xs text-gray-500 whitespace-nowrap tabular-nums">{{ $item->created_at?->format('d M Y') }}</td>
                        <td class="px-4 py-3.5 text-end whitespace-nowrap">
                            <form method="POST" action="{{ route('admin.surveys.destroy', $item) }}" onsubmit="return confirm('Hapus entri survei ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-medium text-red-600 hover:bg-red-50 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-xs text-gray-400">Belum ada responden survei.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($surveys->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50/50">{{ $surveys->links() }}</div>
    @endif
</div>
@endsection
