@extends('layouts.admin')

@section('title', $faq->exists ? 'Edit FAQ' : 'Tambah FAQ')

@section('content')
<form method="POST"
      action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}"
      class="space-y-6">
    @csrf
    @if ($faq->exists) @method('PUT') @endif

    <div class="rounded-2xl bg-surface border border-border-subtle p-5 sm:p-6 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1.5">Kategori <span class="text-red-600">*</span></label>
                <select name="category" required class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                    @foreach (['ppdb' => 'PPDB / Pendaftaran', 'akademik' => 'Akademik & Kurikulum', 'pesantren' => 'Kehidupan Pesantren', 'biaya' => 'Pembiayaan', 'umum' => 'Umum'] as $k => $v)
                        <option value="{{ $k }}" @selected(old('category', $faq->category) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1.5">Urutan Tampil</label>
                <input name="order" type="number" min="0" value="{{ old('order', $faq->order ?? 0) }}"
                       class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
            </div>
            <div class="flex items-end pb-2">
                <label class="inline-flex items-center gap-2 text-xs font-semibold cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $faq->is_active ?? true)) class="rounded text-primary">
                    <span>Aktif (Tampil di Publik)</span>
                </label>
            </div>
        </div>
    </div>

    <x-admin.translatable-tabs title="Pertanyaan & Jawaban (3 Bahasa)">
        @foreach (['id', 'en', 'ar'] as $loc)
            <x-slot :name="$loc">
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Pertanyaan ({{ strtoupper($loc) }}) @if($loc === 'id')<span class="text-red-600">*</span>@endif</label>
                    <input name="question[{{ $loc }}]" type="text" @if($loc === 'id') required @endif
                           value="{{ old("question.{$loc}", $faq->getTranslation('question', $loc, false)) }}"
                           class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1.5">Jawaban ({{ strtoupper($loc) }}) @if($loc === 'id')<span class="text-red-600">*</span>@endif</label>
                    <textarea name="answer[{{ $loc }}]" rows="4" @if($loc === 'id') required @endif
                              class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-sm focus:border-primary focus:bg-surface focus:outline-none">{{ old("answer.{$loc}", $faq->getTranslation('answer', $loc, false)) }}</textarea>
                </div>
            </x-slot>
        @endforeach
    </x-admin.translatable-tabs>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.faqs.index') }}" class="px-4 py-2 rounded-xl border border-border-subtle text-xs font-semibold hover:bg-surface-alabaster">Batal</a>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:opacity-90 cursor-pointer">
            {{ $faq->exists ? 'Simpan Perubahan' : 'Tambah FAQ' }}
        </button>
    </div>
</form>
@endsection
