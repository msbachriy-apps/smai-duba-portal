@extends('layouts.app')

@section('title', __('nav_programs') . ' — ' . __('school_name'))

@section('content')
    @php
        $currentLocale = app()->getLocale();
        $featuredIcons = ['auto_stories', 'history_edu', 'translate'];
        $ekskulIcons = ['explore', 'menu_book', 'edit_note', 'groups', 'shield', 'sports_soccer'];
    @endphp

    {{-- 2. Editorial Islamic-Vibe Page Header --}}
    <section class="relative overflow-hidden bg-primary krawangan-gold-dark text-on-primary py-14 lg:py-20">
        {{-- Subtle Rub el Hizb 8-pointed star watermark on end side --}}
        <svg class="hidden lg:block absolute end-12 top-1/2 -translate-y-1/2 w-64 h-64 opacity-10 pointer-events-none" viewBox="0 0 100 100" fill="none" aria-hidden="true">
            <rect x="20" y="20" width="60" height="60" stroke="#C9A227" stroke-width="1.5"></rect>
            <rect x="20" y="20" width="60" height="60" transform="rotate(45 50 50)" stroke="#FFFFFF" stroke-width="1.5"></rect>
            <circle cx="50" cy="50" r="18" stroke="#C9A227" stroke-width="1.2"></circle>
        </svg>

        <div class="relative z-10 max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl flex flex-col gap-3 text-start">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-label-md text-on-footer-muted">
                <a href="{{ route('home', ['locale' => $currentLocale]) }}" class="hover:text-on-primary transition-colors">{{ __('nav_home') }}</a>
                <span aria-hidden="true">/</span>
                <span class="text-on-primary">{{ __('nav_programs') }}</span>
            </nav>
            <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold leading-tight tracking-tight text-on-primary text-balance max-w-3xl">
                {{ __('programs_hero_title') }}
            </h1>
            <p class="text-body-lg text-on-footer-muted max-w-2xl text-pretty">
                {{ __('section_programs_subtitle') }}
            </p>
        </div>
    </section>

    {{-- 3. Section 1: Program Unggulan Sekolah (3-Column Featured Bento Cards) --}}
    <section id="unggulan" class="bg-surface py-section-md lg:py-section-lg">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl">
            <div class="flex flex-col items-center text-center gap-3 mb-12">
                {{-- Subtle Gold 8-Pointed Star Ornament --}}
                <div class="inline-flex items-center gap-2.5">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="5" y="5" width="14" height="14" stroke="#C9A227" stroke-width="1.6"></rect>
                        <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" stroke="#1B5E20" stroke-width="1.4"></rect>
                    </svg>
                    <span class="text-label-md text-terracotta uppercase tracking-widest">{{ __('programs_pillars_badge') }}</span>
                </div>
                <h2 class="text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">
                    {{ __('programs_pillars_title') }}
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($featuredPrograms as $index => $program)
                    @php
                        $iconName = $featuredIcons[$index % count($featuredIcons)];
                        $catKey = 'program_cat_' . strtolower((string) $program->category);
                        $catLabel = \Illuminate\Support\Facades\Lang::has($catKey) ? __($catKey) : $program->category;
                    @endphp
                    @if ($index === 0)
                        {{-- Card 1: Terracotta Theme with Subtle Geometric Border --}}
                        <article class="h-full rounded-2xl bg-terracotta text-on-terracotta krawangan-dark border-2 border-gold-accent/40 p-8 flex flex-col gap-4 shadow-md text-start">
                            <div class="flex items-center justify-between gap-3">
                                <div class="w-12 h-12 rounded-xl bg-on-surface/15 text-gold-accent flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[26px]">{{ $iconName }}</span>
                                </div>
                                <span class="px-3 py-1 rounded-full bg-on-surface/15 border border-gold-accent/40 text-label-md uppercase text-on-terracotta">
                                    {{ $catLabel }}
                                </span>
                            </div>
                            <h3 class="text-title-md text-on-terracotta">{{ $program->title }}</h3>
                            <p class="text-body-md text-on-terracotta text-pretty">{{ $program->description }}</p>
                        </article>
                    @else
                        {{-- Card 2 & 3: White Card with Emerald & Gold Top Border --}}
                        <article class="h-full rounded-2xl bg-surface border border-border-subtle border-t-4 {{ $index === 1 ? 'border-t-primary' : 'border-t-gold-accent' }} p-8 flex flex-col gap-4 shadow-sm relative overflow-hidden text-start">
                            <div class="flex items-center justify-between gap-3">
                                <div class="w-12 h-12 rounded-xl bg-primary-container text-primary flex items-center justify-center border border-gold-accent/30">
                                    <span class="material-symbols-outlined text-[26px]">{{ $iconName }}</span>
                                </div>
                                <span class="px-3 py-1 rounded-full {{ $index === 1 ? 'bg-terracotta-soft text-terracotta' : 'bg-primary-container text-primary' }} text-label-md uppercase">
                                    {{ $catLabel }}
                                </span>
                            </div>
                            <h3 class="text-title-lg text-on-surface">{{ $program->title }}</h3>
                            <p class="text-body-md text-on-surface-muted text-pretty">{{ $program->description }}</p>
                        </article>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Section 2: Metode Pembelajaran & Struktur Kurikulum (Split Layout on #FAFAF8) --}}
    <section id="metode-kurikulum" class="bg-surface-alabaster krawangan-light py-section-md lg:py-section-lg border-y border-border-subtle">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl lg:gap-12 items-center">
                {{-- Left Column: Narrative & Daily Rhythm --}}
                <div class="lg:col-span-6 flex flex-col items-start gap-5 text-start">
                    <span class="px-3.5 py-1 rounded-full bg-primary-container text-primary text-label-md uppercase tracking-wider">{{ __('programs_method_badge') }}</span>
                    <h2 class="text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">
                        {{ __('programs_method_title') }}
                    </h2>
                    <p class="text-body-lg text-on-surface-muted text-pretty">
                        {{ __('programs_method_desc') }}
                    </p>

                    <div class="flex flex-col gap-4 pt-2 w-full">
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-lg bg-primary-container text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">forum</span>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <h3 class="text-title-md text-on-surface">{{ __('programs_method_1_title') }}</h3>
                                <p class="text-body-md text-on-surface-muted">{{ __('programs_method_1_desc') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-lg bg-terracotta-soft text-terracotta flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">supervisor_account</span>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <h3 class="text-title-md text-on-surface">{{ __('programs_method_2_title') }}</h3>
                                <p class="text-body-md text-on-surface-muted">{{ __('programs_method_2_desc') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-lg bg-primary-container text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]">workspace_premium</span>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <h3 class="text-title-md text-on-surface">{{ __('programs_method_3_title') }}</h3>
                                <p class="text-body-md text-on-surface-muted">{{ __('programs_method_3_desc') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Visual Schedule / Curriculum Card --}}
                <div class="lg:col-span-6">
                    <div class="rounded-2xl bg-surface border border-border-subtle shadow-md overflow-hidden">
                        <div class="bg-primary krawangan-dark px-6 py-4 flex items-center justify-between border-b border-gold-accent/25 text-start">
                            <div class="flex flex-col gap-0.5">
                                <span class="text-[11px] font-semibold text-gold-accent uppercase tracking-widest">{{ __('programs_rhythm_badge') }}</span>
                                <h3 class="text-title-lg text-on-primary">{{ __('programs_rhythm_title') }}</h3>
                            </div>
                            <span class="w-10 h-10 rounded-xl bg-on-primary/10 border border-gold-accent/30 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px] text-gold-accent" aria-hidden="true">schedule</span>
                            </span>
                        </div>

                        <div class="p-6 lg:p-7 text-start">
                            <ol class="relative ms-4 border-s-2 border-border-subtle space-y-6">
                                {{-- Step 1: Pagi --}}
                                <li class="ps-7 relative">
                                    <span class="absolute -start-[17px] top-0.5 w-8 h-8 rounded-full bg-primary text-on-primary ring-4 ring-surface flex items-center justify-center shadow-xs">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">school</span>
                                    </span>
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <span class="px-2.5 py-0.5 rounded-full bg-primary-container text-primary text-[11px] font-bold tabular-nums">07.00 – 12.30</span>
                                        <span class="text-label-md text-terracotta font-semibold">{{ __('programs_rhythm_1_period') }}</span>
                                    </div>
                                    <h4 class="text-title-md text-on-surface leading-snug">{{ __('programs_rhythm_1_title') }}</h4>
                                    <p class="text-body-sm text-on-surface-muted mt-0.5">{{ __('programs_rhythm_1_desc') }}</p>
                                </li>

                                {{-- Step 2: Siang – Malam --}}
                                <li class="ps-7 relative">
                                    <span class="absolute -start-[17px] top-0.5 w-8 h-8 rounded-full bg-terracotta text-on-terracotta ring-4 ring-surface flex items-center justify-center shadow-xs">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">menu_book</span>
                                    </span>
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <span class="px-2.5 py-0.5 rounded-full bg-terracotta/12 text-terracotta text-[11px] font-bold">{{ __('programs_rhythm_2_time') }}</span>
                                        <span class="text-label-md text-primary font-semibold">{{ __('programs_rhythm_2_period') }}</span>
                                    </div>
                                    <h4 class="text-title-md text-on-surface leading-snug">{{ __('programs_rhythm_2_title') }}</h4>
                                    <p class="text-body-sm text-on-surface-muted mt-0.5">{{ __('programs_rhythm_2_desc') }}</p>
                                </li>

                                {{-- Step 3: Tahunan --}}
                                <li class="ps-7 relative">
                                    <span class="absolute -start-[17px] top-0.5 w-8 h-8 rounded-full bg-gold-accent text-on-surface ring-4 ring-surface flex items-center justify-center shadow-xs">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">emoji_events</span>
                                    </span>
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <span class="px-2.5 py-0.5 rounded-full bg-gold-accent/20 text-on-surface text-[11px] font-bold">{{ __('programs_rhythm_3_time') }}</span>
                                        <span class="text-label-md text-terracotta font-semibold">{{ __('programs_rhythm_3_period') }}</span>
                                    </div>
                                    <h4 class="text-title-md text-on-surface leading-snug">{{ __('programs_rhythm_3_title') }}</h4>
                                    <p class="text-body-sm text-on-surface-muted mt-0.5">{{ __('programs_rhythm_3_desc') }}</p>
                                </li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Section 3: Ekstrakurikuler & Pengembangan Diri --}}
    <section id="ekstrakurikuler" class="bg-surface py-section-md lg:py-section-lg" x-data="{ category: 'all' }">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl flex flex-col gap-10">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="flex flex-col gap-2 text-start">
                    <span class="text-label-md text-terracotta uppercase tracking-widest">{{ __('programs_ekskul_badge') }}</span>
                    <h2 class="text-headline-lg-mobile md:text-headline-lg text-on-surface">{{ __('programs_ekskul_title') }}</h2>
                </div>

                <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter Ekstrakurikuler">
                    <button type="button"
                            @click="category = 'all'"
                            :class="category === 'all' ? 'bg-primary text-on-primary' : 'bg-surface-alabaster border border-border-subtle text-on-surface-muted hover:text-primary'"
                            class="px-4 py-1.5 rounded-full text-label-md transition-colors">
                        {{ __('btn_view_all') }}
                    </button>
                    @foreach ($categories as $cat)
                        @php
                            $ekskulCatKey = 'program_cat_' . strtolower((string) $cat);
                            $ekskulCatLabel = \Illuminate\Support\Facades\Lang::has($ekskulCatKey) ? __($ekskulCatKey) : $cat;
                        @endphp
                        <button type="button"
                                @click="category = '{{ $cat }}'"
                                :class="category === '{{ $cat }}' ? 'bg-primary text-on-primary' : 'bg-surface-alabaster border border-border-subtle text-on-surface-muted hover:text-primary'"
                                class="px-4 py-1.5 rounded-full text-label-md uppercase transition-colors">
                            {{ $ekskulCatLabel }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
                @foreach ($extracurriculars as $index => $ekskul)
                    @php
                        $isPetaAdab = str_contains(strtolower($ekskul->slug), 'peta-adab');
                        $iconName = $ekskulIcons[$index % count($ekskulIcons)];
                    @endphp
                    <article x-show="category === 'all' || category === '{{ $ekskul->category }}'"
                             x-transition
                             class="h-full rounded-2xl {{ $isPetaAdab ? 'bg-surface-alabaster border-2 border-gold-accent' : 'bg-surface border border-border-subtle' }} p-7 flex flex-col gap-4 shadow-sm text-start">
                        @if ($isPetaAdab)
                            <div class="flex items-center justify-between gap-2">
                                <div class="w-11 h-11 rounded-xl bg-primary text-on-primary flex items-center justify-center">
                                    <span class="material-symbols-outlined text-[24px]">{{ $iconName }}</span>
                                </div>
                                <span class="px-3 py-1 rounded-full bg-gold-accent text-on-surface text-label-md">{{ __('programs_ekskul_iconic') }}</span>
                            </div>
                        @else
                            <div class="w-11 h-11 rounded-xl {{ $index % 2 === 0 ? 'bg-terracotta-soft text-terracotta' : 'bg-primary-container text-primary' }} flex items-center justify-center">
                                <span class="material-symbols-outlined text-[24px]">{{ $iconName }}</span>
                            </div>
                        @endif
                        <h3 class="text-title-lg text-on-surface">{{ $ekskul->title }}</h3>
                        <p class="text-body-md text-on-surface-muted text-pretty">{{ $ekskul->description }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Bottom Call-to-Action (Open Editorial Split Layout with 3-Student Showcase, No Card Box) --}}
    <section class="relative overflow-hidden bg-surface-alabaster krawangan-light border-t border-border-subtle py-14 lg:py-20">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                {{-- Start: Editorial Copy & Actions --}}
                <div class="lg:col-span-6 flex flex-col items-start gap-5 text-start">
                    <span class="inline-flex items-center gap-2 text-label-md text-terracotta uppercase tracking-widest">
                        <span class="w-2 h-2 rounded-full bg-gold-accent"></span>
                        <span>{{ __('programs_cta_badge') }}</span>
                    </span>

                    <h2 class="text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">
                        {{ __('programs_cta_title') }}
                    </h2>

                    <p class="text-body-lg text-on-surface-muted max-w-xl text-pretty">
                        {{ __('programs_cta_subtitle') }}
                    </p>

                    <div class="flex flex-wrap items-center gap-gutter-md pt-2">
                        <a href="{{ route('contact', ['locale' => $currentLocale]) }}#spmb"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg bg-primary text-on-primary text-label-lg transition-opacity duration-150 hover:opacity-90 shadow-sm">
                            <span>{{ __('programs_cta_btn_register') }} &#8599;</span>
                        </a>
                        <a href="{{ route('achievements', ['locale' => $currentLocale]) }}"
                           class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg border border-border-subtle bg-surface text-on-surface text-label-lg transition-colors duration-150 hover:border-primary hover:text-primary">
                            <span>{{ __('programs_cta_btn_achievements') }}</span>
                        </a>
                    </div>
                </div>

                {{-- End: 3-Student Pose Showcase (No Card Container) --}}
                <div class="lg:col-span-6">
                    <div class="grid grid-cols-3 items-end gap-3 sm:gap-4 max-w-lg mx-auto lg:ms-auto lg:me-0 pt-6">
                        <div class="rounded-t-full rounded-b-2xl overflow-hidden border-2 border-primary/30 shadow-md bg-surface">
                            <img src="{{ asset('storage/seeders/alumni-male.jpg') }}"
                                 alt="Siswa Putra SMA Al-Itsbatiyah"
                                 loading="lazy"
                                 class="w-full h-44 sm:h-52 object-cover object-top">
                        </div>

                        <div class="rounded-t-full rounded-b-2xl overflow-hidden border-2 border-gold-accent shadow-xl bg-surface -mt-6">
                            <img src="{{ asset('storage/seeders/prestasi-akademik.jpg') }}"
                                 alt="Siswa Berprestasi SMA Al-Itsbatiyah"
                                 loading="lazy"
                                 class="w-full h-56 sm:h-64 object-cover object-top">
                        </div>

                        <div class="rounded-t-full rounded-b-2xl overflow-hidden border-2 border-terracotta/40 shadow-md bg-surface">
                            <img src="{{ asset('storage/seeders/alumni-female.jpg') }}"
                                 alt="Siswi Putri SMA Al-Itsbatiyah"
                                 loading="lazy"
                                 class="w-full h-44 sm:h-52 object-cover object-top">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
