@extends('layouts.admin')

@section('title', 'Akun & Role Staf')
@section('subtitle', 'Kelola hak akses operator TU, tim Humas, dan admin layanan publik')

@section('actions')
    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-[#144718]">
        <span class="material-symbols-outlined text-[16px]">person_add</span>
        <span>Tambah Akun Staf</span>
    </a>
@endsection

@section('content')
<div class="rounded-xl bg-white border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-start text-[13px]">
            <thead class="bg-gray-50/90 border-b border-gray-200 text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                <tr>
                    <th class="px-4 py-3 text-start">Nama &amp; Email</th>
                    <th class="px-4 py-3 text-start">Role Hak Akses</th>
                    <th class="px-4 py-3 text-start">Status</th>
                    <th class="px-4 py-3 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($users as $item)
                    <tr class="hover:bg-gray-50/70">
                        <td class="px-4 py-3.5">
                            <p class="font-semibold text-gray-900">{{ $item->name }} @if($item->id === auth()->id())<span class="text-[10px] text-primary font-bold">(Anda)</span>@endif</p>
                            <p class="text-xs text-gray-500">{{ $item->email }}</p>
                        </td>
                        <td class="px-4 py-3.5 text-xs font-semibold text-primary whitespace-nowrap">{{ \App\Models\User::ROLE_LABELS[$item->role] ?? $item->role }}</td>
                        <td class="px-4 py-3.5 text-xs whitespace-nowrap">
                            @if ($item->is_active)
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold">Aktif</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 rounded-md bg-red-50 text-red-700 font-semibold">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-end whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.users.edit', $item) }}" class="px-2.5 py-1 rounded-md border border-gray-200 text-xs font-medium text-gray-700 hover:border-primary hover:text-primary">Edit</a>
                                @if ($item->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $item) }}" onsubmit="return confirm('Hapus akun operator ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-md text-xs font-medium text-red-600 hover:bg-red-50 cursor-pointer">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-xs text-gray-400">Belum ada akun operator.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($users->hasPages())
        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50/50">{{ $users->links() }}</div>
    @endif
</div>
@endsection
