@extends('layouts.admin')

@section('title', 'Tracer Alumni & Testimoni')
@section('subtitle', 'Moderasi pendaftaran alumni baru dan kelola testimoni yang tampil di publik')

@section('actions')
    <a href="{{ route('admin.alumni-tracers.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-[#144718]">
        <span class="material-symbols-outlined text-[16px]">add</span>
        <span>Tambah Alumni</span>
    </a>
@endsection

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-1.5">
        <a href="{{ route('admin.alumni-tracers.index') }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ !request('status') ? 'bg-gray-900 text-white border-gray-900' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300' }}">
            Semua
        </a>
        <a href="{{ route('admin.alumni-tracers.index', ['status' => 'pending']) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ request('status') === 'pending' ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-gray-600 border-gray-200 hover:border-amber-400' }}">
            Pending ({{ $pendingCount }})
        </a>
        <a href="{{ route('admin.alumni-tracers.index', ['status' => 'approved']) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors {{ request('status') === 'approved' ? 'bg-primary text-white border-primary' : 'bg-white text-gray-600 border-gray-200 hover:border-primary' }}">
            Disetujui
        </a>
    </div>

    <form method="GET" action="{{ route('admin.alumni-tracers.index') }}" class="flex items-center gap-2 w-full md:w-auto">
        @if (request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / instansi..."
               class="w-full sm:w-56 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs focus:border-primary focus:outline-none">
        <button type="submit" class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white text-xs font-semibold text-gray-700 hover:border-primary cursor-pointer shrink-0">Cari</button>
    </form>
</div>

<div x-data="{ selected: [] }" class="space-y-3">
    <form method="POST" action="{{ route('admin.alumni-tracers.bulk-approve') }}" x-show="selected.length > 0" x-cloak
          class="flex items-center justify-between gap-3 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-2.5 text-xs">
        @csrf
        <template x-for="id in selected" :key="id">
            <input type="hidden" name="ids[]" :value="id">
        </template>
        <span class="font-semibold text-emerald-800"><span x-text="selected.length"></span> data alumni dipilih</span>
        <button type="submit" class="px-3.5 py-1.5 rounded-md bg-primary text-white font-semibold hover:bg-[#144718] cursor-pointer">
            Setujui Massal
        </button>
    </form>

    <div class="rounded-xl bg-white border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-[13px]">
                <thead class="bg-gray-50/90 border-b border-gray-200 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-4 py-3 w-10">
                            <input type="checkbox"
                                   @change="selected = $event.target.checked ? @json($alumni->pluck('id')->values()) : []"
                                   class="rounded border-gray-300 text-primary">
                        </th>
                        <th class="px-4 py-3 text-start">Alumni</th>
                        <th class="px-4 py-3 text-start">Angkatan &amp; Status</th>
                        <th class="px-4 py-3 text-start">Instansi / Aktivitas</th>
                        <th class="px-4 py-3 text-start">Moderasi</th>
                        <th class="px-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($alumni as $item)
                        <tr class="hover:bg-gray-50/70">
                            <td class="px-4 py-3.5">
                                <input type="checkbox" value="{{ $item->id }}" x-model="selected" class="rounded border-gray-300 text-primary">
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $item->photo_url }}" alt="{{ $item->full_name }}" class="w-9 h-9 rounded-full object-cover border border-gray-200 shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-semibold text-gray-900 truncate">{{ $item->full_name }}</p>
                                        <p class="text-xs text-gray-500 truncate">{{ $item->email ?? $item->phone ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                                <p class="font-semibold text-gray-800 tabular-nums">Lulus {{ $item->graduation_year }}</p>
                                <p class="text-gray-500 capitalize">{{ $item->current_status }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <p class="font-medium text-gray-800">{{ $item->institution_name ?? '-' }}</p>
                                <p class="text-gray-500">{{ $item->major_or_role ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                                @if ($item->is_approved)
                                    <span class="inline-flex px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold">Disetujui</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 font-semibold">Pending</span>
                                @endif
                                @if ($item->is_featured)
                                    <span class="inline-flex px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 font-semibold ms-1">Sorotan</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-end whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <form method="POST" action="{{ route('admin.alumni-tracers.toggle-approve', $item) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 rounded-md border text-xs font-semibold cursor-pointer {{ $item->is_approved ? 'border-amber-200 text-amber-700 hover:bg-amber-50' : 'border-emerald-200 bg-emerald-50/60 text-emerald-700 hover:bg-emerald-100' }}">
                                            {{ $item->is_approved ? 'Tarik' : 'Setujui' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.alumni-tracers.edit', $item) }}" class="px-2.5 py-1 rounded-md border border-gray-200 text-xs font-medium text-gray-700 hover:border-primary hover:text-primary">Edit</a>
                                    <form method="POST" action="{{ route('admin.alumni-tracers.destroy', $item) }}" onsubmit="return confirm('Hapus data alumni ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-medium text-red-600 hover:bg-red-50 cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-xs text-gray-400">Tidak ada data alumni.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($alumni->hasPages())
            <div class="px-4 py-3 border-t border-gray-200 bg-gray-50/50">{{ $alumni->links() }}</div>
        @endif
    </div>
</div>
@endsection
