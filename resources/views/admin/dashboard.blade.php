@extends('layouts.admin')

@section('title', 'Dashboard Eksekutif')
@section('subtitle', 'Ringkasan operasional portal sekolah, layanan publik, dan moderasi alumni')

@section('content')
    {{-- 4 KPI Strip --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="rounded-xl bg-white border border-gray-200 p-4 sm:p-5">
            <div class="flex items-center justify-between text-gray-500">
                <span class="text-xs font-medium">Artikel Terbit</span>
                <span class="material-symbols-outlined text-[18px] text-primary/70">newspaper</span>
            </div>
            <p class="text-2xl font-bold text-gray-900 mt-2 tabular-nums tracking-tight">{{ $publishedArticles }}</p>
            <p class="text-xs text-gray-500 mt-1">Dari {{ $totalArticles }} total artikel</p>
        </div>

        <div class="rounded-xl bg-white border border-gray-200 p-4 sm:p-5">
            <div class="flex items-center justify-between text-gray-500">
                <span class="text-xs font-medium">Prestasi Siswa</span>
                <span class="material-symbols-outlined text-[18px] text-amber-600/80">emoji_events</span>
            </div>
            <p class="text-2xl font-bold text-gray-900 mt-2 tabular-nums tracking-tight">{{ $totalAchievements }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ $featuredAchievements }} di Hall of Fame</p>
        </div>

        <div class="rounded-xl bg-white border border-gray-200 p-4 sm:p-5">
            <div class="flex items-center justify-between text-gray-500">
                <span class="text-xs font-medium">Alumni Terverifikasi</span>
                <span class="material-symbols-outlined text-[18px] text-primary/70">school</span>
            </div>
            <p class="text-2xl font-bold text-gray-900 mt-2 tabular-nums tracking-tight">{{ $approvedAlumni }}</p>
            <p class="text-xs mt-1 {{ $pendingAlumniCount > 0 ? 'text-amber-700 font-semibold' : 'text-gray-500' }}">
                {{ $pendingAlumniCount > 0 ? "{$pendingAlumniCount} menunggu persetujuan" : 'Semua sudah dimoderasi' }}
            </p>
        </div>

        <div class="rounded-xl bg-white border border-gray-200 p-4 sm:p-5">
            <div class="flex items-center justify-between text-gray-500">
                <span class="text-xs font-medium">Kepuasan Layanan</span>
                <span class="material-symbols-outlined text-[18px] text-amber-500">star</span>
            </div>
            <p class="text-2xl font-bold text-gray-900 mt-2 tabular-nums tracking-tight">
                {{ number_format($avgOverall, 2) }} <span class="text-xs font-normal text-gray-400">/ 5.00</span>
            </p>
            <p class="text-xs mt-1 {{ $newFeedbackCount > 0 ? 'text-red-600 font-semibold' : 'text-gray-500' }}">
                {{ $surveyCount }} survei &bull; {{ $newFeedbackCount }} aspirasi baru
            </p>
        </div>
    </div>

    {{-- Charts --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5">
        <div class="rounded-xl bg-white border border-gray-200 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-gray-900">Sebaran Status Alumni Terverifikasi</h2>
                <span class="text-[11px] text-gray-400 font-medium">Total {{ $approvedAlumni }}</span>
            </div>
            <div class="h-60 flex items-center justify-center">
                <canvas id="alumniDistributionChart"></canvas>
            </div>
        </div>

        <div class="rounded-xl bg-white border border-gray-200 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-gray-900">Rata-Rata Skor Kepuasan Layanan</h2>
                <span class="text-[11px] text-gray-400 font-medium">Skala 1–5</span>
            </div>
            <div class="h-60">
                <canvas id="surveySatisfactionChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Quick Moderation Queues --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5">
        {{-- Pending Alumni --}}
        <div class="rounded-xl bg-white border border-gray-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold text-gray-900">Antrian Moderasi Alumni</h2>
                    <p class="text-xs text-gray-500">5 kiriman terbaru berstatus pending</p>
                </div>
                @if (auth()->user()?->hasRole(['super_admin', 'operator_tu', 'layanan']))
                    <a href="{{ route('admin.alumni-tracers.index') }}" class="text-xs font-semibold text-primary hover:underline shrink-0">Kelola &rarr;</a>
                @endif
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($pendingAlumni as $item)
                    <div class="px-5 py-3 flex items-center justify-between gap-3 hover:bg-gray-50/70">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $item->full_name }}</p>
                            <p class="text-xs text-gray-500 truncate">Angkatan {{ $item->graduation_year }} &bull; {{ ucfirst($item->current_status) }} {{ $item->institution_name ? '— '.$item->institution_name : '' }}</p>
                        </div>
                        @if (auth()->user()?->hasRole(['super_admin', 'operator_tu', 'layanan']))
                            <form method="POST" action="{{ route('admin.alumni-tracers.toggle-approve', $item) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-[#144718] shrink-0 cursor-pointer">
                                    Setujui
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="px-5 py-8 text-xs text-gray-400 text-center">Semua data alumni telah dimoderasi.</p>
                @endforelse
            </div>
        </div>

        {{-- New Feedback --}}
        <div class="rounded-xl bg-white border border-gray-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-gray-200 flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold text-gray-900">Aspirasi &amp; Keluhan Terbaru</h2>
                    <p class="text-xs text-gray-500">5 pesan terbaru berstatus Baru</p>
                </div>
                @if (auth()->user()?->hasRole(['super_admin', 'operator_tu', 'layanan']))
                    <a href="{{ route('admin.feedback.index') }}" class="text-xs font-semibold text-primary hover:underline shrink-0">Kelola &rarr;</a>
                @endif
            </div>
            <div class="divide-y divide-gray-100">
                @forelse ($newFeedbacks as $fb)
                    <div class="px-5 py-3 flex items-start justify-between gap-3 hover:bg-gray-50/70">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $fb->sender_name ?: 'Anonim' }} <span class="text-xs font-normal text-gray-500">({{ ucfirst(str_replace('_', ' ', $fb->sender_role)) }})</span></p>
                            <p class="text-xs text-gray-500 line-clamp-1 mt-0.5">{{ $fb->message }}</p>
                        </div>
                        @if (auth()->user()?->hasRole(['super_admin', 'operator_tu', 'layanan']))
                            <a href="{{ route('admin.feedback.show', $fb) }}" class="px-2.5 py-1 rounded-lg border border-gray-200 text-xs font-medium text-gray-700 hover:border-primary hover:text-primary shrink-0">
                                Tinjau
                            </a>
                        @endif
                    </div>
                @empty
                    <p class="px-5 py-8 text-xs text-gray-400 text-center">Tidak ada aspirasi baru yang menunggu tindak lanjut.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') return;
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
        Chart.defaults.color = '#6B7280';

        new Chart(document.getElementById('alumniDistributionChart'), {
            type: 'doughnut',
            data: {
                labels: ['Kuliah', 'Bekerja', 'Wirausaha', 'Pesantren'],
                datasets: [{
                    data: @json(array_values($alumniChart)),
                    backgroundColor: ['#1B5E20', '#7D4E3D', '#C9A227', '#8BC34A'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, padding: 14, font: { size: 11 } } }
                }
            }
        });

        new Chart(document.getElementById('surveySatisfactionChart'), {
            type: 'bar',
            data: {
                labels: ['Pengajaran', 'Fasilitas', 'Pelayanan'],
                datasets: [{
                    label: 'Skor Rata-Rata',
                    data: [@json($avgTeaching), @json($avgFacility), @json($avgService)],
                    backgroundColor: ['#1B5E20', '#C9A227', '#7D4E3D'],
                    borderRadius: 6,
                    barPercentage: 0.55
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, max: 5, grid: { color: '#F3F4F6' }, border: { display: false } },
                    x: { grid: { display: false }, border: { display: false } }
                },
                plugins: { legend: { display: false } }
            }
        });
    });
</script>
@endpush
