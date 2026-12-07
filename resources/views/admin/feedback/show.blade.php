@extends('layouts.admin')

@section('title', 'Detail Keluhan & Saran')
@section('subtitle', 'Catat tindak lanjut dan perbarui status penanganan')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 rounded-xl bg-white border border-gray-200 p-5 sm:p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-gray-100">
            <div>
                <h2 class="text-base font-bold text-gray-900">{{ $feedback->sender_name ?: 'Anonim' }}</h2>
                <p class="text-xs text-gray-500 capitalize">{{ str_replace('_', ' ', $feedback->sender_role) }} &bull; Kategori: {{ $feedback->category }} &bull; {{ $feedback->created_at?->format('d M Y, H:i') }}</p>
            </div>
            <span class="px-2.5 py-1 rounded-md text-xs font-semibold {{ $feedback->status === 'selesai' ? 'bg-emerald-50 text-emerald-700' : ($feedback->status === 'diproses' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }}">
                {{ $feedback->status === 'selesai' ? 'Selesai' : ($feedback->status === 'diproses' ? 'Diproses' : 'Baru') }}
            </span>
        </div>

        <div class="text-sm leading-relaxed text-gray-800 whitespace-pre-line">{{ $feedback->message }}</div>
    </div>

    <div class="rounded-xl bg-white border border-gray-200 p-5 sm:p-6">
        <h3 class="text-sm font-semibold text-gray-900 mb-4">Tindak Lanjut Operator</h3>
        <form method="POST" action="{{ route('admin.feedback.update', $feedback) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Status Penanganan</label>
                <select name="status" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">
                    <option value="baru" @selected(old('status', $feedback->status) === 'baru')>Baru</option>
                    <option value="diproses" @selected(old('status', $feedback->status) === 'diproses')>Sedang Diproses</option>
                    <option value="selesai" @selected(old('status', $feedback->status) === 'selesai')>Selesai Ditindaklanjuti</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Catatan Tindak Lanjut Internal</label>
                <textarea name="admin_notes" rows="5" placeholder="Tulis ringkasan penanganan atau arahan..."
                          class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/15">{{ old('admin_notes', $feedback->admin_notes) }}</textarea>
            </div>
            <div class="flex items-center justify-between pt-2">
                <a href="{{ route('admin.feedback.index') }}" class="text-xs font-semibold text-gray-500 hover:text-primary">&larr; Kembali</a>
                <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-[#144718] cursor-pointer">Simpan Status</button>
            </div>
        </form>
    </div>
</div>
@endsection
