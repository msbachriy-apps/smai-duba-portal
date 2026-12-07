<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $adminMeta = \Illuminate\Support\Facades\Cache::remember('public.profile.identitas', 3600, function () {
            return \App\Models\SchoolProfile::where('key', 'identitas')->first()?->meta ?? [];
        });
        $adminMeta = is_array($adminMeta) ? $adminMeta : [];
        $adminLogoUrl = !empty($adminMeta['logo_path']) ? asset('storage/' . $adminMeta['logo_path']) : asset('images/logo-smai.png');
    @endphp
    <title>@yield('title', 'Dashboard') | SIMS SMA Al-Itsbatiyah DUBA</title>
    <link rel="icon" type="image/png" href="{{ $adminLogoUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
        [x-cloak] { display: none !important; }
        .font-arabic, .font-arabic input, .font-arabic textarea { font-family: 'IBM Plex Sans Arabic', sans-serif !important; }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    @stack('head')
</head>
<body class="bg-[#F5F7F6] font-sans text-gray-900 antialiased" x-data="{ sidebarOpen: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 8">
@php
    $authUser = auth()->user();
    $pendingAlumniCount = \App\Models\AlumniTracer::where('is_approved', false)->count();
    $newFeedbackCount = \App\Models\Feedback::where('status', 'baru')->count();
    $roleLabel = \App\Models\User::ROLE_LABELS[$authUser?->role ?? 'operator_tu'] ?? 'Operator';
    $initials = collect(explode(' ', trim($authUser?->name ?? 'AD')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<div class="min-h-screen flex overflow-x-clip">
    {{-- Mobile Backdrop --}}
    <div x-show="sidebarOpen"
         x-cloak
         x-transition.opacity
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-gray-950/50 backdrop-blur-[1px] lg:hidden"></div>

    {{-- Sidebar (#102E13) --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 start-0 z-50 w-64 bg-[#102E13] text-white flex flex-col border-e border-white/10 transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:shrink-0">
        {{-- Brand Header --}}
        <div class="h-14 px-4 flex items-center justify-between border-b border-white/10 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                <img src="{{ $adminLogoUrl }}" alt="Logo" class="w-8 h-8 object-contain shrink-0">
                <div class="min-w-0">
                    <p class="text-[13px] font-bold text-white tracking-tight truncate leading-tight">SIMS Al-Itsbatiyah</p>
                    <p class="text-[11px] text-[#C9A227] truncate leading-tight">Darul Ulum Banyuanyar</p>
                </div>
            </a>
            <button type="button" @click="sidebarOpen = false" class="lg:hidden text-white/60 hover:text-white p-1 rounded-lg">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden px-3 py-3 space-y-3 text-[13px]">
            {{-- 1. Utama --}}
            <div>
                <p class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-white/40">Utama</p>
                <a href="{{ route('admin.dashboard') }}"
                   class="relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-white/12 text-white font-semibold' : 'text-white/70 hover:bg-white/6 hover:text-white' }}">
                    @if (request()->routeIs('admin.dashboard'))
                        <span class="absolute start-0 top-1.5 bottom-1.5 w-[3px] rounded-e bg-[#C9A227]"></span>
                    @endif
                    <span class="material-symbols-outlined text-[18px] {{ request()->routeIs('admin.dashboard') ? 'text-[#C9A227]' : 'text-white/55' }}">dashboard</span>
                    <span>Dashboard Eksekutif</span>
                </a>
            </div>

            {{-- 2. Halaman & Identitas --}}
            @if ($authUser?->hasRole(['super_admin', 'operator_tu']))
                <div>
                    <p class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-white/40">Halaman &amp; Identitas</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('admin.settings.edit') }}"
                           class="relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-white/12 text-white font-semibold' : 'text-white/70 hover:bg-white/6 hover:text-white' }}">
                            @if (request()->routeIs('admin.settings.*'))
                                <span class="absolute start-0 top-1.5 bottom-1.5 w-[3px] rounded-e bg-[#C9A227]"></span>
                            @endif
                            <span class="material-symbols-outlined text-[18px] {{ request()->routeIs('admin.settings.*') ? 'text-[#C9A227]' : 'text-white/55' }}">tune</span>
                            <span>Pengaturan Umum</span>
                        </a>
                        <a href="{{ route('admin.school-profiles.edit') }}"
                           class="relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.school-profiles.*') ? 'bg-white/12 text-white font-semibold' : 'text-white/70 hover:bg-white/6 hover:text-white' }}">
                            @if (request()->routeIs('admin.school-profiles.*'))
                                <span class="absolute start-0 top-1.5 bottom-1.5 w-[3px] rounded-e bg-[#C9A227]"></span>
                            @endif
                            <span class="material-symbols-outlined text-[18px] {{ request()->routeIs('admin.school-profiles.*') ? 'text-[#C9A227]' : 'text-white/55' }}">account_balance</span>
                            <span>Profil Sekolah</span>
                        </a>
                    </div>
                </div>

                {{-- 3. Data Master --}}
                <div>
                    <p class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-white/40">Data Master</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('admin.staff.index') }}"
                           class="relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.staff.*') ? 'bg-white/12 text-white font-semibold' : 'text-white/70 hover:bg-white/6 hover:text-white' }}">
                            @if (request()->routeIs('admin.staff.*'))
                                <span class="absolute start-0 top-1.5 bottom-1.5 w-[3px] rounded-e bg-[#C9A227]"></span>
                            @endif
                            <span class="material-symbols-outlined text-[18px] {{ request()->routeIs('admin.staff.*') ? 'text-[#C9A227]' : 'text-white/55' }}">badge</span>
                            <span>Guru &amp; Tendik</span>
                        </a>
                        <a href="{{ route('admin.facilities.index') }}"
                           class="relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.facilities.*') ? 'bg-white/12 text-white font-semibold' : 'text-white/70 hover:bg-white/6 hover:text-white' }}">
                            @if (request()->routeIs('admin.facilities.*'))
                                <span class="absolute start-0 top-1.5 bottom-1.5 w-[3px] rounded-e bg-[#C9A227]"></span>
                            @endif
                            <span class="material-symbols-outlined text-[18px] {{ request()->routeIs('admin.facilities.*') ? 'text-[#C9A227]' : 'text-white/55' }}">apartment</span>
                            <span>Sarana &amp; Prasarana</span>
                        </a>
                        <a href="{{ route('admin.programs.index') }}"
                           class="relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.programs.*') ? 'bg-white/12 text-white font-semibold' : 'text-white/70 hover:bg-white/6 hover:text-white' }}">
                            @if (request()->routeIs('admin.programs.*'))
                                <span class="absolute start-0 top-1.5 bottom-1.5 w-[3px] rounded-e bg-[#C9A227]"></span>
                            @endif
                            <span class="material-symbols-outlined text-[18px] {{ request()->routeIs('admin.programs.*') ? 'text-[#C9A227]' : 'text-white/55' }}">menu_book</span>
                            <span>Program &amp; Kurikulum</span>
                        </a>
                    </div>
                </div>
            @endif

            {{-- 4. Publikasi & Prestasi --}}
            @if ($authUser?->hasRole(['super_admin', 'operator_tu', 'humas']))
                <div>
                    <p class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-white/40">Publikasi &amp; Prestasi</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('admin.achievements.index') }}"
                           class="relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.achievements.*') ? 'bg-white/12 text-white font-semibold' : 'text-white/70 hover:bg-white/6 hover:text-white' }}">
                            @if (request()->routeIs('admin.achievements.*'))
                                <span class="absolute start-0 top-1.5 bottom-1.5 w-[3px] rounded-e bg-[#C9A227]"></span>
                            @endif
                            <span class="material-symbols-outlined text-[18px] {{ request()->routeIs('admin.achievements.*') ? 'text-[#C9A227]' : 'text-white/55' }}">emoji_events</span>
                            <span>Prestasi Siswa</span>
                        </a>
                        <a href="{{ route('admin.articles.index') }}"
                           class="relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.articles.*') ? 'bg-white/12 text-white font-semibold' : 'text-white/70 hover:bg-white/6 hover:text-white' }}">
                            @if (request()->routeIs('admin.articles.*'))
                                <span class="absolute start-0 top-1.5 bottom-1.5 w-[3px] rounded-e bg-[#C9A227]"></span>
                            @endif
                            <span class="material-symbols-outlined text-[18px] {{ request()->routeIs('admin.articles.*') ? 'text-[#C9A227]' : 'text-white/55' }}">newspaper</span>
                            <span>Artikel &amp; Berita</span>
                        </a>
                        <a href="{{ route('admin.article-categories.index') }}"
                           class="relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.article-categories.*') ? 'bg-white/12 text-white font-semibold' : 'text-white/70 hover:bg-white/6 hover:text-white' }}">
                            @if (request()->routeIs('admin.article-categories.*'))
                                <span class="absolute start-0 top-1.5 bottom-1.5 w-[3px] rounded-e bg-[#C9A227]"></span>
                            @endif
                            <span class="material-symbols-outlined text-[18px] {{ request()->routeIs('admin.article-categories.*') ? 'text-[#C9A227]' : 'text-white/55' }}">label</span>
                            <span>Kategori Artikel</span>
                        </a>
                    </div>
                </div>
            @endif

            {{-- 5. Layanan & Alumni --}}
            @if ($authUser?->hasRole(['super_admin', 'operator_tu', 'layanan']))
                <div>
                    <p class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-white/40">Layanan &amp; Alumni</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('admin.alumni-tracers.index') }}"
                           class="relative flex items-center justify-between gap-2 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.alumni-tracers.*') ? 'bg-white/12 text-white font-semibold' : 'text-white/70 hover:bg-white/6 hover:text-white' }}">
                            @if (request()->routeIs('admin.alumni-tracers.*'))
                                <span class="absolute start-0 top-1.5 bottom-1.5 w-[3px] rounded-e bg-[#C9A227]"></span>
                            @endif
                            <span class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-[18px] {{ request()->routeIs('admin.alumni-tracers.*') ? 'text-[#C9A227]' : 'text-white/55' }}">school</span>
                                <span>Jejak Alumni</span>
                            </span>
                            @if ($pendingAlumniCount > 0)
                                <span class="px-1.5 py-0.5 rounded-md bg-[#C9A227] text-gray-950 text-[10px] font-bold tabular-nums leading-none">{{ $pendingAlumniCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.faqs.index') }}"
                           class="relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.faqs.*') ? 'bg-white/12 text-white font-semibold' : 'text-white/70 hover:bg-white/6 hover:text-white' }}">
                            @if (request()->routeIs('admin.faqs.*'))
                                <span class="absolute start-0 top-1.5 bottom-1.5 w-[3px] rounded-e bg-[#C9A227]"></span>
                            @endif
                            <span class="material-symbols-outlined text-[18px] {{ request()->routeIs('admin.faqs.*') ? 'text-[#C9A227]' : 'text-white/55' }}">help</span>
                            <span>FAQ Layanan</span>
                        </a>
                        <a href="{{ route('admin.feedback.index') }}"
                           class="relative flex items-center justify-between gap-2 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.feedback.*') ? 'bg-white/12 text-white font-semibold' : 'text-white/70 hover:bg-white/6 hover:text-white' }}">
                            @if (request()->routeIs('admin.feedback.*'))
                                <span class="absolute start-0 top-1.5 bottom-1.5 w-[3px] rounded-e bg-[#C9A227]"></span>
                            @endif
                            <span class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-[18px] {{ request()->routeIs('admin.feedback.*') ? 'text-[#C9A227]' : 'text-white/55' }}">inbox</span>
                                <span>Keluhan &amp; Saran</span>
                            </span>
                            @if ($newFeedbackCount > 0)
                                <span class="px-1.5 py-0.5 rounded-md bg-red-500 text-white text-[10px] font-bold tabular-nums leading-none">{{ $newFeedbackCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.surveys.index') }}"
                           class="relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.surveys.*') ? 'bg-white/12 text-white font-semibold' : 'text-white/70 hover:bg-white/6 hover:text-white' }}">
                            @if (request()->routeIs('admin.surveys.*'))
                                <span class="absolute start-0 top-1.5 bottom-1.5 w-[3px] rounded-e bg-[#C9A227]"></span>
                            @endif
                            <span class="material-symbols-outlined text-[18px] {{ request()->routeIs('admin.surveys.*') ? 'text-[#C9A227]' : 'text-white/55' }}">star</span>
                            <span>Survei Kepuasan</span>
                        </a>
                    </div>
                </div>
            @endif

            {{-- 6. Manajemen Sistem --}}
            @if ($authUser?->hasRole('super_admin'))
                <div>
                    <p class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-white/40">Sistem</p>
                    <a href="{{ route('admin.users.index') }}"
                       class="relative flex items-center gap-2.5 px-3 py-1.5 rounded-lg transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-white/12 text-white font-semibold' : 'text-white/70 hover:bg-white/6 hover:text-white' }}">
                        @if (request()->routeIs('admin.users.*'))
                            <span class="absolute start-0 top-1.5 bottom-1.5 w-[3px] rounded-e bg-[#C9A227]"></span>
                        @endif
                        <span class="material-symbols-outlined text-[18px] {{ request()->routeIs('admin.users.*') ? 'text-[#C9A227]' : 'text-white/55' }}">manage_accounts</span>
                        <span>Pengguna &amp; Hak Akses</span>
                    </a>
                </div>
            @endif
        </nav>

        {{-- Sidebar Footer --}}
        <div class="p-3 border-t border-white/10 shrink-0">
            <a href="{{ route('home', ['locale' => 'id']) }}" target="_blank" rel="noopener noreferrer"
               class="flex items-center justify-between px-3 py-1.5 rounded-lg text-xs font-medium text-white/75 hover:bg-white/8 hover:text-white transition-colors">
                <span>Lihat Website Publik</span>
                <span class="material-symbols-outlined text-[16px]">open_in_new</span>
            </a>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Top Header --}}
        <header :class="scrolled ? 'shadow-xs border-gray-200' : 'border-gray-200/80'"
                class="sticky top-0 z-30 h-14 bg-white/95 backdrop-blur-md border-b px-4 sm:px-6 flex items-center justify-between gap-4 transition-shadow duration-150">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" @click="sidebarOpen = true" aria-label="Buka menu"
                        class="lg:hidden p-1.5 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-100">
                    <span class="material-symbols-outlined text-[20px]">menu</span>
                </button>
                <div class="min-w-0">
                    <h1 class="text-sm sm:text-base font-bold text-gray-900 truncate">@yield('title', 'Dashboard')</h1>
                </div>
            </div>

            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                <div class="hidden sm:flex items-center gap-2.5">
                    <div class="text-end">
                        <p class="text-xs font-semibold text-gray-900 leading-tight">{{ $authUser?->name }}</p>
                        <p class="text-[11px] text-primary font-medium leading-tight">{{ $roleLabel }}</p>
                    </div>
                    <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary text-xs font-bold flex items-center justify-center border border-primary/15">
                        {{ $initials }}
                    </span>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            title="Keluar"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-gray-200 text-xs font-medium text-gray-600 hover:text-red-600 hover:border-red-200 hover:bg-red-50 transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">logout</span>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        {{-- Page Body --}}
        <main class="flex-1 p-4 sm:p-6 max-w-[1360px] w-full mx-auto space-y-5">
            {{-- Page Subheader --}}
            @hasSection('subtitle')
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <p class="text-xs sm:text-sm text-gray-500">@yield('subtitle')</p>
                    @hasSection('actions')
                        <div class="shrink-0">@yield('actions')</div>
                    @endif
                </div>
            @endif

            {{-- Flash Alerts --}}
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show"
                     class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-sm font-medium text-emerald-800 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-emerald-600">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-900">
                        <span class="material-symbols-outlined text-[16px]">close</span>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div x-data="{ show: true }" x-show="show"
                     class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm font-medium text-red-800 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[18px] text-red-600">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-red-600 hover:text-red-900">
                        <span class="material-symbols-outlined text-[16px]">close</span>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-700">
                    <p class="font-semibold mb-1">Terdapat kesalahan pada isian formulir:</p>
                    <ul class="list-disc ps-5 text-xs space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
