@extends('layouts.admin')

@section('title', $user->exists ? 'Edit Akun Staf' : 'Tambah Akun Staf')

@section('content')
<form method="POST"
      action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
      class="max-w-2xl space-y-6">
    @csrf
    @if ($user->exists) @method('PUT') @endif

    <div class="rounded-2xl bg-surface border border-border-subtle p-5 sm:p-6 space-y-4 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Nama Lengkap <span class="text-red-600">*</span></label>
                <input name="name" type="text" required value="{{ old('name', $user->name) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Alamat Email <span class="text-red-600">*</span></label>
                <input name="email" type="email" required value="{{ old('email', $user->email) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1.5">Role Hak Akses <span class="text-red-600">*</span></label>
            <select name="role" required class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                @foreach (\App\Models\User::ROLE_LABELS as $key => $label)
                    <option value="{{ $key }}" @selected(old('role', $user->role) === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <p class="text-[11px] text-on-surface-muted mt-1.5">
                Super Admin: akses penuh termasuk manajemen akun. Operator TU: data master &amp; profil sekolah. Humas: artikel, kategori &amp; prestasi. Layanan: alumni, FAQ, saran &amp; survei.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-border-subtle">
            <div>
                <label class="block text-xs font-semibold mb-1.5">
                    Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '*' }}
                </label>
                <input name="password" type="password" @if(!$user->exists) required @endif
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Konfirmasi Password</label>
                <input name="password_confirmation" type="password" @if(!$user->exists) required @endif
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
        </div>

        @if ($user->id !== auth()->id())
            <div class="pt-1">
                <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true)) class="rounded text-primary">
                    <span>Akun Aktif (Dapat Masuk ke Panel Admin)</span>
                </label>
            </div>
        @endif
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-semibold hover:bg-surface-alabaster">Batal</a>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:opacity-90 cursor-pointer">
            {{ $user->exists ? 'Simpan Perubahan' : 'Buat Akun' }}
        </button>
    </div>
</form>
@endsection
