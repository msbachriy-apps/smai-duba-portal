@extends('layouts.admin')

@section('title', $alumnus->exists ? 'Edit Data Alumni' : 'Tambah Data Alumni')

@section('content')
<form method="POST"
      action="{{ $alumnus->exists ? route('admin.alumni-tracers.update', $alumnus) : route('admin.alumni-tracers.store') }}"
      enctype="multipart/form-data"
      class="space-y-6">
    @csrf
    @if ($alumnus->exists) @method('PUT') @endif

    <div class="rounded-2xl bg-surface border border-border-subtle p-5 sm:p-6 space-y-4 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Nama Lengkap <span class="text-red-600">*</span></label>
                <input name="full_name" type="text" required value="{{ old('full_name', $alumnus->full_name) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Tahun Lulus <span class="text-red-600">*</span></label>
                <input name="graduation_year" type="number" min="2014" required value="{{ old('graduation_year', $alumnus->graduation_year) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Status Saat Ini <span class="text-red-600">*</span></label>
                <select name="current_status" required class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                    @foreach (['kuliah' => 'Kuliah / Mahasiswa', 'kerja' => 'Bekerja / Profesional', 'wirausaha' => 'Wirausaha', 'pesantren' => 'Mengabdi / Pesantren', 'lainnya' => 'Lainnya'] as $k => $v)
                        @php
                            $currentStatusVal = $alumnus->current_status === 'bekerja' ? 'kerja' : $alumnus->current_status;
                        @endphp
                        <option value="{{ $k }}" @selected(old('current_status', $currentStatusVal) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">No. Telepon / WhatsApp</label>
                <input name="phone" type="text" value="{{ old('phone', $alumnus->phone) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Email</label>
                <input name="email" type="email" value="{{ old('email', $alumnus->email) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Jenjang Pendidikan</label>
                <input name="education_level" type="text" value="{{ old('education_level', $alumnus->education_level) }}" placeholder="S1 / S2 / S3 / Ma'had Aly"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kampus / Lembaga (Pendidikan)</label>
                <input name="education_institution" type="text" value="{{ old('education_institution', $alumnus->education_institution) }}" placeholder="Contoh: UIN Sunan Ampel / UGM"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Jurusan / Prodi (Pendidikan)</label>
                <input name="education_major" type="text" value="{{ old('education_major', $alumnus->education_major) }}" placeholder="Contoh: Ilmu Filsafat"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Nama Instansi / Usaha / Kampus Utama</label>
                <input name="institution_name" type="text" value="{{ old('institution_name', $alumnus->institution_name) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Jurusan / Jabatan</label>
                <input name="major_or_role" type="text" value="{{ old('major_or_role', $alumnus->major_or_role) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Domisili / Alamat</label>
                <input name="address" type="text" value="{{ old('address', $alumnus->address) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-6 pt-1">
            <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                <input type="checkbox" name="is_approved" value="1" @checked(old('is_approved', $alumnus->is_approved)) class="rounded text-primary">
                <span>Disetujui (Tampil di Direktori Alumni)</span>
            </label>
            <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $alumnus->is_featured)) class="rounded text-primary">
                <span>Sorotan Beranda (Testimoni Pilihan)</span>
            </label>
        </div>

        <x-admin.image-upload name="photo" label="Foto Profil Alumni" :currentUrl="$alumnus->exists ? $alumnus->photo_url : null" :hasCurrent="(bool) $alumnus->photo" />
    </div>

    <x-admin.translatable-tabs title="Testimoni Alumni (3 Bahasa)">
        @foreach (['id', 'en', 'ar'] as $loc)
            <x-slot :name="$loc">
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Testimoni ({{ strtoupper($loc) }})</label>
                    <textarea name="testimonial[{{ $loc }}]" rows="4"
                              class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">{{ old("testimonial.{$loc}", $alumnus->getTranslation('testimonial', $loc, false)) }}</textarea>
                </div>
            </x-slot>
        @endforeach
    </x-admin.translatable-tabs>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.alumni-tracers.index') }}" class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-semibold hover:bg-surface-alabaster">Batal</a>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:opacity-90 cursor-pointer">
            {{ $alumnus->exists ? 'Simpan Perubahan' : 'Tambah Alumni' }}
        </button>
    </div>
</form>
@endsection
