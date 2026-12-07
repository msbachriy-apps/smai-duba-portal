@extends('layouts.app')

@section('content')
    @php
        $currentLocale = app()->getLocale();
        $programIcons = ['menu_book', 'history_edu', 'explore'];
        $identitasMeta = is_array($identitas?->meta) ? $identitas->meta : [];
        $configuredHeroImages = is_array($identitasMeta['hero_images'] ?? null) ? array_filter($identitasMeta['hero_images']) : [];
        $heroSlides = !empty($configuredHeroImages)
            ? array_values(array_unique(array_map(fn ($path) => asset('storage/' . $path), $configuredHeroImages)))
            : array_values(array_unique(array_filter([
                $identitas?->image_url ?? asset('storage/seeders/hero-building.jpg'),
                asset('storage/seeders/facility-kelas.jpg'),
                asset('storage/seeders/facility-lab.jpg'),
                asset('storage/seeders/facility-perpus.jpg'),
            ])));
        $heroTitleCustom = $identitas?->getTranslation('title', $currentLocale, false);
        $heroTitleText = ($heroTitleCustom && !in_array($heroTitleCustom, [
            'Identitas Sekolah',
            'School Identity',
            'هوية المدرسة',
            'SMA Al-Itsbatiyah Darul Ulum Banyuanyar',
            'Al-Itsbatiyah Islamic Senior High School Darul Ulum Banyuanyar',
            'مدرسة الإثباتية الثانوية الإسلامية دار العلوم بانيوانيار',
        ], true))
            ? $heroTitleCustom
            : __('hero_title');
        $heroSubtitleCustom = $identitas?->getTranslation('subtitle', $currentLocale, false);
        $heroSubtitleText = ($heroSubtitleCustom && !str_starts_with($heroSubtitleCustom, 'NPSN:') && !str_starts_with($heroSubtitleCustom, 'الرقم الوطني'))
            ? $heroSubtitleCustom
            : __('hero_subtitle');
        $statFounded = !empty($identitasMeta['stat_founded']) ? $identitasMeta['stat_founded'] : __('stat_founded_value');
        $rawAccreditation = !empty($identitasMeta['stat_accreditation'])
            ? $identitasMeta['stat_accreditation']
            : ($identitasMeta['akreditasi'] ?? 'B');
        $accreditationPrefix = match ($currentLocale) {
            'en' => 'Accreditation',
            'ar' => 'اعتماد',
            default => 'Akreditasi',
        };
        $statAccreditation = str_contains(strtolower((string) $rawAccreditation), 'akreditasi')
            || str_contains(strtolower((string) $rawAccreditation), 'accreditation')
            || str_contains((string) $rawAccreditation, 'اعتماد')
            ? $rawAccreditation
            : trim($accreditationPrefix . ' ' . $rawAccreditation);
    @endphp

    {{-- 2. Hero Section (Full-Width Immersive Editorial Banner with Auto-Sliding Background) --}}
    <section id="beranda"
             x-data="{
                 activeSlide: 0,
                 slides: @js($heroSlides),
                 timer: null,
                 start() {
                     if (this.slides.length <= 1) return;
                     this.timer = setInterval(() => {
                         this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                     }, 5000);
                 },
                 stop() {
                     if (this.timer) clearInterval(this.timer);
                 }
             }"
             x-init="start()"
             @mouseenter="stop()"
             @mouseleave="start()"
             class="relative overflow-hidden bg-footer-forest min-h-[310px] sm:min-h-[420px] lg:min-h-[450px] flex items-center pt-10 pb-20 sm:pt-10 sm:pb-20 lg:pt-12 lg:pb-24">
        {{-- Auto-Sliding Background Images --}}
        <template x-for="(slide, idx) in slides" :key="idx">
            <img :src="slide"
                 alt="{{ __('school_name') }} {{ __('school_subtitle') }}"
                 :fetchpriority="idx === 0 ? 'high' : 'auto'"
                 :loading="idx === 0 ? 'eager' : 'lazy'"
                 decoding="async"
                 :class="activeSlide === idx ? 'opacity-100 scale-100' : 'opacity-0 scale-105'"
                 class="absolute inset-0 w-full h-full object-cover transition-all duration-1000 ease-out pointer-events-none">
        </template>
        {{-- Directional Dark-Emerald Gradient Scrim for Legibility while keeping the school monument illustration clear --}}
        <div class="absolute inset-0 bg-gradient-to-r rtl:bg-gradient-to-l from-footer-forest/95 via-primary/70 to-primary/20" aria-hidden="true"></div>
        <div class="absolute inset-0 krawangan-dark" aria-hidden="true"></div>

        {{-- Hero Background Slide Dots --}}
        <div x-show="slides.length > 1" x-cloak class="absolute bottom-13 sm:bottom-16 end-4 sm:end-6 lg:end-12 z-20 flex items-center gap-1.5">
            <template x-for="(slide, idx) in slides" :key="'dot-' + idx">
                <button type="button"
                        @click="activeSlide = idx"
                        :aria-label="'Slide ' + (idx + 1)"
                        :class="activeSlide === idx ? 'w-6 bg-gold-accent' : 'w-2 bg-on-footer/40 hover:bg-on-footer/70'"
                        class="h-1.5 rounded-full transition-all duration-300"></button>
            </template>
        </div>

        {{-- Futuristic Islamic Geometric Rub el Hizb Accent --}}
        <svg class="hidden lg:block absolute end-12 top-1/2 -translate-y-1/2 w-56 h-56 opacity-15 pointer-events-none" viewBox="0 0 100 100" fill="none" aria-hidden="true">
            <rect x="20" y="20" width="60" height="60" stroke="#C9A227" stroke-width="1.4"></rect>
            <rect x="20" y="20" width="60" height="60" transform="rotate(45 50 50)" stroke="#FFFFFF" stroke-width="1.4"></rect>
            <circle cx="50" cy="50" r="22" stroke="#C9A227" stroke-width="1"></circle>
            <circle cx="50" cy="50" r="8" stroke="#8BC34A" stroke-width="1.2"></circle>
        </svg>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-gutter-lg lg:px-gutter-xl w-full">
            <div class="max-w-2xl flex flex-col items-start gap-5 sm:gap-4 lg:gap-5 text-start">
                <div class="{{ $currentLocale === 'ar' ? 'space-y-3 sm:space-y-3.5' : 'space-y-2 sm:space-y-2.5' }}">
                    <p @if ($currentLocale === 'ar') style="font-family: 'Noto Kufi Arabic', 'IBM Plex Sans Arabic', sans-serif;" @endif
                       class="{{ $currentLocale === 'ar' ? 'text-sm sm:text-base md:text-lg font-medium tracking-normal leading-relaxed' : 'text-xs sm:text-sm font-bold uppercase tracking-[0.08em] sm:tracking-[0.12em] leading-snug' }} text-gold-accent">
                        {{ __('hero_badge') }}
                    </p>

                    <h1 class="text-2xl sm:text-3xl md:text-4xl {{ $currentLocale === 'ar' ? 'lg:text-[38px] leading-[1.45] tracking-normal' : 'lg:text-[40px] leading-[1.18] tracking-tight' }} font-bold text-on-footer text-balance">
                        {{ $heroTitleText }}
                    </h1>
                </div>

                <p class="hidden sm:block {{ $currentLocale === 'ar' ? 'text-base sm:text-lg leading-relaxed' : 'text-body-lg' }} text-on-footer-muted max-w-prose text-pretty">
                    {{ $heroSubtitleText }}
                </p>

                <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2.5 sm:gap-gutter-md pt-0.5 sm:pt-1 w-full sm:w-auto">
                    <a href="{{ route('contact', ['locale' => $currentLocale]) }}#spmb"
                       class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 sm:py-3 rounded-lg bg-gold-accent text-on-surface text-label-lg transition-opacity duration-150 hover:opacity-90 shadow-md w-full sm:w-auto">
                        <span>{{ __('home_cta_register') }} &#8599;</span>
                    </a>
                    <a href="{{ route('profile', ['locale' => $currentLocale]) }}"
                       class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 sm:py-3 rounded-lg border border-on-footer/60 bg-footer-forest/30 text-on-footer text-label-lg transition-colors duration-150 hover:bg-surface/15 w-full sm:w-auto">
                        <span>{{ __('home_cta_profile') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Key School Highlights / Quick Stats Strip --}}
    <section aria-label="{{ __('home_stats_aria') }}" class="relative z-20 -mt-10 sm:-mt-12 lg:-mt-14 pb-8 lg:pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg lg:px-gutter-xl">
            <div class="rounded-2xl bg-surface lg:bg-surface/95 lg:backdrop-blur-md border border-border-subtle lg:border-gold-accent/25 shadow-lg lg:shadow-xl p-3 sm:p-5 lg:p-4">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4 lg:gap-0 lg:divide-x rtl:lg:divide-x-reverse divide-border-subtle/70 text-start">
                    {{-- Item 1: 2014 --}}
                    <div class="rounded-xl lg:rounded-none bg-surface-alabaster/90 lg:bg-transparent border border-border-subtle/70 lg:border-0 p-3 sm:p-3.5 lg:px-5 lg:py-2 flex flex-col lg:flex-row lg:items-center gap-1 lg:gap-3.5">
                        <span class="hidden lg:flex w-11 h-11 rounded-xl bg-primary-container text-primary items-center justify-center shrink-0" aria-hidden="true">
                            <span class="material-symbols-outlined text-[22px]">history_edu</span>
                        </span>
                        <div class="flex flex-col gap-0.5 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-lg sm:text-xl lg:text-[22px] font-bold text-primary tabular-nums leading-tight">{{ $statFounded }}</span>
                                <span class="lg:hidden text-primary/70 shrink-0" aria-hidden="true">
                                    <span class="material-symbols-outlined text-[18px]">history_edu</span>
                                </span>
                            </div>
                            <span class="text-xs lg:text-[13px] text-on-surface-muted leading-snug">{{ __('stat_founded_label') }}</span>
                        </div>
                    </div>

                    {{-- Item 2: Akreditasi B --}}
                    <div class="rounded-xl lg:rounded-none bg-surface-alabaster/90 lg:bg-transparent border border-border-subtle/70 lg:border-0 p-3 sm:p-3.5 lg:px-5 lg:py-2 flex flex-col lg:flex-row lg:items-center gap-1 lg:gap-3.5">
                        <span class="hidden lg:flex w-11 h-11 rounded-xl bg-terracotta-soft text-terracotta items-center justify-center shrink-0" aria-hidden="true">
                            <span class="material-symbols-outlined text-[22px]">verified</span>
                        </span>
                        <div class="flex flex-col gap-0.5 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-lg sm:text-xl lg:text-[22px] font-bold text-terracotta leading-tight">{{ $statAccreditation }}</span>
                                <span class="lg:hidden text-terracotta/70 shrink-0" aria-hidden="true">
                                    <span class="material-symbols-outlined text-[18px]">verified</span>
                                </span>
                            </div>
                            <span class="text-xs lg:text-[13px] text-on-surface-muted leading-snug">{{ __('stat_accreditation_label') }}</span>
                        </div>
                    </div>

                    {{-- Item 3: Kurikulum --}}
                    <div class="rounded-xl lg:rounded-none bg-surface-alabaster/90 lg:bg-transparent border border-border-subtle/70 lg:border-0 p-3 sm:p-3.5 lg:px-5 lg:py-2 flex flex-col lg:flex-row lg:items-center gap-1 lg:gap-3.5">
                        <span class="hidden lg:flex w-11 h-11 rounded-xl bg-primary-container text-primary items-center justify-center shrink-0" aria-hidden="true">
                            <span class="material-symbols-outlined text-[22px]">auto_stories</span>
                        </span>
                        <div class="flex flex-col gap-0.5 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-lg sm:text-xl lg:text-[22px] font-bold text-primary tabular-nums leading-tight">{{ __('stat_curriculum_value') }}</span>
                                <span class="lg:hidden text-primary/70 shrink-0" aria-hidden="true">
                                    <span class="material-symbols-outlined text-[18px]">auto_stories</span>
                                </span>
                            </div>
                            <span class="text-xs lg:text-[13px] text-on-surface-muted leading-snug">{{ __('stat_curriculum_label') }}</span>
                        </div>
                    </div>

                    {{-- Item 4: Pesantren --}}
                    <div class="rounded-xl lg:rounded-none bg-surface-alabaster/90 lg:bg-transparent border border-border-subtle/70 lg:border-0 p-3 sm:p-3.5 lg:px-5 lg:py-2 flex flex-col lg:flex-row lg:items-center gap-1 lg:gap-3.5">
                        <span class="hidden lg:flex w-11 h-11 rounded-xl bg-gold-accent/20 text-on-surface items-center justify-center shrink-0" aria-hidden="true">
                            <span class="material-symbols-outlined text-[22px]">account_balance</span>
                        </span>
                        <div class="flex flex-col gap-0.5 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-lg sm:text-xl lg:text-[22px] font-bold text-terracotta leading-tight">{{ __('stat_pesantren_value') }}</span>
                                <span class="lg:hidden text-terracotta/70 shrink-0" aria-hidden="true">
                                    <span class="material-symbols-outlined text-[18px]">account_balance</span>
                                </span>
                            </div>
                            <span class="text-xs lg:text-[13px] text-on-surface-muted leading-snug">{{ __('stat_pesantren_label') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Principal's Welcome & School Identity (2-Column Asymmetric Layout) --}}
    @if ($sambutan)
        <section id="profil" class="bg-surface py-section-md lg:py-section-lg">
            <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl lg:gap-14 items-center">
                    {{-- Start: Framed Principal Portrait --}}
                    <div class="lg:col-span-5">
                        <div class="relative p-4 rounded-2xl bg-surface-alabaster krawangan-light border border-terracotta/30">
                            <div class="rounded-xl overflow-hidden border-2 border-terracotta/60 shadow-md">
                                <img src="{{ $sambutan->image_url }}"
                                     alt="{{ $principal?->name ?? $sambutan->title }}"
                                     loading="lazy"
                                     decoding="async"
                                     class="w-full h-72 sm:h-80 object-cover object-top">
                            </div>
                            <div class="mt-4 flex items-center justify-between px-1">
                                <div class="flex flex-col text-start">
                                    <span class="text-title-md text-on-surface"><bdi dir="ltr">{{ $principal?->name ?? 'KH. Ahmad Fauzi, M.Pd.I.' }}</bdi></span>
                                    <span class="text-label-md text-terracotta">{{ __('home_principal_role') }}</span>
                                </div>
                                <span class="w-8 h-8 rounded-full bg-primary-container text-primary flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[18px]">verified</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- End: Welcome & Profile --}}
                    <div class="lg:col-span-7 flex flex-col items-start gap-5 text-start">
                        <span class="text-label-md text-terracotta uppercase tracking-widest">{{ __('home_welcome_badge') }}</span>
                        <h2 class="text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">
                            {{ __('home_welcome_title') }}
                        </h2>
                        <div class="prose prose-slate max-w-prose text-body-lg text-on-surface-muted text-pretty">
                            {!! $sambutan->content !!}
                        </div>
                        <a href="{{ route('profile', ['locale' => $currentLocale]) }}#visi-misi"
                           class="inline-flex items-center gap-2 text-label-lg text-primary hover:text-terracotta transition-colors duration-150 pt-2">
                            <span>{{ __('home_welcome_link') }} &#8599;</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 5. Program Unggulan & Akademik (3-Column Clean Cards on #FAFAF8) --}}
    <section id="program" class="bg-surface-alabaster krawangan-light py-section-md lg:py-section-lg border-y border-border-subtle">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl">
            <div class="max-w-2xl mb-12 flex flex-col gap-2 text-start">
                <span class="text-label-md text-terracotta uppercase tracking-widest">{{ __('home_programs_badge') }}</span>
                <h2 class="text-headline-lg-mobile md:text-headline-lg text-on-surface">{{ __('home_programs_title') }}</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($featuredPrograms as $index => $program)
                    @php
                        $isTerracotta = $index === 1;
                        $iconName = $programIcons[$index % count($programIcons)];
                        $statFounded = !empty($identitasMeta['stat_founded']) ? $identitasMeta['stat_founded'] : __('stat_founded_value');
        $rawAccreditation = !empty($identitasMeta['stat_accreditation'])
            ? $identitasMeta['stat_accreditation']
            : ($identitasMeta['akreditasi'] ?? 'B');
        $accreditationPrefix = match ($currentLocale) {
            'en' => 'Accreditation',
            'ar' => 'اعتماد',
            default => 'Akreditasi',
        };
        $statAccreditation = str_contains(strtolower((string) $rawAccreditation), 'akreditasi')
            || str_contains(strtolower((string) $rawAccreditation), 'accreditation')
            || str_contains((string) $rawAccreditation, 'اعتماد')
            ? $rawAccreditation
            : trim($accreditationPrefix . ' ' . $rawAccreditation);
    @endphp
                    <article class="h-full rounded-2xl bg-surface border border-border-subtle p-8 flex flex-col gap-4 shadow-sm text-start transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-primary/40">
                        <div class="w-12 h-12 rounded-xl {{ $isTerracotta ? 'bg-terracotta-soft text-terracotta' : 'bg-primary-container text-primary' }} flex items-center justify-center">
                            <span class="material-symbols-outlined text-[26px]">{{ $iconName }}</span>
                        </div>
                        <h3 class="text-title-lg text-on-surface">{{ $program->title }}</h3>
                        <p class="text-body-md text-on-surface-muted text-pretty">{{ $program->description }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. Prestasi & Jejak Alumni Showcase (Split Bento Section) --}}
    <section id="prestasi" class="bg-surface py-section-md lg:py-section-lg" x-data="{ filter: 'all', selected: null }">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-stretch">
                {{-- Left Side: Prestasi Terbaru --}}
                <div class="lg:col-span-7 flex flex-col gap-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex flex-col gap-1 text-start">
                            <span class="text-label-md text-terracotta uppercase tracking-widest">{{ __('home_achievements_badge') }}</span>
                            <h2 class="text-headline-md text-on-surface">{{ __('home_achievements_title') }}</h2>
                        </div>
                        <div class="inline-flex items-center gap-2" role="group" aria-label="{{ __('home_achievements_filter_aria') }}">
                            <button type="button"
                                    @click="filter = 'all'"
                                    :class="filter === 'all' ? 'bg-primary text-on-primary' : 'bg-surface-alabaster border border-border-subtle text-on-surface-muted hover:text-primary'"
                                    class="px-3 py-1.5 rounded-full text-label-md transition-colors">
                                {{ __('filter_all') }}
                            </button>
                            <button type="button"
                                    @click="filter = 'akademik'"
                                    :class="filter === 'akademik' ? 'bg-primary text-on-primary' : 'bg-surface-alabaster border border-border-subtle text-on-surface-muted hover:text-primary'"
                                    class="px-3 py-1.5 rounded-full text-label-md transition-colors">
                                {{ __('cat_akademik') }}
                            </button>
                            <button type="button"
                                    @click="filter = 'non_akademik'"
                                    :class="filter === 'non_akademik' ? 'bg-primary text-on-primary' : 'bg-surface-alabaster border border-border-subtle text-on-surface-muted hover:text-primary'"
                                    class="px-3 py-1.5 rounded-full text-label-md transition-colors">
                                {{ __('cat_non_akademik') }}
                            </button>
                        </div>
                    </div>

                    <div class="flex flex-col gap-4">
                        @foreach ($achievements as $achievement)
                            @php
                                $levelBadgeClass = match ($achievement->level) {
                                    'nasional', 'internasional' => 'bg-primary-container text-primary',
                                    'provinsi' => 'bg-terracotta-soft text-terracotta',
                                    default => 'bg-surface-alabaster border border-border-subtle text-on-surface',
                                };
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
                                $statFounded = !empty($identitasMeta['stat_founded']) ? $identitasMeta['stat_founded'] : __('stat_founded_value');
        $rawAccreditation = !empty($identitasMeta['stat_accreditation'])
            ? $identitasMeta['stat_accreditation']
            : ($identitasMeta['akreditasi'] ?? 'B');
        $accreditationPrefix = match ($currentLocale) {
            'en' => 'Accreditation',
            'ar' => 'اعتماد',
            default => 'Akreditasi',
        };
        $statAccreditation = str_contains(strtolower((string) $rawAccreditation), 'akreditasi')
            || str_contains(strtolower((string) $rawAccreditation), 'accreditation')
            || str_contains((string) $rawAccreditation, 'اعتماد')
            ? $rawAccreditation
            : trim($accreditationPrefix . ' ' . $rawAccreditation);
    @endphp
                            <article x-show="filter === 'all' || filter === '{{ $achievement->category }}'"
                                     x-transition
                                     @click="selected = @js($achPayload)"
                                     role="button"
                                     tabindex="0"
                                     @keydown.enter.prevent="selected = @js($achPayload)"
                                     class="group cursor-pointer rounded-xl border border-border-subtle bg-surface p-5 flex items-center justify-between gap-4 text-start transition hover:border-primary/50 hover:shadow-sm">
                                <div class="flex flex-col gap-1.5">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2.5 py-0.5 rounded-full text-label-md {{ $levelBadgeClass }}">
                                            {{ __('level_' . $achievement->level) }}
                                        </span>
                                        <span class="text-label-md text-on-surface-subtle">
                                            {{ __('cat_' . $achievement->category) }} &bull; {{ $achievement->year }}
                                        </span>
                                    </div>
                                    <h3 class="text-title-md text-on-surface group-hover:text-primary transition-colors">{{ $achievement->title }}</h3>
                                </div>
                                <span class="material-symbols-outlined text-[20px] text-on-surface-subtle group-hover:text-primary shrink-0 rtl:rotate-180" aria-hidden="true">arrow_forward</span>
                            </article>
                        @endforeach
                    </div>
                </div>

                {{-- Right Side: Jejak Alumni Auto-Slider Card in Warm Terracotta --}}
                @if ($featuredAlumniList->isNotEmpty())
                    @php
                        $alumniSlides = $featuredAlumniList->values()->map(fn ($al) => [
                            'name' => $al->full_name,
                            'year' => __('home_alumni_cohort', ['year' => $al->graduation_year]),
                            'role' => collect([$al->major_or_role, $al->institution_name])->filter()->implode(' — '),
                            'testimonial' => $al->testimonial,
                            'image_url' => $al->image_url,
                        ]);
                        $statFounded = !empty($identitasMeta['stat_founded']) ? $identitasMeta['stat_founded'] : __('stat_founded_value');
        $rawAccreditation = !empty($identitasMeta['stat_accreditation'])
            ? $identitasMeta['stat_accreditation']
            : ($identitasMeta['akreditasi'] ?? 'B');
        $accreditationPrefix = match ($currentLocale) {
            'en' => 'Accreditation',
            'ar' => 'اعتماد',
            default => 'Akreditasi',
        };
        $statAccreditation = str_contains(strtolower((string) $rawAccreditation), 'akreditasi')
            || str_contains(strtolower((string) $rawAccreditation), 'accreditation')
            || str_contains((string) $rawAccreditation, 'اعتماد')
            ? $rawAccreditation
            : trim($accreditationPrefix . ' ' . $rawAccreditation);
    @endphp
                    <div id="alumni" class="lg:col-span-5"
                         x-data="{
                             active: 0,
                             slides: @js($alumniSlides),
                             timer: null,
                             start() {
                                 if (this.slides.length > 1) {
                                     this.timer = setInterval(() => { this.active = (this.active + 1) % this.slides.length; }, 5000);
                                 }
                             },
                             stop() { clearInterval(this.timer); }
                         }"
                         x-init="start()"
                         @mouseenter="stop()"
                         @mouseleave="start()">
                        <div class="h-full rounded-2xl bg-terracotta text-on-terracotta krawangan-dark p-5 sm:p-8 flex flex-col justify-between gap-5 sm:gap-6 shadow-md text-start">
                            <div class="flex flex-col gap-5">
                                <div class="flex items-center justify-between">
                                    <span class="text-label-md uppercase tracking-widest text-on-terracotta/85">{{ __('home_alumni_badge') }}</span>
                                    <span class="px-3 py-1 rounded-full bg-surface/15 text-label-md text-on-terracotta" x-text="slides[active].year"></span>
                                </div>

                                <div class="flex items-center gap-4">
                                    <img :src="slides[active].image_url"
                                         :alt="slides[active].name"
                                         class="w-16 h-16 rounded-full object-cover object-top border-2 border-gold-accent shrink-0">
                                    <div class="flex flex-col">
                                        <h3 class="text-title-lg text-on-terracotta" x-text="slides[active].name"></h3>
                                        <span class="text-body-md text-on-terracotta/90" x-text="slides[active].role"></span>
                                    </div>
                                </div>

                                <blockquote class="text-body-lg text-on-terracotta/95 italic text-pretty min-h-[5.5rem]" x-text="'&ldquo;' + slides[active].testimonial + '&rdquo;'"></blockquote>
                            </div>

                            <div class="flex flex-col gap-4">
                                <div x-show="slides.length > 1" class="flex items-center justify-center gap-1.5">
                                    <template x-for="(s, idx) in slides" :key="idx">
                                        <button type="button"
                                                @click="active = idx"
                                                :class="active === idx ? 'w-6 bg-gold-accent' : 'w-2 bg-surface/35 hover:bg-surface/60'"
                                                class="h-2 rounded-full transition-all"
                                                :aria-label="'Alumni ' + (idx + 1)"></button>
                                    </template>
                                </div>

                                <a href="{{ route('alumni.index', ['locale' => $currentLocale]) }}#tracer-study"
                                   class="inline-flex items-center justify-center gap-2 w-full px-6 py-3.5 rounded-lg bg-surface text-terracotta text-label-lg transition-colors duration-150 hover:bg-surface-alabaster">
                                    <span>{{ __('home_alumni_cta') }} &#8599;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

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
                            <div class="pt-3 border-t border-border-subtle flex items-center justify-between gap-3">
                                <a href="{{ route('achievements', ['locale' => $currentLocale]) }}" class="text-label-lg text-primary hover:underline">
                                    {{ __('btn_view_all') }} &#8599;
                                </a>
                                <button type="button" @click="selected = null" class="rounded-lg border border-border-subtle px-4 py-2 text-label-md text-on-surface-muted hover:text-on-surface">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    {{-- 7. Berita & Artikel Kegiatan (Clean 1+4 Editorial News Showcase) --}}
    @if ($articles->isNotEmpty())
        @php
            $leadArticle = $articles->first();
            $sideArticles = $articles->slice(1)->values();
        @endphp
        <section id="artikel" class="bg-surface-alabaster py-section-md lg:py-section-lg border-t border-border-subtle">
            <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg lg:px-gutter-xl">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4 mb-6 sm:mb-8">
                    <div class="flex flex-col gap-1.5 text-start">
                        <span class="text-label-md text-terracotta uppercase tracking-widest">{{ __('home_articles_badge') }}</span>
                        <h2 class="text-headline-lg-mobile md:text-headline-lg text-on-surface">{{ __('home_articles_title') }}</h2>
                    </div>
                    <a href="{{ route('articles.index', ['locale' => $currentLocale]) }}"
                       class="inline-flex items-center gap-1.5 text-label-lg text-primary hover:text-terracotta transition-colors duration-150 shrink-0 self-start sm:self-auto">
                        <span>{{ __('home_articles_all') }} &#8599;</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-6 items-stretch">
                    {{-- Featured Lead Article --}}
                    @if ($leadArticle)
                        <article class="group lg:col-span-6 h-full rounded-2xl bg-surface border border-border-subtle overflow-hidden shadow-xs flex flex-col text-start transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-primary/40">
                            <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $leadArticle->slug]) }}"
                               class="block overflow-hidden bg-surface-alabaster">
                                <img src="{{ $leadArticle->image_url }}"
                                     alt="{{ $leadArticle->title }}"
                                     loading="lazy"
                                     decoding="async"
                                     class="w-full aspect-[16/10] object-cover transition-transform duration-300 group-hover:scale-105">
                            </a>
                            <div class="p-4 sm:p-6 flex flex-col justify-between gap-3 flex-1">
                                <div class="flex flex-col gap-2">
                                    <div class="flex items-center justify-between gap-2">
                                        @if ($leadArticle->category)
                                            <span class="px-2.5 py-0.5 rounded-full bg-primary-container text-primary text-[11px] font-bold">
                                                {{ $leadArticle->category->name }}
                                            </span>
                                        @endif
                                        <span class="text-[11px] font-medium text-on-surface-subtle tabular-nums">
                                            {{ $leadArticle->published_at?->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                    <h3 class="text-base sm:text-xl font-bold leading-snug text-on-surface line-clamp-2 group-hover:text-primary transition-colors">
                                        <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $leadArticle->slug]) }}">
                                            {{ $leadArticle->title }}
                                        </a>
                                    </h3>
                                    @if ($leadArticle->excerpt)
                                        <p class="line-clamp-2 text-xs sm:text-sm text-on-surface-muted leading-relaxed">
                                            {{ $leadArticle->excerpt }}
                                        </p>
                                    @endif
                                </div>

                                <div class="pt-2 border-t border-border-subtle/70 flex items-center justify-end">
                                    <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $leadArticle->slug]) }}"
                                       class="inline-flex items-center gap-1 text-xs font-bold text-primary group-hover:text-terracotta transition-colors">
                                        <span>{{ __('btn_read_more') }}</span>
                                        <span aria-hidden="true" class="rtl:rotate-180">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endif

                    {{-- Side Compact List (Up to 4 Articles) --}}
                    @if ($sideArticles->isNotEmpty())
                        <div class="lg:col-span-6 flex flex-col justify-between gap-3">
                            @foreach ($sideArticles as $idx => $article)
                                <article class="group flex-1 rounded-xl bg-surface border border-border-subtle p-3 sm:p-3.5 flex items-center gap-3.5 text-start shadow-xs transition-all duration-200 hover:border-primary/40 hover:shadow-sm">
                                    <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $article->slug]) }}"
                                       class="w-24 h-20 sm:w-28 sm:h-22 shrink-0 overflow-hidden rounded-lg bg-surface-alabaster">
                                        <img src="{{ $article->image_url }}"
                                             alt="{{ $article->title }}"
                                             loading="lazy"
                                             decoding="async"
                                             class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    </a>
                                    <div class="flex flex-col gap-1 min-w-0 flex-1">
                                        <div class="flex items-center gap-2 text-[10px] sm:text-[11px]">
                                            @if ($article->category)
                                                <span class="font-bold uppercase tracking-wide {{ $idx % 2 === 1 ? 'text-terracotta' : 'text-primary' }} truncate">
                                                    {{ $article->category->name }}
                                                </span>
                                                <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                            @endif
                                            <span class="text-on-surface-subtle tabular-nums shrink-0">
                                                {{ $article->published_at?->translatedFormat('d M Y') }}
                                            </span>
                                        </div>
                                        <h3 class="text-xs sm:text-sm font-bold leading-snug text-on-surface line-clamp-2 group-hover:text-primary transition-colors">
                                            <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $article->slug]) }}">
                                                {{ $article->title }}
                                            </a>
                                        </h3>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- 8. Mitra Pendidikan, Kementerian & Perguruan Tinggi (tepat di atas Footer) --}}
    <section aria-label="Mitra Pendidikan dan Perguruan Tinggi" class="bg-surface py-12 border-t border-border-subtle">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl">
            <div class="text-center mb-8">
                <span class="text-label-md text-terracotta uppercase tracking-widest">{{ __('home_partners_badge') }}</span>
                <h2 class="mt-1 text-title-lg text-on-surface">{{ __('home_partners_title') }}</h2>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 items-stretch">
                @foreach ([
                    ['icon' => 'account_balance', 'name' => 'Kemendikdasmen RI', 'sub' => 'Kementerian Pendidikan'],
                    ['icon' => 'school', 'name' => 'Direktorat SMA', 'sub' => 'Pembinaan Menengah Atas'],
                    ['icon' => 'mosque', 'name' => 'PP. Banyuanyar', 'sub' => 'Yayasan Darul Ulum'],
                    ['icon' => 'menu_book', 'name' => 'Al-Azhar Cairo', 'sub' => 'Mitra Studi Timur Tengah'],
                    ['icon' => 'science', 'name' => 'ITS Surabaya', 'sub' => 'Mitra Riset & Teknologi'],
                    ['icon' => 'explore', 'name' => 'UIN Sunan Ampel', 'sub' => 'Kemitraan Akademik'],
                ] as $partner)
                    <div class="rounded-xl border border-border-subtle bg-surface-alabaster px-4 py-5 flex flex-col items-center justify-center text-center gap-2 hover:border-primary/40 transition-colors">
                        <div class="w-10 h-10 rounded-full bg-primary-container text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $partner['icon'] }}</span>
                        </div>
                        <div class="text-label-lg text-on-surface leading-tight">{{ $partner['name'] }}</div>
                        <div class="text-[11px] font-medium text-on-surface-subtle leading-tight">{{ $partner['sub'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
