@extends('layouts.app')

@section('title', __('nav_achievements') . ' — ' . __('school_name'))

@section('content')
    @php
        $currentLocale = app()->getLocale();
        $akademikCount = $achievements->where('category', 'akademik')->count();
        $nonAkademikCount = $achievements->where('category', 'non_akademik')->count();
        $nasionalProvinsiCount = $stats['nasional'] + $stats['provinsi'];
    @endphp

    {{-- 2. Page Header & Overlapping Achievement Stats Strip --}}
    <section class="relative overflow-hidden bg-primary krawangan-gold-dark text-on-primary pt-14 pb-24 lg:pt-20 lg:pb-28">
        <svg class="hidden lg:block absolute end-12 top-1/2 -translate-y-1/2 w-64 h-64 opacity-10 pointer-events-none" viewBox="0 0 100 100" fill="none" aria-hidden="true">
            <rect x="20" y="20" width="60" height="60" stroke="#C9A227" stroke-width="1.5"></rect>
            <rect x="20" y="20" width="60" height="60" transform="rotate(45 50 50)" stroke="#FFFFFF" stroke-width="1.5"></rect>
            <circle cx="50" cy="50" r="18" stroke="#C9A227" stroke-width="1.2"></circle>
        </svg>

        <div class="relative z-10 max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl flex flex-col gap-3 text-start">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-label-md text-on-footer-muted">
                <a href="{{ route('home', ['locale' => $currentLocale]) }}" class="hover:text-on-primary transition-colors">{{ __('nav_home') }}</a>
                <span aria-hidden="true">/</span>
                <span class="text-on-primary">{{ __('nav_achievements') }}</span>
            </nav>
            <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold leading-tight tracking-tight text-on-primary text-balance max-w-3xl">
                {{ __('ach_hero_title') }}
            </h1>
            <p class="text-body-lg text-on-footer-muted max-w-2xl text-pretty">
                {{ __('ach_hero_subtitle') }}
            </p>
        </div>
    </section>

    {{-- Overlapping Visual Achievement Dashboard --}}
    @php
        $achTotal = (int) ($stats['total'] ?? 0);
        $achSafe = max(1, $achTotal);
        $nasProvPct = $achTotal > 0 ? round(($nasionalProvinsiCount / $achSafe) * 100) : 0;
        $akademikPct = $achTotal > 0 ? round(($akademikCount / $achSafe) * 100) : 0;
        $nonAkademikPct = $achTotal > 0 ? round(($nonAkademikCount / $achSafe) * 100) : 0;
    @endphp
    <section aria-label="Statistik Prestasi" class="relative z-20 -mt-10 sm:-mt-14 pb-section-md">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl">
            <div class="rounded-2xl bg-surface border border-border-subtle shadow-lg p-5 sm:p-6 lg:p-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                    {{-- Start: Radial Total Prestasi Showcase --}}
                    <div class="lg:col-span-4 flex flex-col sm:flex-row items-center gap-4 sm:gap-5 text-center sm:text-start">
                        <div class="relative w-24 h-24 shrink-0">
                            <svg viewBox="0 0 100 100" class="w-full h-full -rotate-90" aria-hidden="true">
                                <circle cx="50" cy="50" r="40" fill="none" stroke="currentColor" stroke-width="10" class="text-surface-alabaster" />
                                <circle cx="50" cy="50" r="40" fill="none" stroke="#1B5E20" stroke-width="10"
                                        stroke-dasharray="251.33" stroke-dashoffset="0" stroke-linecap="round" />
                                <circle cx="50" cy="50" r="40" fill="none" stroke="#C9A227" stroke-width="10"
                                        stroke-dasharray="{{ number_format(($nasProvPct / 100) * 251.33, 2, '.', '') }} 251.33"
                                        stroke-dashoffset="0" stroke-linecap="round" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-2xl font-extrabold text-primary tabular-nums leading-none">{{ $achTotal }}</span>
                            </div>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-terracotta">
                                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">emoji_events</span>
                                <span>{{ __('ach_stat_badge') }}</span>
                            </span>
                            <h2 class="text-title-lg font-bold text-on-surface leading-snug">{{ __('ach_stat_total_title') }}</h2>
                            <p class="text-xs text-on-surface-muted">{{ $nasProvPct }}% {{ __('ach_stat_nasional') }}</p>
                        </div>
                    </div>

                    {{-- End: 3 Fluid Metric Progress Cards --}}
                    <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-4 text-start">
                        {{-- Metric 1: Nasional & Provinsi --}}
                        <div class="rounded-xl bg-surface-alabaster/80 border border-border-subtle p-4 flex flex-col justify-between gap-3 hover:border-terracotta/40 transition-colors">
                            <div class="flex items-center justify-between gap-2">
                                <span class="w-9 h-9 rounded-lg bg-terracotta-soft text-terracotta flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">military_tech</span>
                                </span>
                                <span class="px-2 py-0.5 rounded-full bg-terracotta-soft text-terracotta text-[11px] font-bold tabular-nums">{{ $nasProvPct }}%</span>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <span class="text-2xl md:text-3xl font-bold text-terracotta tabular-nums leading-tight">{{ $nasionalProvinsiCount }}</span>
                                <span class="text-xs font-medium text-on-surface-muted leading-snug">{{ __('ach_stat_nasional') }}</span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-surface overflow-hidden border border-border-subtle/60">
                                <div class="h-full rounded-full bg-terracotta transition-all duration-500" style="width: {{ $nasProvPct }}%"></div>
                            </div>
                        </div>

                        {{-- Metric 2: Akademik & Sains --}}
                        <div class="rounded-xl bg-surface-alabaster/80 border border-border-subtle p-4 flex flex-col justify-between gap-3 hover:border-primary/40 transition-colors">
                            <div class="flex items-center justify-between gap-2">
                                <span class="w-9 h-9 rounded-lg bg-primary-container text-primary flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">science</span>
                                </span>
                                <span class="px-2 py-0.5 rounded-full bg-primary-container text-primary text-[11px] font-bold tabular-nums">{{ $akademikPct }}%</span>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <span class="text-2xl md:text-3xl font-bold text-primary tabular-nums leading-tight">{{ $akademikCount }}</span>
                                <span class="text-xs font-medium text-on-surface-muted leading-snug">{{ __('ach_stat_akademik') }}</span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-surface overflow-hidden border border-border-subtle/60">
                                <div class="h-full rounded-full bg-primary transition-all duration-500" style="width: {{ $akademikPct }}%"></div>
                            </div>
                        </div>

                        {{-- Metric 3: Seni, Dakwah & Olahraga --}}
                        <div class="rounded-xl bg-surface-alabaster/80 border border-border-subtle p-4 flex flex-col justify-between gap-3 hover:border-gold-accent/60 transition-colors">
                            <div class="flex items-center justify-between gap-2">
                                <span class="w-9 h-9 rounded-lg bg-gold-accent/20 text-on-surface flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">palette</span>
                                </span>
                                <span class="px-2 py-0.5 rounded-full bg-gold-accent/20 text-on-surface text-[11px] font-bold tabular-nums">{{ $nonAkademikPct }}%</span>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <span class="text-2xl md:text-3xl font-bold text-on-surface tabular-nums leading-tight">{{ $nonAkademikCount }}</span>
                                <span class="text-xs font-medium text-on-surface-muted leading-snug">{{ __('ach_stat_nonakademik') }}</span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-surface overflow-hidden border border-border-subtle/60">
                                <div class="h-full rounded-full bg-gold-accent transition-all duration-500" style="width: {{ $nonAkademikPct }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div x-data="{ selected: null }">
    {{-- 3. Featured Highlight: Hall of Fame / Sorotan Prestasi Terbaik (on #FAFAF8) --}}
    @if ($hallOfFame->isNotEmpty())
        <section id="prestasi-unggulan" class="bg-surface-alabaster py-section-md lg:py-section-lg border-y border-border-subtle">
            <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl">
                <div class="flex flex-col gap-2 mb-10 text-start">
                    <div class="inline-flex items-center gap-2">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <rect x="5" y="5" width="14" height="14" stroke="#C9A227" stroke-width="1.6"></rect>
                            <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" stroke="#1B5E20" stroke-width="1.4"></rect>
                        </svg>
                        <span class="text-label-md text-terracotta uppercase tracking-widest">HALL OF FAME</span>
                    </div>
                    <h2 class="text-headline-lg-mobile md:text-headline-lg text-on-surface">Sorotan Prestasi Terbaik</h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
                    @foreach ($hallOfFame->take(2) as $index => $item)
                        @php
                            $hofPayload = [
                                'title' => $item->title,
                                'student' => $item->student_name . ' (' . $item->student_class . ')',
                                'rank' => $item->localized_rank,
                                'level' => __('level_' . $item->level),
                                'category' => __('cat_' . $item->category),
                                'year' => $item->year,
                                'description' => $item->description,
                                'image_url' => $item->image_url,
                            ];
                        @endphp
                        <article @click="selected = @js($hofPayload)"
                                 role="button"
                                 tabindex="0"
                                 @keydown.enter.prevent="selected = @js($hofPayload)"
                                 class="group cursor-pointer h-full rounded-2xl bg-surface border border-border-subtle p-6 flex flex-col sm:flex-row gap-6 items-center shadow-sm text-start transition hover:border-primary/50 hover:shadow-md">
                            <div class="w-full sm:w-52 shrink-0 rounded-t-full rounded-b-2xl overflow-hidden border-2 {{ $index === 0 ? 'border-gold-accent/60' : 'border-terracotta/60' }}">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" decoding="async" class="w-full h-56 object-cover transition-transform duration-300 group-hover:scale-105">
                            </div>
                            <div class="flex flex-col gap-3">
                                <span class="inline-flex self-start px-3 py-1 rounded-full {{ $index === 0 ? 'bg-gold-accent text-on-surface' : 'bg-terracotta text-on-terracotta' }} text-label-md">
                                    {{ $item->localized_rank }} {{ __('ach_level_word') }} {{ __('level_' . $item->level) }} &bull; {{ __('cat_' . $item->category) }}
                                </span>
                                <h3 class="text-title-lg text-on-surface group-hover:text-primary transition-colors">{{ $item->title }}</h3>
                                <p class="text-body-md text-on-surface-muted text-pretty">
                                    <strong>{{ $item->student_name }} ({{ $item->student_class }})</strong> &bull; {{ $item->year }} &mdash; {{ $item->description }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 4. Interactive Filter & Directory of Achievements --}}
    <section id="direktori-prestasi" class="bg-surface py-section-md lg:py-section-lg"
             x-data="{ category: 'all', level: 'all', year: 'all', search: '' }">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl flex flex-col gap-10">
            {{-- Filter Control Bar --}}
            <div class="rounded-2xl bg-surface border border-border-subtle shadow-sm p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex flex-col gap-4">
                    {{-- Row 1: Kategori --}}
                    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter Kategori Prestasi">
                        <span class="text-label-md text-on-surface-subtle me-2">{{ __('ach_label_category') }}</span>
                        @foreach (['all' => __('ach_filter_all_categories'), 'akademik' => __('cat_akademik'), 'non_akademik' => __('cat_non_akademik')] as $catKey => $catLabel)
                            <button type="button"
                                    @click="category = '{{ $catKey }}'"
                                    :class="category === '{{ $catKey }}' ? 'bg-primary text-on-primary' : 'bg-surface-alabaster border border-border-subtle text-on-surface-muted hover:text-primary'"
                                    class="px-4 py-1.5 rounded-full text-label-md transition-colors">
                                {{ $catLabel }}
                            </button>
                        @endforeach
                    </div>

                    {{-- Row 2: Tingkatan Prestasi --}}
                    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter Tingkatan Prestasi">
                        <span class="text-label-md text-on-surface-subtle me-2">{{ __('ach_label_level') }}</span>
                        @foreach (['all' => __('ach_filter_all_levels'), 'internasional' => __('level_internasional'), 'nasional' => __('level_nasional'), 'provinsi' => __('level_provinsi'), 'kabupaten' => __('level_kabupaten')] as $lvlKey => $lvlLabel)
                            <button type="button"
                                    @click="level = '{{ $lvlKey }}'"
                                    :class="level === '{{ $lvlKey }}' ? 'bg-terracotta text-on-terracotta' : 'bg-surface-alabaster border border-border-subtle text-on-surface-muted hover:text-terracotta'"
                                    class="px-4 py-1.5 rounded-full text-label-md transition-colors">
                                {{ $lvlLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Right Side: Search + Year Dropdown --}}
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                    <div class="relative">
                        <span class="material-symbols-outlined text-[18px] text-on-surface-subtle absolute start-3.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                        <input type="search"
                               x-model="search"
                               placeholder="{{ __('ach_search_placeholder') }}"
                               aria-label="{{ __('ach_search_placeholder') }}"
                               class="w-full sm:w-64 ps-10 pe-4 py-2.5 rounded-lg border border-border-subtle bg-surface-alabaster text-body-md text-on-surface placeholder:text-on-surface-subtle focus:border-primary focus:outline-none">
                    </div>
                    <select x-model="year"
                            aria-label="Filter Tahun Prestasi"
                            class="px-4 py-2.5 rounded-lg border border-border-subtle bg-surface-alabaster text-label-md text-on-surface focus:border-primary focus:outline-none">
                        <option value="all">{{ __('ach_filter_all_years') }}</option>
                        @foreach ($years as $y)
                            <option value="{{ $y }}">{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- 3-Column Achievement Cards Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($achievements as $achievement)
                    @php
                        $levelBadge = match ($achievement->level) {
                            'nasional', 'internasional' => 'bg-gold-accent text-on-surface',
                            'provinsi' => 'bg-primary text-on-primary',
                            default => 'bg-terracotta text-on-terracotta',
                        };
                        $isNonAkademik = $achievement->category === 'non_akademik';
                        $achPayload = [
                            'title' => $achievement->title,
                            'student' => $achievement->student_name . ' (' . $achievement->student_class . ')',
                            'rank' => $achievement->localized_rank,
                            'level' => __('level_' . $achievement->level),
                            'category' => __('cat_' . $achievement->category),
                            'year' => $achievement->year,
                            'description' => $achievement->description,
                            'image_url' => $achievement->image_url,
                        ];
                    @endphp
                    <article x-show="(category === 'all' || category === '{{ $achievement->category }}') &&
                                      (level === 'all' || level === '{{ $achievement->level }}') &&
                                      (year === 'all' || year === '{{ $achievement->year }}') &&
                                      (search === '' || '{{ strtolower($achievement->title . ' ' . $achievement->student_name) }}'.includes(search.toLowerCase()))"
                             x-transition
                             @click="selected = @js($achPayload)"
                             role="button"
                             tabindex="0"
                             @keydown.enter.prevent="selected = @js($achPayload)"
                             class="group cursor-pointer h-full rounded-2xl bg-surface border border-border-subtle overflow-hidden shadow-sm flex flex-col text-start transition hover:border-primary/50 hover:shadow-md">
                        <div class="relative overflow-hidden">
                            <img src="{{ $achievement->image_url }}" alt="{{ $achievement->title }}" loading="lazy" decoding="async" class="w-full aspect-[16/10] object-cover transition-transform duration-300 group-hover:scale-105">
                            <span class="absolute top-3 end-3 px-3 py-1 rounded-full text-label-md shadow-sm {{ $levelBadge }}">
                                {{ __('level_' . $achievement->level) }}
                            </span>
                        </div>
                        <div class="p-6 flex flex-col gap-3 flex-1 justify-between">
                            <div class="flex flex-col gap-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-label-md {{ $isNonAkademik ? 'bg-terracotta-soft text-terracotta' : 'bg-primary-container text-primary' }}">
                                        {{ __('cat_' . $achievement->category) }}
                                    </span>
                                    <span class="text-label-md text-on-surface-subtle tabular-nums">{{ $achievement->year }}</span>
                                </div>
                                <h3 class="text-title-md text-on-surface group-hover:text-primary transition-colors">{{ $achievement->title }}</h3>
                            </div>
                            <div class="pt-3 border-t border-border-subtle flex items-center justify-between">
                                <span class="text-body-md text-on-surface-muted">{{ $achievement->student_name }} &bull; {{ $achievement->student_class }}</span>
                                <span class="material-symbols-outlined text-[18px] {{ $achievement->level === 'nasional' ? 'text-gold-accent' : ($isNonAkademik ? 'text-terracotta' : 'text-primary') }}" aria-hidden="true">workspace_premium</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Modal Detail Prestasi --}}
    <div x-show="selected"
         x-cloak
         x-transition.opacity
         @keydown.escape.window="selected = null"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/55 p-4 backdrop-blur-xs">
        <div @click.outside="selected = null"
             class="w-full max-w-lg overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-xl text-start">
            <template x-if="selected">
                <div>
                    <img :src="selected.image_url" :alt="selected.title" class="aspect-video w-full object-cover">
                    <div class="p-6 flex flex-col gap-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-full bg-gold-accent text-on-surface text-label-md" x-text="selected.rank + ' • ' + selected.level"></span>
                            <span class="text-label-md text-on-surface-subtle tabular-nums" x-text="selected.category + ' • ' + selected.year"></span>
                        </div>
                        <h3 class="text-title-lg text-on-surface" x-text="selected.title"></h3>
                        <p class="text-label-md text-primary" x-text="selected.student"></p>
                        <p class="text-body-md text-on-surface-muted leading-relaxed" x-text="selected.description"></p>
                        <div class="pt-3 border-t border-border-subtle flex items-center justify-end">
                            <button type="button" @click="selected = null" class="rounded-lg border border-border-subtle px-4 py-2 text-label-md text-on-surface-muted hover:text-on-surface">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
    </div>
@endsection
