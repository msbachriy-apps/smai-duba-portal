@extends('layouts.app')

@php
    $currentLocale = app()->getLocale();
    $statusLabels = [
        'kuliah' => __('alumni_status_kuliah'),
        'kerja' => __('alumni_status_kerja'),
        'bekerja' => __('alumni_status_kerja'),
        'wirausaha' => __('alumni_status_wirausaha'),
        'pesantren' => __('alumni_status_pesantren'),
        'lainnya' => __('alumni_status_lainnya'),
    ];
    $totalApproved = max(1, $stats['total']);
@endphp

@section('title', __('alumni_page_title') . ' | SMA Al-Itsbatiyah DUBA')
@section('meta_description', __('alumni_hero_subtitle'))
@section('canonical', route('alumni.index', ['locale' => $currentLocale]))

@section('content')
    {{-- 1. Hero Banner with Prominent Tracer Study Callout --}}
    <section id="hero-alumni" class="relative overflow-hidden bg-primary krawangan-dark py-10 text-white lg:py-14">
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-10">
                <div class="flex flex-col gap-4 text-start lg:col-span-8">
                    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-emerald-100/80">
                        <a href="{{ route('home', ['locale' => $currentLocale]) }}" class="transition hover:text-white">
                            {{ __('nav_home') }}
                        </a>
                        <span aria-hidden="true">/</span>
                        <span class="text-gold-accent">{{ __('nav_alumni') }}</span>
                    </nav>

                    <h1 class="max-w-2xl text-2xl md:text-3xl lg:text-4xl font-bold leading-tight tracking-tight text-white text-balance">
                        {{ __('alumni_hero_title') }}
                    </h1>
                    <p class="max-w-2xl text-body-lg text-emerald-100/90">
                        {{ __('alumni_hero_subtitle') }}
                    </p>
                </div>

                {{-- Floating Warm Terracotta Tracer Study CTA Card --}}
                <div class="lg:col-span-4">
                    <div class="flex flex-col gap-4 rounded-2xl border-2 border-gold-accent bg-terracotta p-6 text-start shadow-lg lg:p-7">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[22px] text-gold-accent shrink-0" aria-hidden="true">assignment_ind</span>
                            <h2 class="text-title-md text-on-terracotta">
                                {{ __('alumni_cta_card_title') }}
                            </h2>
                        </div>
                        <p class="text-body-md text-on-terracotta text-pretty">
                            {{ __('alumni_cta_card_desc') }}
                        </p>
                        <a href="#tracer-study"
                           class="inline-flex items-center justify-center gap-2 rounded-lg bg-gold-accent px-5 py-3 text-label-lg text-on-surface transition-opacity hover:opacity-90">
                            <span>{{ __('alumni_cta_card_btn') }} &#8599;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Alumni Distribution Chart & Breakdown --}}
    @php
        $safeTotal = max(1, (int) ($totalApproved ?? $stats['total'] ?? 1));
        $kuliahCount = (int) ($stats['kuliah'] ?? 0);
        $kerjaCount = (int) ($stats['kerja'] ?? 0);
        $wpCount = (int) ($stats['wirausaha'] ?? 0) + (int) ($stats['pesantren'] ?? 0);

        $kuliahPct = $stats['total'] > 0 ? round(($kuliahCount / $safeTotal) * 100) : 0;
        $kerjaPct = $stats['total'] > 0 ? round(($kerjaCount / $safeTotal) * 100) : 0;
        $wpPct = $stats['total'] > 0 ? max(0, 100 - $kuliahPct - $kerjaPct) : 0;

        $circumference = 289.03; // 2 * pi * 46
        $kuliahLen = ($kuliahPct / 100) * $circumference;
        $kerjaLen = ($kerjaPct / 100) * $circumference;
        $wpLen = ($wpPct / 100) * $circumference;

        $kuliahOffset = 0;
        $kerjaOffset = -$kuliahLen;
        $wpOffset = -($kuliahLen + $kerjaLen);
    @endphp
    <section aria-label="{{ __('alumni_stats_aria') }}" class="border-b border-border-subtle bg-surface py-10 lg:py-12">
        <div class="mx-auto max-w-7xl px-gutter-lg lg:px-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                {{-- Start: Donut Chart + Total Alumni Center Readout --}}
                <div class="lg:col-span-5 flex flex-col sm:flex-row items-center gap-5 sm:gap-8 text-center sm:text-start">
                    <div class="relative w-36 h-36 sm:w-40 sm:h-40 shrink-0">
                        <svg viewBox="0 0 120 120" class="w-full h-full -rotate-90" role="img" aria-label="{{ __('alumni_stats_aria') }}">
                            <circle cx="60" cy="60" r="46" fill="none" stroke="currentColor" stroke-width="14" class="text-surface-alabaster" />
                            @if ($kuliahPct > 0)
                                <circle cx="60" cy="60" r="46" fill="none" stroke="#1B5E20" stroke-width="14"
                                        stroke-dasharray="{{ number_format($kuliahLen, 2, '.', '') }} {{ number_format($circumference, 2, '.', '') }}"
                                        stroke-dashoffset="{{ number_format($kuliahOffset, 2, '.', '') }}"
                                        stroke-linecap="butt" />
                            @endif
                            @if ($kerjaPct > 0)
                                <circle cx="60" cy="60" r="46" fill="none" stroke="#7D4E3D" stroke-width="14"
                                        stroke-dasharray="{{ number_format($kerjaLen, 2, '.', '') }} {{ number_format($circumference, 2, '.', '') }}"
                                        stroke-dashoffset="{{ number_format($kerjaOffset, 2, '.', '') }}"
                                        stroke-linecap="butt" />
                            @endif
                            @if ($wpPct > 0)
                                <circle cx="60" cy="60" r="46" fill="none" stroke="#C9A227" stroke-width="14"
                                        stroke-dasharray="{{ number_format($wpLen, 2, '.', '') }} {{ number_format($circumference, 2, '.', '') }}"
                                        stroke-dashoffset="{{ number_format($wpOffset, 2, '.', '') }}"
                                        stroke-linecap="butt" />
                            @endif
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none">
                            <span class="text-2xl sm:text-3xl font-extrabold text-primary tabular-nums leading-none">{{ number_format($stats['total']) }}</span>
                            <span class="text-[11px] font-semibold text-on-surface-muted mt-1">{{ __('alumni_stat_total') }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2 text-center sm:text-start">
                        <span class="text-[11px] font-bold uppercase tracking-widest text-terracotta">{{ __('section_alumni_badge') }}</span>
                        <h2 class="text-title-lg font-bold text-on-surface leading-snug">{{ __('alumni_stats_aria') }}</h2>
                        <div class="flex flex-wrap justify-center sm:justify-start gap-x-4 gap-y-1.5 pt-1 text-xs text-on-surface-muted">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
                                <span>{{ __('alumni_status_kuliah') }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-terracotta"></span>
                                <span>{{ __('alumni_status_kerja') }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-gold-accent"></span>
                                <span>{{ __('alumni_status_wirausaha') }} &amp; {{ __('alumni_status_pesantren') }}</span>
                            </span>
                        </div>
                    </div>
                </div>

                {{-- End: Horizontal Bar Chart Breakdown --}}
                <div class="lg:col-span-7 flex flex-col gap-4 text-start">
                    {{-- Bar 1: Kuliah --}}
                    <div class="flex flex-col gap-1.5">
                        <div class="flex items-center justify-between gap-2 text-sm">
                            <span class="inline-flex items-center gap-2 font-semibold text-on-surface">
                                <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">school</span>
                                <span>{{ __('alumni_status_kuliah') }}</span>
                            </span>
                            <span class="font-bold text-primary tabular-nums">{{ $kuliahPct }}%</span>
                        </div>
                        <div class="h-2.5 w-full rounded-full bg-surface-alabaster border border-border-subtle overflow-hidden">
                            <div class="h-full rounded-full bg-primary transition-all duration-500" style="width: {{ $kuliahPct }}%"></div>
                        </div>
                    </div>

                    {{-- Bar 2: Bekerja --}}
                    <div class="flex flex-col gap-1.5">
                        <div class="flex items-center justify-between gap-2 text-sm">
                            <span class="inline-flex items-center gap-2 font-semibold text-on-surface">
                                <span class="material-symbols-outlined text-[18px] text-terracotta" aria-hidden="true">work</span>
                                <span>{{ __('alumni_status_kerja') }}</span>
                            </span>
                            <span class="font-bold text-terracotta tabular-nums">{{ $kerjaPct }}%</span>
                        </div>
                        <div class="h-2.5 w-full rounded-full bg-surface-alabaster border border-border-subtle overflow-hidden">
                            <div class="h-full rounded-full bg-terracotta transition-all duration-500" style="width: {{ $kerjaPct }}%"></div>
                        </div>
                    </div>

                    {{-- Bar 3: Wirausaha & Pesantren --}}
                    <div class="flex flex-col gap-1.5">
                        <div class="flex items-center justify-between gap-2 text-sm">
                            <span class="inline-flex items-center gap-2 font-semibold text-on-surface">
                                <span class="material-symbols-outlined text-[18px] text-gold-accent" aria-hidden="true">storefront</span>
                                <span>{{ __('alumni_status_wirausaha') }} &amp; {{ __('alumni_status_pesantren') }}</span>
                            </span>
                            <span class="font-bold text-on-surface tabular-nums">{{ $wpPct }}%</span>
                        </div>
                        <div class="h-2.5 w-full rounded-full bg-surface-alabaster border border-border-subtle overflow-hidden">
                            <div class="h-full rounded-full bg-gold-accent transition-all duration-500" style="width: {{ $wpPct }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Direktori Profil Alumni Terverifikasi --}}
    <section id="direktori-alumni"
             x-data="{
                 baseUrl: @js(route('alumni.index', ['locale' => $currentLocale])),
                 status: @js($selectedStatus),
                 year: @js((string) $selectedYear),
                 search: @js($search),
                 loading: false,
                 selectedAlumni: null,
                 controller: null,
                 buildUrl(pageUrl = null) {
                     if (pageUrl) return pageUrl;
                     const url = new URL(this.baseUrl, window.location.origin);
                     if (this.status) url.searchParams.set('status', this.status);
                     if (this.year) url.searchParams.set('tahun', this.year);
                     if (this.search.trim() !== '') url.searchParams.set('q', this.search.trim());
                     return url.toString();
                 },
                 async fetchAlumni(targetUrl) {
                     if (this.controller) this.controller.abort();
                     this.controller = new AbortController();
                     this.loading = true;
                     try {
                         const res = await fetch(targetUrl, {
                             headers: { 'X-Requested-With': 'XMLHttpRequest' },
                             signal: this.controller.signal,
                         });
                         const html = await res.text();
                         const doc = new DOMParser().parseFromString(html, 'text/html');
                         const newResults = doc.getElementById('alumni-results');
                         const currentResults = document.getElementById('alumni-results');
                         if (newResults && currentResults) {
                             currentResults.innerHTML = newResults.innerHTML;
                         }
                         window.history.replaceState({}, '', targetUrl);
                     } catch (e) {
                         if (e.name !== 'AbortError') window.location.href = targetUrl;
                     } finally {
                         this.loading = false;
                     }
                 },
                 setStatus(val) {
                     this.status = val;
                     this.fetchAlumni(this.buildUrl());
                 },
                 resetFilters() {
                     this.status = '';
                     this.year = '';
                     this.search = '';
                     this.fetchAlumni(this.buildUrl());
                 },
                 handlePaginationClick(e) {
                     const link = e.target.closest('a[href]');
                     if (!link) return;
                     const href = link.getAttribute('href');
                     if (!href) return;
                     e.preventDefault();
                     this.fetchAlumni(href);
                 }
             }"
             @keydown.escape.window="selectedAlumni = null"
             class="border-b border-border-subtle bg-surface-alabaster py-14 lg:py-20">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-2 text-start">
                <span class="text-xs font-bold uppercase tracking-wider text-terracotta">{{ __('section_alumni_badge') }}</span>
                <h2 class="text-2xl font-bold text-on-surface sm:text-3xl">{{ __('alumni_directory_title') }}</h2>
                <p class="max-w-2xl text-sm leading-relaxed text-on-surface-muted sm:text-base">
                    {{ __('alumni_directory_subtitle') }}
                </p>
            </div>

            {{-- Filter Bar (Year Dropdown & Live Search Left + Live Status Pills Right) --}}
            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-border-subtle bg-surface p-4 shadow-sm lg:flex-row lg:items-center lg:p-5">
                <form action="{{ route('alumni.index', ['locale' => $currentLocale]) }}" method="GET" @submit.prevent="fetchAlumni(buildUrl())" class="flex flex-wrap items-center gap-2.5 sm:flex-nowrap">
                    <label for="filter-tahun" class="sr-only">{{ __('alumni_filter_year') }}</label>
                    <select
                        id="filter-tahun"
                        name="tahun"
                        x-model="year"
                        @change="fetchAlumni(buildUrl())"
                        class="w-full rounded-lg border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-label-md text-on-surface focus:border-primary focus:outline-none sm:w-44"
                    >
                        <option value="">{{ __('alumni_filter_all_years') }}</option>
                        @foreach ($graduationYears as $yr)
                            <option value="{{ $yr }}">
                                {{ __('alumni_cohort_prefix') }} {{ $yr }}
                            </option>
                        @endforeach
                    </select>

                    <div class="relative w-full sm:w-52">
                        <input
                            type="search"
                            name="q"
                            x-model="search"
                            @input.debounce.350ms="fetchAlumni(buildUrl())"
                            placeholder="{{ __('alumni_search_placeholder') }}"
                            class="w-full rounded-lg border border-border-subtle bg-surface-alabaster py-2 px-3.5 text-label-md text-on-surface placeholder:text-on-surface-subtle focus:border-primary focus:outline-none"
                        >
                    </div>

                    <button type="button"
                            x-show="status !== '' || year !== '' || search.trim() !== ''"
                            x-cloak
                            @click="resetFilters()"
                            class="rounded-lg border border-border-subtle bg-surface px-3 py-2 text-label-md text-on-surface-muted transition hover:border-terracotta hover:text-terracotta cursor-pointer">
                        {{ __('btn_reset') }}
                    </button>
                </form>

                <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="{{ __('alumni_filter_status') }}">
                    <a href="{{ route('alumni.index', array_filter(['locale' => $currentLocale, 'tahun' => $selectedYear ?: null, 'q' => $search ?: null])) }}"
                       @click.prevent="setStatus('')"
                       :class="status === '' ? 'bg-primary text-on-primary' : 'border border-border-subtle bg-surface-alabaster text-on-surface-muted hover:text-primary'"
                       class="rounded-full px-4 py-1.5 text-label-md transition-colors">
                        {{ __('alumni_filter_all_status') }}
                    </a>
                    @foreach (['kuliah', 'kerja', 'wirausaha', 'pesantren'] as $statusKey)
                        <a href="{{ route('alumni.index', array_filter(['locale' => $currentLocale, 'status' => $statusKey, 'tahun' => $selectedYear ?: null, 'q' => $search ?: null])) }}"
                           @click.prevent="setStatus('{{ $statusKey }}')"
                           :class="status === '{{ $statusKey }}' ? 'bg-primary text-on-primary' : 'border border-border-subtle bg-surface-alabaster text-on-surface-muted hover:text-primary'"
                           class="rounded-full px-4 py-1.5 text-label-md transition-colors">
                            {{ $statusLabels[$statusKey] }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- 5-Column Compact Alumni Profile Cards + Profile Modal --}}
            <div>
                <div id="alumni-results"
                     :class="loading ? 'opacity-60 pointer-events-none' : 'opacity-100'"
                     class="transition-opacity duration-150">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 items-stretch gap-3 sm:gap-4">
                    @forelse ($alumni as $person)
                        @php
                            $statusIcon = match ($person->current_status) {
                                'kuliah' => 'school',
                                'kerja', 'bekerja' => 'work',
                                'wirausaha' => 'storefront',
                                'pesantren' => 'menu_book',
                                default => 'volunteer_activism',
                            };
                            $statusText = $statusLabels[$person->current_status] ?? ucfirst($person->current_status);
                            $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($person->full_name, 0, 2));
                            $alumniPayload = [
                                'full_name' => $person->full_name,
                                'initials' => $initials,
                                'has_photo' => (bool) $person->photo,
                                'image_url' => $person->photo ? $person->image_url : null,
                                'cohort' => __('alumni_cohort_prefix') . ' ' . $person->graduation_year,
                                'status_key' => $person->current_status,
                                'status_label' => $statusText,
                                'status_icon' => $statusIcon,
                                'education_level' => $person->education_level,
                                'education_institution' => $person->education_institution,
                                'education_major' => $person->education_major,
                                'address' => $person->address,
                                'major_or_role' => $person->major_or_role,
                                'institution_name' => $person->institution_name,
                                'testimonial' => $person->testimonial,
                            ];
                        @endphp
                        <article
                            @click="selectedAlumni = @js($alumniPayload)"
                            role="button"
                            tabindex="0"
                            @keydown.enter.prevent="selectedAlumni = @js($alumniPayload)"
                            @keydown.space.prevent="selectedAlumni = @js($alumniPayload)"
                            class="group cursor-pointer flex h-full flex-col justify-between gap-3 rounded-xl border border-border-subtle bg-white p-3.5 sm:p-4 text-start shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <div class="flex flex-col gap-2.5">
                                <div class="flex items-start justify-between gap-2">
                                    @if ($person->photo)
                                        <img
                                            src="{{ $person->image_url }}"
                                            alt="{{ $person->full_name }}"
                                            width="56"
                                            height="56"
                                            loading="lazy"
                                            decoding="async"
                                            class="h-14 w-14 shrink-0 rounded-t-full rounded-b-lg border-2 border-gold-accent/60 object-cover object-top"
                                        >
                                    @else
                                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-t-full rounded-b-lg border-2 border-gold-accent/60 bg-primary/10 text-base font-extrabold text-primary">
                                            {{ $initials }}
                                        </div>
                                    @endif

                                    <span class="inline-flex shrink-0 rounded-full bg-primary-container px-2 py-0.5 text-[10px] font-bold text-on-primary-container tabular-nums">
                                        {{ $person->graduation_year }}
                                    </span>
                                </div>

                                <div class="flex flex-col gap-0.5">
                                    <h3 dir="auto" class="text-xs sm:text-sm font-bold leading-snug text-on-surface line-clamp-1 rtl:text-right group-hover:text-primary transition-colors">{{ $person->full_name }}</h3>
                                    @if ($person->major_or_role || $person->institution_name)
                                        <p class="text-[11px] font-semibold leading-snug text-terracotta line-clamp-2">
                                            {{ collect([$person->major_or_role, $person->institution_name])->filter()->implode(' — ') }}
                                        </p>
                                    @endif
                                </div>

                                @if ($person->testimonial)
                                    <blockquote class="text-[11px] leading-relaxed text-on-surface-muted line-clamp-2">
                                        &ldquo;{{ $person->testimonial }}&rdquo;
                                    </blockquote>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-1.5 border-t border-border-subtle/70 pt-2 text-[10px] font-semibold text-on-surface-muted">
                                <span class="truncate">{{ $statusText }}</span>
                                <span class="inline-flex items-center gap-0.5 text-primary/80 group-hover:text-primary shrink-0">
                                    <span>{{ __('btn_view_profile') }}</span>
                                    <span aria-hidden="true" class="rtl:rotate-180">&rarr;</span>
                                </span>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                            <p class="text-base font-bold text-slate-800">{{ __('alumni_empty_title') }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ __('alumni_empty_subtitle') }}</p>
                        </div>
                    @endforelse
                </div>

                @if ($alumni->hasPages())
                    <div @click="handlePaginationClick($event)" class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-6 border-t border-border-subtle/70 mt-6">
                        <p class="text-xs font-medium text-on-surface-muted tabular-nums">
                            {{ $currentLocale === 'en'
                                ? "Showing {$alumni->firstItem()}–{$alumni->lastItem()} of {$alumni->total()}"
                                : ($currentLocale === 'ar'
                                    ? "عرض {$alumni->firstItem()}–{$alumni->lastItem()} من أصل {$alumni->total()}"
                                    : "Menampilkan {$alumni->firstItem()}–{$alumni->lastItem()} dari {$alumni->total()} alumni") }}
                        </p>

                        <nav aria-label="Pagination" class="flex flex-wrap items-center justify-center gap-1.5">
                            @if ($alumni->onFirstPage())
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-border-subtle bg-surface/60 text-on-surface-subtle/40">
                                    <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                </span>
                            @else
                                <a href="{{ $alumni->previousPageUrl() }}" rel="prev"
                                   class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-border-subtle bg-surface text-on-surface-muted transition hover:border-primary hover:bg-primary-container hover:text-primary">
                                    <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                </a>
                            @endif

                            @foreach ($alumni->getUrlRange(1, $alumni->lastPage()) as $page => $url)
                                @if ($page == $alumni->currentPage())
                                    <span aria-current="page" class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-primary text-xs font-bold text-on-primary shadow-xs ring-1 ring-gold-accent/40 tabular-nums">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-border-subtle bg-surface text-xs font-bold text-on-surface transition hover:border-primary hover:bg-primary-container hover:text-primary tabular-nums">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            @if ($alumni->hasMorePages())
                                <a href="{{ $alumni->nextPageUrl() }}" rel="next"
                                   class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-border-subtle bg-surface text-on-surface-muted transition hover:border-primary hover:bg-primary-container hover:text-primary">
                                    <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                </a>
                            @else
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-border-subtle bg-surface/60 text-on-surface-subtle/40">
                                    <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                </span>
                            @endif
                        </nav>
                    </div>
                @endif
                </div>

                {{-- Alumni Profile Detail Modal --}}
                <div x-show="selectedAlumni"
                     x-cloak
                     x-transition.opacity
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs"
                     @click.self="selectedAlumni = null"
                     role="dialog"
                     aria-modal="true"
                     aria-labelledby="alumni-modal-title">
                    <div x-show="selectedAlumni"
                         x-transition.scale.95
                         class="relative w-full max-w-md rounded-2xl bg-surface border border-border-subtle shadow-2xl overflow-hidden text-start">
                        {{-- Top Emerald Accent Banner --}}
                        <div class="relative h-16 bg-gradient-to-r from-footer-forest via-primary to-primary krawangan-dark">
                            <button type="button"
                                    @click="selectedAlumni = null"
                                    aria-label="{{ __('btn_close') }}"
                                    class="absolute top-3 end-3 z-10 w-8 h-8 rounded-full bg-black/30 text-white hover:bg-black/50 flex items-center justify-center transition-colors cursor-pointer">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <template x-if="selectedAlumni">
                            <div class="px-5 pb-5 sm:px-6 sm:pb-6 flex flex-col gap-4">
                                {{-- Overlapping Avatar + Name & Badges --}}
                                <div class="flex items-end gap-3.5 -mt-9">
                                    <template x-if="selectedAlumni.has_photo">
                                        <img :src="selectedAlumni.image_url" :alt="selectedAlumni.full_name" class="h-20 w-20 shrink-0 rounded-2xl border-4 border-surface shadow-md object-cover object-top bg-surface">
                                    </template>
                                    <template x-if="!selectedAlumni.has_photo">
                                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border-4 border-surface shadow-md bg-primary-container text-xl font-extrabold text-primary" x-text="selectedAlumni.initials"></div>
                                    </template>

                                    <div class="flex flex-col gap-1.5 pb-0.5 min-w-0">
                                        <h3 id="alumni-modal-title" dir="auto" class="text-base sm:text-lg font-extrabold text-on-surface leading-tight tracking-tight truncate rtl:text-right" x-text="selectedAlumni.full_name"></h3>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="inline-flex rounded-full bg-primary-container px-2.5 py-0.5 text-[10px] font-bold text-on-primary-container tabular-nums" x-text="selectedAlumni.cohort"></span>
                                            <span class="inline-flex rounded-full bg-gold-accent/20 px-2.5 py-0.5 text-[10px] font-bold text-on-surface" x-text="selectedAlumni.status_label"></span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Segmen 1: Pendidikan / Studi (tampil jika kuliah/pesantren atau punya jenjang pendidikan) --}}
                                <template x-if="selectedAlumni.status_key === 'kuliah' || selectedAlumni.status_key === 'pesantren' || selectedAlumni.education_level">
                                    <div class="rounded-xl bg-surface-alabaster border border-border-subtle overflow-hidden">
                                        <div class="px-3.5 py-2 bg-primary-container/60 border-b border-border-subtle/70">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-primary"
                                                  x-text="selectedAlumni.status_key === 'pesantren' ? '{{ $currentLocale === 'en' ? 'Pesantren Study' : ($currentLocale === 'ar' ? 'الدراسة المعهدية' : 'Pendidikan Pesantren') }}' : '{{ $currentLocale === 'en' ? 'Education' : ($currentLocale === 'ar' ? 'التعليم' : 'Pendidikan') }}'"></span>
                                        </div>
                                        <dl class="divide-y divide-border-subtle/60 text-xs">
                                            <div x-show="selectedAlumni.education_level" class="flex items-start justify-between gap-4 px-3.5 py-2.5">
                                                <dt class="text-on-surface-subtle font-medium shrink-0">{{ $currentLocale === 'en' ? 'Degree / Level' : ($currentLocale === 'ar' ? 'المرحلة الدراسية' : 'Jenjang') }}</dt>
                                                <dd class="font-bold text-primary text-end" x-text="selectedAlumni.education_level"></dd>
                                            </div>
                                            <div x-show="selectedAlumni.education_institution || ((selectedAlumni.status_key === 'kuliah' || selectedAlumni.status_key === 'pesantren') && selectedAlumni.institution_name)" class="flex items-start justify-between gap-4 px-3.5 py-2.5">
                                                <dt class="text-on-surface-subtle font-medium shrink-0">{{ $currentLocale === 'en' ? 'Campus / Institution' : ($currentLocale === 'ar' ? 'الجامعة / المعهد' : 'Kampus / Lembaga') }}</dt>
                                                <dd class="font-semibold text-on-surface text-end" x-text="selectedAlumni.education_institution || selectedAlumni.institution_name"></dd>
                                            </div>
                                            <div x-show="selectedAlumni.education_major || ((selectedAlumni.status_key === 'kuliah' || selectedAlumni.status_key === 'pesantren') && selectedAlumni.major_or_role)" class="flex items-start justify-between gap-4 px-3.5 py-2.5">
                                                <dt class="text-on-surface-subtle font-medium shrink-0">{{ $currentLocale === 'en' ? 'Major / Field' : ($currentLocale === 'ar' ? 'التخصص' : 'Jurusan / Bidang') }}</dt>
                                                <dd class="font-medium text-on-surface-muted text-end" x-text="selectedAlumni.education_major || selectedAlumni.major_or_role"></dd>
                                            </div>
                                        </dl>
                                    </div>
                                </template>

                                {{-- Segmen 2: Karier / Pekerjaan / Wirausaha (tampil jika kerja/bekerja/wirausaha) --}}
                                <template x-if="selectedAlumni.status_key === 'kerja' || selectedAlumni.status_key === 'bekerja' || selectedAlumni.status_key === 'wirausaha'">
                                    <div class="rounded-xl bg-surface-alabaster border border-border-subtle overflow-hidden">
                                        <div class="px-3.5 py-2 bg-terracotta-soft/80 border-b border-border-subtle/70">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-terracotta"
                                                  x-text="selectedAlumni.status_key === 'wirausaha' ? '{{ $currentLocale === 'en' ? 'Entrepreneurship' : ($currentLocale === 'ar' ? 'ريادة الأعمال' : 'Wirausaha') }}' : '{{ $currentLocale === 'en' ? 'Career / Work' : ($currentLocale === 'ar' ? 'المسيرة المهنية' : 'Pekerjaan') }}'"></span>
                                        </div>
                                        <dl class="divide-y divide-border-subtle/60 text-xs">
                                            <div x-show="selectedAlumni.institution_name" class="flex items-start justify-between gap-4 px-3.5 py-2.5">
                                                <dt class="text-on-surface-subtle font-medium shrink-0">{{ $currentLocale === 'en' ? 'Company / Business' : ($currentLocale === 'ar' ? 'جهة العمل' : 'Instansi / Usaha') }}</dt>
                                                <dd class="font-semibold text-on-surface text-end" x-text="selectedAlumni.institution_name"></dd>
                                            </div>
                                            <div x-show="selectedAlumni.major_or_role" class="flex items-start justify-between gap-4 px-3.5 py-2.5">
                                                <dt class="text-on-surface-subtle font-medium shrink-0">{{ $currentLocale === 'en' ? 'Position / Role' : ($currentLocale === 'ar' ? 'المنصب' : 'Jabatan / Bidang') }}</dt>
                                                <dd class="font-medium text-on-surface-muted text-end" x-text="selectedAlumni.major_or_role"></dd>
                                            </div>
                                        </dl>
                                    </div>
                                </template>

                                {{-- Segmen 3: Domisili (jika tersedia) --}}
                                <div x-show="selectedAlumni.address"
                                     class="flex items-center justify-between gap-4 rounded-xl bg-surface-alabaster border border-border-subtle px-3.5 py-2.5 text-xs">
                                    <span class="text-on-surface-subtle font-medium shrink-0">{{ $currentLocale === 'en' ? 'Domicile' : ($currentLocale === 'ar' ? 'السكن' : 'Domisili') }}</span>
                                    <span class="font-medium text-on-surface-muted text-end" x-text="selectedAlumni.address"></span>
                                </div>

                                {{-- Testimonial --}}
                                <blockquote x-show="selectedAlumni.testimonial"
                                            class="rounded-xl bg-surface-alabaster border-s-4 border-gold-accent px-4 py-3 text-xs sm:text-sm italic text-on-surface-muted leading-relaxed">
                                    &ldquo;<span x-text="selectedAlumni.testimonial"></span>&rdquo;
                                </blockquote>

                                <div class="flex justify-end pt-1">
                                    <button type="button"
                                            @click="selectedAlumni = null"
                                            class="rounded-lg border border-border-subtle px-4 py-1.5 text-xs font-semibold text-on-surface-muted hover:text-on-surface cursor-pointer">
                                        {{ __('btn_close') }}
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Formulir Tracer Study Alumni --}}
    <section id="tracer-study" class="scroll-mt-24 bg-white py-14 lg:py-20">
        <div class="mx-auto flex max-w-5xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center gap-2 text-center">
                <span class="text-xs font-bold uppercase tracking-wider text-primary">{{ __('alumni_form_badge') }}</span>
                <h2 class="text-2xl font-bold text-on-surface sm:text-3xl">
                    {{ __('alumni_form_title') }}
                </h2>
                <p class="max-w-2xl text-sm leading-relaxed text-on-surface-muted sm:text-base">
                    {{ __('alumni_form_subtitle') }}
                </p>
            </div>

            <div class="overflow-hidden rounded-2xl border border-border-subtle bg-white shadow-sm">
                {{-- Form Header Accent --}}
                <div class="flex flex-col justify-between gap-3 border-b-2 border-gold-accent bg-primary krawangan-dark px-6 py-5 text-start sm:flex-row sm:items-center lg:px-8">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[24px] text-gold-accent shrink-0" aria-hidden="true">edit_note</span>
                        <div>
                            <h3 class="text-base font-bold text-white">{{ __('alumni_form_card_header') }}</h3>
                            <p class="text-xs text-emerald-100/80">{{ __('school_name') }} {{ __('school_subtitle') }}</p>
                        </div>
                    </div>
                    <span class="inline-flex self-start rounded-full border border-white/20 bg-footer-forest/80 px-3 py-1 text-xs font-semibold text-emerald-100 sm:self-auto">
                        {{ __('alumni_form_moderation_badge') }}
                    </span>
                </div>

                <form
                    action="{{ route('alumni.store', ['locale' => $currentLocale]) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    x-data="{
                        fileName: '',
                        status: @js(old('current_status', 'kuliah')),
                        educations: [{ level: '', institution: '', major: '' }],
                        addEducation() {
                            if (this.educations.length < 4) {
                                this.educations.push({ level: '', institution: '', major: '' });
                            }
                        },
                        removeEducation(idx) {
                            if (this.educations.length > 1) {
                                this.educations.splice(idx, 1);
                            } else {
                                this.educations[0] = { level: '', institution: '', major: '' };
                            }
                        },
                        get compiledEducationLevel() {
                            return [...new Set(this.educations.map(e => e.level.trim()).filter(Boolean))].join(', ');
                        },
                        get compiledEducationInstitution() {
                            const filled = this.educations.filter(e => e.level.trim() && e.institution.trim());
                            if (filled.length === 0) return '';
                            if (filled.length === 1) return filled[0].institution.trim();
                            return filled.map(e => e.level.trim() + ': ' + e.institution.trim()).join(' | ');
                        },
                        get compiledEducationMajor() {
                            const filled = this.educations.filter(e => e.level.trim() && e.major.trim());
                            if (filled.length === 0) return '';
                            if (filled.length === 1) return filled[0].major.trim();
                            return filled.map(e => e.level.trim() + ': ' + e.major.trim()).join(' | ');
                        }
                    }"
                    class="flex flex-col gap-6 p-6 text-start lg:p-8"
                >
                    @csrf

                    {{-- Honeypot Anti-Bot Field --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="alumni_website_url">Website</label>
                        <input type="text" id="alumni_website_url" name="website_url" tabindex="-1" autocomplete="off">
                    </div>

                    @if (session('alumni_success'))
                        <div role="alert" class="flex items-start gap-3 rounded-xl border border-primary/30 bg-primary/10 p-4 text-sm font-medium text-primary">
                            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('alumni_success') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            <p class="font-bold">{{ __('form_error_heading') }}</p>
                            <ul class="mt-1.5 list-disc space-y-1 ps-5 text-xs">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        {{-- Full Name --}}
                        <div class="flex flex-col gap-2">
                            <label for="full_name" class="text-sm font-semibold text-slate-800">
                                {{ __('alumni_field_name') }} <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                value="{{ old('full_name') }}"
                                required
                                maxlength="120"
                                class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-sm text-slate-800 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
                            >
                        </div>

                        {{-- Graduation Year (Typeable Input) --}}
                        <div class="flex flex-col gap-2">
                            <label for="graduation_year" class="text-sm font-semibold text-slate-800">
                                {{ __('alumni_field_year') }} <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="number"
                                id="graduation_year"
                                name="graduation_year"
                                value="{{ old('graduation_year') }}"
                                min="2014"
                                max="{{ date('Y') }}"
                                inputmode="numeric"
                                placeholder="Contoh: {{ date('Y') }}"
                                required
                                class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
                            >
                        </div>

                        {{-- Phone / WhatsApp (Required) --}}
                        <div class="flex flex-col gap-2">
                            <label for="phone" class="text-sm font-semibold text-slate-800">
                                {{ __('alumni_field_phone') }} <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                required
                                maxlength="30"
                                placeholder="Contoh: 081234567890"
                                class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
                            >
                        </div>

                        {{-- Email --}}
                        <div class="flex flex-col gap-2">
                            <label for="email" class="text-sm font-semibold text-slate-800">
                                {{ __('alumni_field_email') }}
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                maxlength="120"
                                class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-sm text-slate-800 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
                            >
                        </div>

                        {{-- Address (Required) --}}
                        <div class="flex flex-col gap-2 md:col-span-2">
                            <label for="address" class="text-sm font-semibold text-slate-800">
                                {{ __('alumni_field_address') }} <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="text"
                                id="address"
                                name="address"
                                value="{{ old('address') }}"
                                required
                                maxlength="255"
                                placeholder="Contoh: Kec. Palengaan, Kab. Pamekasan, Jawa Timur"
                                class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
                            >
                        </div>

                        {{-- Current Status (Radio Pills) --}}
                        <div class="flex flex-col gap-2 md:col-span-2">
                            <span class="text-sm font-semibold text-slate-800">
                                {{ __('alumni_field_status') }} <span class="text-red-600">*</span>
                            </span>
                            <div class="flex flex-wrap items-center gap-2.5 pt-1" role="radiogroup" aria-label="{{ __('alumni_field_status') }}">
                                @foreach ([
                                    'kuliah' => __('alumni_status_kuliah'),
                                    'kerja' => __('alumni_status_kerja'),
                                    'wirausaha' => __('alumni_status_wirausaha'),
                                    'pesantren' => __('alumni_status_pesantren'),
                                    'lainnya' => __('alumni_status_lainnya'),
                                ] as $val => $lbl)
                                    <label class="cursor-pointer">
                                        <input
                                            type="radio"
                                            name="current_status"
                                            value="{{ $val }}"
                                            x-model="status"
                                            @checked(old('current_status', 'kuliah') === $val)
                                            class="peer sr-only"
                                        >
                                        <span class="inline-flex rounded-full border border-border-subtle bg-surface-alabaster px-4 py-2 text-xs font-bold text-on-surface-muted transition peer-checked:border-primary peer-checked:bg-primary peer-checked:text-white hover:border-primary/40">
                                            {{ $lbl }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Multi-Entry Education History (S1, S2, S3, etc.) --}}
                        <div class="flex flex-col gap-3 md:col-span-2 rounded-xl border border-border-subtle bg-surface-alabaster/70 p-4">
                            <input type="hidden" name="education_level" :value="compiledEducationLevel">
                            <input type="hidden" name="education_institution" :value="compiledEducationInstitution">
                            <input type="hidden" name="education_major" :value="compiledEducationMajor">

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-sm font-semibold text-slate-800">
                                    <span x-show="status === 'kuliah' || status === 'pesantren'">{{ $currentLocale === 'en' ? 'Education History (Add S1 / S2 / S3)' : ($currentLocale === 'ar' ? 'المؤهلات الدراسية (بكالوريوس / ماجستير / دكتوراه)' : 'Jenjang Pendidikan yang Ditempuh (Bisa tambah S1, S2, S3)') }}</span>
                                    <span x-show="status !== 'kuliah' && status !== 'pesantren'" x-cloak>{{ $currentLocale === 'en' ? 'Higher Education History (Optional — add S1 / S2 / S3)' : ($currentLocale === 'ar' ? 'المؤهلات الجامعية السابقة (اختياري)' : 'Riwayat Pendidikan Lanjutan (Opsional — bisa tambah S1, S2, S3)') }}</span>
                                </span>
                                <button type="button"
                                        @click="addEducation()"
                                        x-show="educations.length < 4"
                                        class="inline-flex items-center gap-1 rounded-lg border border-primary/40 bg-primary-container px-3 py-1.5 text-xs font-bold text-primary transition hover:bg-primary hover:text-white cursor-pointer">
                                    <span>+ {{ $currentLocale === 'en' ? 'Add Degree' : ($currentLocale === 'ar' ? 'إضافة مرحلة' : 'Tambah Jenjang') }}</span>
                                </button>
                            </div>

                            <div class="flex flex-col gap-2.5">
                                <template x-for="(edu, idx) in educations" :key="'edu-' + idx">
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center rounded-xl border border-border-subtle bg-white p-3">
                                        <div class="sm:col-span-3">
                                            <select x-model="edu.level"
                                                    aria-label="Jenjang Pendidikan"
                                                    class="w-full rounded-lg border border-border-subtle bg-surface-alabaster px-3 py-2 text-xs sm:text-sm text-slate-800 focus:border-primary focus:bg-white focus:outline-none">
                                                <option value="">{{ $currentLocale === 'en' ? '— Select Degree —' : ($currentLocale === 'ar' ? '— اختر المرحلة —' : '— Pilih Jenjang —') }}</option>
                                                @foreach (['S1' => 'S1 (Sarjana)', 'S2' => 'S2 (Magister)', 'S3' => 'S3 (Doktor)', 'D3/D4' => 'D3 / D4 (Vokasi)', "Ma'had Aly / Pesantren" => "Ma'had Aly / Pesantren"] as $lvlKey => $lvlLabel)
                                                    <option value="{{ $lvlKey }}">{{ $lvlLabel }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="sm:col-span-4">
                                            <input type="text"
                                                   x-model="edu.institution"
                                                   maxlength="150"
                                                   placeholder="{{ $currentLocale === 'en' ? 'Campus / University' : ($currentLocale === 'ar' ? 'اسم الجامعة / المعهد' : 'Kampus / Universitas') }}"
                                                   class="w-full rounded-lg border border-border-subtle bg-surface-alabaster px-3 py-2 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary focus:bg-white focus:outline-none">
                                        </div>
                                        <div class="sm:col-span-4">
                                            <input type="text"
                                                   x-model="edu.major"
                                                   maxlength="150"
                                                   placeholder="{{ $currentLocale === 'en' ? 'Major / Study Program' : ($currentLocale === 'ar' ? 'التخصص' : 'Jurusan / Program Studi') }}"
                                                   class="w-full rounded-lg border border-border-subtle bg-surface-alabaster px-3 py-2 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary focus:bg-white focus:outline-none">
                                        </div>
                                        <div class="sm:col-span-1 flex justify-end">
                                            <button type="button"
                                                    @click="removeEducation(idx)"
                                                    title="Hapus baris"
                                                    aria-label="Hapus jenjang"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-border-subtle text-slate-400 transition hover:border-red-300 hover:bg-red-50 hover:text-red-600 cursor-pointer">
                                                &times;
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- Institution Name (Dynamic Label & Placeholder) --}}
                        <div class="flex flex-col gap-2">
                            <label for="institution_name" class="text-sm font-semibold text-slate-800">
                                <span x-show="status === 'kuliah'">{{ $currentLocale === 'en' ? 'University / Campus Name' : ($currentLocale === 'ar' ? 'اسم الجامعة / الكلية' : 'Nama Kampus / Universitas') }}</span>
                                <span x-show="status === 'pesantren'" x-cloak>{{ $currentLocale === 'en' ? 'Pesantren / Ma’had Aly Name' : ($currentLocale === 'ar' ? 'اسم المعهد' : 'Nama Pesantren / Ma’had Aly') }}</span>
                                <span x-show="status === 'kerja'" x-cloak>{{ $currentLocale === 'en' ? 'Company / Institution Name' : ($currentLocale === 'ar' ? 'اسم الشركة / المؤسسة' : 'Nama Perusahaan / Instansi') }}</span>
                                <span x-show="status === 'wirausaha'" x-cloak>{{ $currentLocale === 'en' ? 'Business / Brand Name' : ($currentLocale === 'ar' ? 'اسم المشروع / العمل الحر' : 'Nama Usaha / Brand') }}</span>
                                <span x-show="status === 'lainnya'" x-cloak>{{ __('alumni_field_institution') }}</span>
                            </label>
                            <input
                                type="text"
                                id="institution_name"
                                name="institution_name"
                                value="{{ old('institution_name') }}"
                                maxlength="150"
                                :placeholder="status === 'kuliah' ? 'Contoh: Universitas Airlangga, Surabaya' : (status === 'kerja' ? 'Contoh: PT Telkom Indonesia / RSUD Pamekasan' : (status === 'wirausaha' ? 'Contoh: Barokah Agro Madura' : (status === 'pesantren' ? 'Contoh: Ma\'had Aly Banyuanyar' : '')))"
                                class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
                            >
                        </div>

                        {{-- Major or Role (Dynamic Label & Placeholder) --}}
                        <div class="flex flex-col gap-2">
                            <label for="major_or_role" class="text-sm font-semibold text-slate-800">
                                <span x-show="status === 'kuliah'">{{ $currentLocale === 'en' ? 'Major / Study Program' : ($currentLocale === 'ar' ? 'التخصص الدراسي' : 'Jurusan / Program Studi') }}</span>
                                <span x-show="status === 'pesantren'" x-cloak>{{ $currentLocale === 'en' ? 'Field of Study' : ($currentLocale === 'ar' ? 'مجال الدراسة' : 'Bidang Kajian / Konsentrasi') }}</span>
                                <span x-show="status === 'kerja'" x-cloak>{{ $currentLocale === 'en' ? 'Position / Job Title' : ($currentLocale === 'ar' ? 'المسمى الوظيفي' : 'Jabatan / Posisi') }}</span>
                                <span x-show="status === 'wirausaha'" x-cloak>{{ $currentLocale === 'en' ? 'Business Sector / Role' : ($currentLocale === 'ar' ? 'مجال العمل الحر' : 'Bidang Usaha / Peran') }}</span>
                                <span x-show="status === 'lainnya'" x-cloak>{{ __('alumni_field_role') }}</span>
                            </label>
                            <input
                                type="text"
                                id="major_or_role"
                                name="major_or_role"
                                value="{{ old('major_or_role') }}"
                                maxlength="150"
                                :placeholder="status === 'kuliah' ? 'Contoh: Teknik Informatika / Hukum Islam' : (status === 'kerja' ? 'Contoh: Software Engineer / Guru / Analis' : (status === 'wirausaha' ? 'Contoh: Founder & Pemilik Usaha' : ''))"
                                class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
                            >
                        </div>

                        {{-- Testimonial --}}
                        <div class="flex flex-col gap-2 md:col-span-2">
                            <label for="testimonial" class="text-sm font-semibold text-slate-800">
                                {{ __('alumni_field_testimonial') }}
                            </label>
                            <textarea
                                id="testimonial"
                                name="testimonial"
                                rows="3"
                                maxlength="1000"
                                class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-sm text-slate-800 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
                            >{{ old('testimonial') }}</textarea>
                        </div>

                        {{-- Photo Upload --}}
                        <div class="flex flex-col gap-2 md:col-span-2">
                            <label for="photo" class="text-sm font-semibold text-slate-800">
                                {{ __('alumni_field_photo') }}
                            </label>
                            <div class="flex flex-col justify-between gap-3 rounded-xl border border-dashed border-slate-300 bg-surface-alabaster p-4 sm:flex-row sm:items-center">
                                <div class="flex items-center gap-3">
                                    <svg class="h-6 w-6 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
                                    </svg>
                                    <div>
                                        <p class="text-xs font-medium text-on-surface-muted">{{ __('alumni_photo_hint') }}</p>
                                        <p x-show="fileName !== ''" x-text="fileName" class="mt-0.5 text-xs font-bold text-primary"></p>
                                    </div>
                                </div>
                                <input
                                    type="file"
                                    id="photo"
                                    name="photo"
                                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                    @change="fileName = $event.target.files[0]?.name || ''"
                                    class="text-xs font-semibold text-on-surface-muted file:me-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-primary/10 file:px-4 file:py-2 file:text-xs file:font-bold file:text-primary hover:file:bg-primary/20"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col items-stretch justify-between gap-4 border-t border-slate-100 pt-4 sm:flex-row sm:items-center">
                        <p class="text-xs text-slate-500">{{ __('alumni_moderation_note') }}</p>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-7 py-3 text-sm font-bold text-white shadow-xs transition hover:bg-footer-forest">
                            <span>{{ __('alumni_submit_btn') }}</span>
                            <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
