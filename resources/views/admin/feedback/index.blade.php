@extends('layouts.admin')

@section('title', 'Keluhan & Saran Publik')
@section('subtitle', 'Pantau dan tindak lanjuti aspirasi wali santri, siswa, dan masyarakat')

@section('content')
<div class="flex flex-wrap items-center gap-1.5">
    <a href="{{ route('admin.feedback.index') }}"
       class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ !request('status') ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300' }}">
        Semua
    </a>
    <a href="{{ route('admin.feedback.index', ['status' => 'baru']) }}"
       class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ request('status') === 'baru' ? 'bg-red-600 text-white border-red-600' : 'bg-white text-gray-600 border-gray-200 hover:border-red-300' }}">
        Baru ({{ $newCount }})
    </a>
    <a href="{{ route('admin.feedback.index', ['status' => 'diproses']) }}"
       class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ request('status') === 'diproses' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-gray-600 border-gray-200 hover:border-amber-300' }}">
        Diproses
    </a>
    <a href="{{ route('admin.feedback.index', ['status' => 'selesai']) }}"
       class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ request('status') === 'selesai' ? 'bg-primary text-white border-primary' : 'bg-white text-gray-600 border-gray-200 hover:border-primary' }}">
        Selesai
    </a>
</div>

<div class="rounded-xl bg-white border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-start text-[13px]">
            <thead class="bg-gray-50/90 border-b border-gray-200 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-start">Pengirim</th>
                    <th class="px-4 py-3 text-start">Kategori &amp; Pesan</th>
                    <th class="px-4 py-3 text-start">Status</th>
                    <th class="px-4 py-3 text-start">Tanggal</th>
                    <th class="px-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($feedbacks as $item)
                    <tr class="hover:bg-gray-50/70">
                        <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                            <p class="font-semibold text-gray-900">{{ $item->sender_name ?: 'Anonim' }}</p>
                            <p class="text-gray-500 capitalize">{{ str_replace('_', ' ', $item->sender_role) }}</p>
                        </td>
                        <td class="px-4 py-3.5 text-xs">
                            <span class="inline-flex px-2 py-0.5 rounded bg-gray-100 text-gray-700 font-semibold uppercase text-[10px] mb-1">{{ $item->category }}</span>
                            <p class="text-gray-800 line-clamp-2 max-w-md">{{ $item->message }}</p>
                        </td>
                        <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                            @if ($item->status === 'baru')
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-red-50 text-red-700 font-semibold">Baru</span>
                            @elseif ($item->status === 'diproses')
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 font-semibold">Diproses</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold">Selesai</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-xs text-gray-500 whitespace-nowrap tabular-nums">{{ $item->created_at?->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3.5 text-end whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                @if ($item->status !== 'selesai')
                                    <form method="POST" action="{{ route('admin.feedback.quick-status', $item) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" class="px-2.5 py-1 rounded-md border border-emerald-200 bg-emerald-50/60 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 cursor-pointer">Selesai</button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.feedback.show', $item) }}" class="px-2.5 py-1 rounded-md border border-gray-200 text-xs font-medium text-gray-700 hover:border-primary hover:text-primary">Detail</a>
                                <form method="POST" action="{{ route('admin.feedback.destroy', $item) }}" onsubmit="return confirm('Hapus pesan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-medium text-red-600 hover:bg-red-50 cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-xs text-gray-400">Belum ada keluhan atau saran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($feedbacks->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50/50">{{ $feedbacks->links() }}</div>
    @endif
</div>
@endsection
