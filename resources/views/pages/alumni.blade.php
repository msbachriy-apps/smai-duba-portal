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
    <section id="direktori-alumni" class="border-b border-border-subtle bg-surface-alabaster py-14 lg:py-20">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-2 text-start">
                <span class="text-xs font-bold uppercase tracking-wider text-terracotta">{{ __('section_alumni_badge') }}</span>
                <h2 class="text-2xl font-bold text-on-surface sm:text-3xl">{{ __('alumni_directory_title') }}</h2>
                <p class="max-w-2xl text-sm leading-relaxed text-on-surface-muted sm:text-base">
                    {{ __('alumni_directory_subtitle') }}
                </p>
            </div>

            {{-- Filter Bar (Year Dropdown & Search Left + Status Pills Right) --}}
            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-border-subtle bg-surface p-4 shadow-sm lg:flex-row lg:items-center lg:p-5">
                <form action="{{ route('alumni.index', ['locale' => $currentLocale]) }}" method="GET" class="flex flex-wrap items-center gap-2.5 sm:flex-nowrap">
                    @if ($selectedStatus !== '')
                        <input type="hidden" name="status" value="{{ $selectedStatus }}">
                    @endif
                    <label for="filter-tahun" class="sr-only">{{ __('alumni_filter_year') }}</label>
                    <select
                        id="filter-tahun"
                        name="tahun"
                        onchange="this.form.submit()"
                        class="w-full rounded-lg border border-border-subtle bg-surface-alabaster px-3.5 py-2 text-label-md text-on-surface focus:border-primary focus:outline-none sm:w-44"
                    >
                        <option value="">{{ __('alumni_filter_all_years') }}</option>
                        @foreach ($graduationYears as $yr)
                            <option value="{{ $yr }}" @selected((string) $selectedYear === (string) $yr)>
                                {{ __('alumni_cohort_prefix') }} {{ $yr }}
                            </option>
                        @endforeach
                    </select>

                    <div class="relative w-full sm:w-48">
                        <input
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="{{ __('alumni_search_placeholder') }}"
                            class="w-full rounded-lg border border-border-subtle bg-surface-alabaster py-2 px-3.5 text-label-md text-on-surface placeholder:text-on-surface-subtle focus:border-primary focus:outline-none"
                        >
                    </div>

                    @if ($selectedStatus !== '' || $selectedYear !== '' || $search !== '')
                        <a href="{{ route('alumni.index', ['locale' => $currentLocale]) }}"
                           class="rounded-lg border border-border-subtle bg-surface px-3 py-2 text-label-md text-on-surface-muted transition hover:border-terracotta hover:text-terracotta">
                            {{ __('btn_reset') }}
                        </a>
                    @endif
                </form>

                <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="{{ __('alumni_filter_status') }}">
                    <a href="{{ route('alumni.index', array_filter(['locale' => $currentLocale, 'tahun' => $selectedYear ?: null, 'q' => $search ?: null])) }}"
                       class="rounded-full px-4 py-1.5 text-label-md transition-colors {{ $selectedStatus === '' ? 'bg-primary text-on-primary' : 'border border-border-subtle bg-surface-alabaster text-on-surface-muted hover:text-primary' }}">
                        {{ __('alumni_filter_all_status') }}
                    </a>
                    @foreach (['kuliah', 'kerja', 'wirausaha', 'pesantren'] as $statusKey)
                        <a href="{{ route('alumni.index', array_filter(['locale' => $currentLocale, 'status' => $statusKey, 'tahun' => $selectedYear ?: null, 'q' => $search ?: null])) }}"
                           class="rounded-full px-4 py-1.5 text-label-md transition-colors {{ $selectedStatus === $statusKey ? 'bg-primary text-on-primary' : 'border border-border-subtle bg-surface-alabaster text-on-surface-muted hover:text-primary' }}">
                            {{ $statusLabels[$statusKey] }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- 3-Column Alumni Profile Cards + Profile Modal --}}
            <div x-data="{ selectedAlumni: null }" @keydown.escape.window="selectedAlumni = null">
                <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3">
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
                                'status_label' => $statusText,
                                'status_icon' => $statusIcon,
                                'education_level' => $person->education_level,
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
                            class="group cursor-pointer flex h-full flex-col justify-between gap-5 rounded-2xl border border-border-subtle bg-white p-6 text-start shadow-xs transition hover:border-primary/40 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <div class="flex flex-col gap-4">
                                <div class="flex items-start justify-between gap-3">
                                    @if ($person->photo)
                                        <img
                                            src="{{ $person->image_url }}"
                                            alt="{{ $person->full_name }}"
                                            width="80"
                                            height="80"
                                            loading="lazy"
                                            decoding="async"
                                            class="h-20 w-20 shrink-0 rounded-t-full rounded-b-xl border-2 border-gold-accent/60 object-cover object-top"
                                        >
                                    @else
                                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-t-full rounded-b-xl border-2 border-gold-accent/60 bg-primary/10 text-xl font-extrabold text-primary">
                                            {{ $initials }}
                                        </div>
                                    @endif

                                    <span class="inline-flex shrink-0 rounded-full bg-primary-container px-3 py-1 text-xs font-bold text-on-primary-container tabular-nums">
                                        {{ __('alumni_cohort_prefix') }} {{ $person->graduation_year }}
                                    </span>
                                </div>

                                <div class="flex flex-col gap-1">
                                    <h3 class="text-lg font-bold text-on-surface group-hover:text-primary transition-colors">{{ $person->full_name }}</h3>
                                    @if ($person->major_or_role || $person->institution_name)
                                        <p class="text-xs font-semibold leading-relaxed text-terracotta">
                                            {{ collect([$person->major_or_role, $person->institution_name])->filter()->implode(' — ') }}
                                        </p>
                                    @endif
                                </div>

                                @if ($person->testimonial)
                                    <blockquote class="text-sm leading-relaxed text-on-surface-muted line-clamp-3">
                                        &ldquo;{{ $person->testimonial }}&rdquo;
                                    </blockquote>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-2 border-t border-border-subtle pt-3 text-xs font-semibold text-on-surface-muted">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">{{ $statusIcon }}</span>
                                    <span>{{ $statusText }}</span>
                                </div>
                                <span class="inline-flex items-center gap-1 text-primary/80 group-hover:text-primary">
                                    <span>{{ __('btn_view_profile') }}</span>
                                    <span class="material-symbols-outlined text-[14px] rtl:rotate-180">arrow_forward</span>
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

                {{-- Alumni Profile Detail Modal --}}
                <div x-show="selectedAlumni"
                     x-cloak
                     x-transition.opacity
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-xs"
                     @click.self="selectedAlumni = null"
                     role="dialog"
                     aria-modal="true"
                     aria-labelledby="alumni-modal-title">
                    <div x-show="selectedAlumni"
                         x-transition.scale.95
                         class="relative w-full max-w-lg rounded-2xl bg-surface border border-border-subtle shadow-2xl overflow-hidden text-start">
                        <button type="button"
                                @click="selectedAlumni = null"
                                aria-label="{{ __('btn_close') }}"
                                class="absolute top-3 end-3 z-10 w-9 h-9 rounded-full bg-surface/90 border border-border-subtle text-on-surface hover:bg-primary hover:text-on-primary flex items-center justify-center transition-colors">
                            <span class="material-symbols-outlined text-[20px]">close</span>
                        </button>

                        <template x-if="selectedAlumni">
                            <div class="p-6 sm:p-7 flex flex-col gap-5">
                                <div class="flex items-start gap-4 pe-8">
                                    <template x-if="selectedAlumni.has_photo">
                                        <img :src="selectedAlumni.image_url" :alt="selectedAlumni.full_name" class="h-20 w-20 shrink-0 rounded-t-full rounded-b-xl border-2 border-gold-accent/70 object-cover object-top">
                                    </template>
                                    <template x-if="!selectedAlumni.has_photo">
                                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-t-full rounded-b-xl border-2 border-gold-accent/70 bg-primary/10 text-xl font-extrabold text-primary" x-text="selectedAlumni.initials"></div>
                                    </template>

                                    <div class="flex flex-col gap-1.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="inline-flex rounded-full bg-primary-container px-2.5 py-0.5 text-[11px] font-bold text-on-primary-container tabular-nums" x-text="selectedAlumni.cohort"></span>
                                            <span class="inline-flex items-center gap-1 rounded-full bg-surface-alabaster border border-border-subtle px-2.5 py-0.5 text-[11px] font-semibold text-on-surface-muted">
                                                <span class="material-symbols-outlined text-[13px] text-primary" x-text="selectedAlumni.status_icon"></span>
                                                <span x-text="selectedAlumni.status_label"></span>
                                            </span>
                                            <span x-show="selectedAlumni.education_level" class="inline-flex items-center gap-1 rounded-full bg-gold-accent/20 px-2.5 py-0.5 text-[11px] font-bold text-on-surface" x-text="selectedAlumni.education_level"></span>
                                        </div>
                                        <h3 id="alumni-modal-title" class="text-headline-sm font-bold text-on-surface leading-snug" x-text="selectedAlumni.full_name"></h3>
                                    </div>
                                </div>

                                <div x-show="selectedAlumni.major_or_role || selectedAlumni.institution_name || selectedAlumni.address || selectedAlumni.education_level" class="rounded-xl bg-surface-alabaster border border-border-subtle p-4 space-y-2 text-body-md">
                                    <div x-show="selectedAlumni.education_level" class="flex items-center gap-2 text-on-surface font-semibold">
                                        <span class="material-symbols-outlined text-[18px] text-primary shrink-0">workspace_premium</span>
                                        <span>{{ __('alumni_field_education') }}: <span class="text-primary" x-text="selectedAlumni.education_level"></span></span>
                                    </div>
                                    <div x-show="selectedAlumni.institution_name" class="flex items-center gap-2 text-on-surface font-semibold">
                                        <span class="material-symbols-outlined text-[18px] text-terracotta shrink-0">apartment</span>
                                        <span x-text="selectedAlumni.institution_name"></span>
                                    </div>
                                    <div x-show="selectedAlumni.major_or_role" class="flex items-center gap-2 text-on-surface-muted">
                                        <span class="material-symbols-outlined text-[18px] text-primary shrink-0">work_outline</span>
                                        <span x-text="selectedAlumni.major_or_role"></span>
                                    </div>
                                    <div x-show="selectedAlumni.address" class="flex items-center gap-2 text-on-surface-muted">
                                        <span class="material-symbols-outlined text-[18px] text-terracotta shrink-0">location_on</span>
                                        <span x-text="selectedAlumni.address"></span>
                                    </div>
                                </div>

                                <blockquote x-show="selectedAlumni.testimonial" class="rounded-xl bg-surface-alabaster border-s-4 border-gold-accent px-4 py-3 text-body-md italic text-on-surface-muted leading-relaxed">
                                    &ldquo;<span x-text="selectedAlumni.testimonial"></span>&rdquo;
                                </blockquote>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            @if ($alumni->hasPages())
                <div class="flex justify-center pt-2">
                    {{ $alumni->links() }}
                </div>
            @endif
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
                    x-data="{ fileName: '' }"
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

                        {{-- Graduation Year --}}
                        <div class="flex flex-col gap-2">
                            <label for="graduation_year" class="text-sm font-semibold text-slate-800">
                                {{ __('alumni_field_year') }} <span class="text-red-600">*</span>
                            </label>
                            <select
                                id="graduation_year"
                                name="graduation_year"
                                required
                                class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-sm text-slate-800 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
                            >
                                <option value="">{{ __('alumni_placeholder_year') }}</option>
                                @foreach ($formYears as $yr)
                                    <option value="{{ $yr }}" @selected((string) old('graduation_year') === (string) $yr)>{{ $yr }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Phone / WhatsApp --}}
                        <div class="flex flex-col gap-2">
                            <label for="phone" class="text-sm font-semibold text-slate-800">
                                {{ __('alumni_field_phone') }}
                            </label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                maxlength="30"
                                class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-sm text-slate-800 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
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

                        {{-- Address --}}
                        <div class="flex flex-col gap-2 md:col-span-2">
                            <label for="address" class="text-sm font-semibold text-slate-800">
                                {{ __('alumni_field_address') }}
                            </label>
                            <input
                                type="text"
                                id="address"
                                name="address"
                                value="{{ old('address') }}"
                                maxlength="255"
                                class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-sm text-slate-800 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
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

                        {{-- Education Level --}}
                        <div class="flex flex-col gap-2 md:col-span-2">
                            <label for="education_level" class="text-sm font-semibold text-slate-800">
                                {{ __('alumni_field_education') }}
                            </label>
                            <select
                                id="education_level"
                                name="education_level"
                                class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-sm text-slate-800 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
                            >
                                <option value="">{{ __('alumni_placeholder_education') }}</option>
                                @foreach (['S1' => 'S1 (Sarjana)', 'S2' => 'S2 (Magister)', 'S3' => 'S3 (Doktor)', 'D3/D4' => 'D3 / D4 (Vokasi)', "Ma'had Aly / Pesantren" => "Ma'had Aly / Pesantren", 'SMA / Sederajat' => 'SMA / Sederajat'] as $lvlKey => $lvlLabel)
                                    <option value="{{ $lvlKey }}" @selected(old('education_level') === $lvlKey)>{{ $lvlLabel }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Institution Name --}}
                        <div class="flex flex-col gap-2">
                            <label for="institution_name" class="text-sm font-semibold text-slate-800">
                                {{ __('alumni_field_institution') }}
                            </label>
                            <input
                                type="text"
                                id="institution_name"
                                name="institution_name"
                                value="{{ old('institution_name') }}"
                                maxlength="150"
                                class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-sm text-slate-800 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
                            >
                        </div>

                        {{-- Major or Role --}}
                        <div class="flex flex-col gap-2">
                            <label for="major_or_role" class="text-sm font-semibold text-slate-800">
                                {{ __('alumni_field_role') }}
                            </label>
                            <input
                                type="text"
                                id="major_or_role"
                                name="major_or_role"
                                value="{{ old('major_or_role') }}"
                                maxlength="150"
                                class="w-full rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-sm text-slate-800 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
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
