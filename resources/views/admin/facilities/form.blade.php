@extends('layouts.admin')

@section('title', $facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas')

@section('content')
<form method="POST"
      action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
      enctype="multipart/form-data"
      class="space-y-6">
    @csrf
    @if ($facility->exists) @method('PUT') @endif

    <div class="rounded-2xl bg-surface border border-border-subtle p-5 sm:p-6 space-y-4 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kategori <span class="text-red-600">*</span></label>
                <select name="category" required class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                    @foreach (['akademik' => 'Akademik', 'ibadah' => 'Ibadah', 'asrama' => 'Asrama', 'olahraga' => 'Olahraga'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('category', $facility->category) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Jumlah Unit <span class="text-red-600">*</span></label>
                <input name="quantity" type="number" min="1" required value="{{ old('quantity', $facility->quantity ?? 1) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Urutan Tampil</label>
                <input name="order" type="number" min="0" value="{{ old('order', $facility->order ?? 0) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
        </div>

        <x-admin.image-upload name="image" label="Foto Fasilitas" :currentUrl="$facility->exists ? $facility->image_url : null" :hasCurrent="(bool) $facility->image" />
    </div>

    <x-admin.translatable-tabs title="Nama & Deskripsi Fasilitas (3 Bahasa)">
        @foreach (['id', 'en', 'ar'] as $loc)
            <x-slot :name="$loc">
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Nama Fasilitas ({{ strtoupper($loc) }}) @if($loc === 'id')<span class="text-red-600">*</span>@endif</label>
                    <input name="name[{{ $loc }}]" type="text" @if($loc === 'id') required @endif
                           value="{{ old("name.{$loc}", $facility->getTranslation('name', $loc, false)) }}"
                           class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Deskripsi ({{ strtoupper($loc) }}) @if($loc === 'id')<span class="text-red-600">*</span>@endif</label>
                    <textarea name="description[{{ $loc }}]" rows="3" @if($loc === 'id') required @endif
                              class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">{{ old("description.{$loc}", $facility->getTranslation('description', $loc, false)) }}</textarea>
                </div>
            </x-slot>
        @endforeach
    </x-admin.translatable-tabs>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.facilities.index') }}" class="px-4 py-2.5 rounded-xl border border-border-subtle text-sm font-semibold text-on-surface-muted hover:text-on-surface">Batal</a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-on-primary text-sm font-semibold hover:opacity-90 cursor-pointer">Simpan Fasilitas</button>
    </div>
</form>
@endsection
