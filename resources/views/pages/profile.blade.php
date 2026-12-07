@extends('layouts.app')

@section('title', __('nav_profile') . ' — ' . __('school_name'))

@section('content')
    @php
        $currentLocale = app()->getLocale();
        $principal = $staffs->where('category', 'pimpinan')->first();
        $identitasMeta = $profiles['identitas']?->meta ?? [];
    @endphp

    {{-- 2. Editorial Page Header --}}
    <section class="bg-surface-alabaster krawangan-light border-b border-border-subtle py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl flex flex-col gap-3 text-start">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-label-md text-on-surface-muted">
                <a href="{{ route('home', ['locale' => $currentLocale]) }}" class="hover:text-primary transition-colors">{{ __('nav_home') }}</a>
                <span aria-hidden="true">/</span>
                <span class="text-terracotta">{{ __('footer_nav_profile') }}</span>
            </nav>
            <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold leading-tight tracking-tight text-on-surface text-balance">
                {{ __('profile_hero_title') }}
            </h1>
            <p class="text-body-lg text-on-surface-muted max-w-2xl text-pretty">
                {{ __('profile_hero_subtitle') }}
            </p>
        </div>
    </section>

    {{-- 3. Section 1: Sambutan Kepala Sekolah (40% / 60% Editorial Feature) --}}
    @if (isset($profiles['sambutan']))
        <section id="sambutan" class="bg-surface py-section-md lg:py-section-lg">
            <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl lg:gap-12 items-center">
                    {{-- Left (5 cols): Portrait Card with Warm Terracotta Nameplate --}}
                    <div class="lg:col-span-5">
                        <div class="rounded-2xl overflow-hidden border border-border-subtle shadow-md bg-surface">
                            <img src="{{ $profiles['sambutan']->image_url }}"
                                 alt="{{ $principal?->name ?? $profiles['sambutan']->title }}"
                                 loading="lazy"
                                 decoding="async"
                                 class="w-full h-72 sm:h-80 object-cover object-top">
                            <div class="bg-terracotta text-on-terracotta px-6 py-4 text-start">
                                <h3 class="text-title-lg text-on-terracotta"><bdi dir="ltr">{{ $principal?->name ?? 'KH. Ahmad Fauzi, M.Pd.I.' }}</bdi></h3>
                                <p class="text-label-md text-on-terracotta/90">{{ __('home_principal_role') }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Right (7 cols): Quote Icon, Heading, Message & Signature --}}
                    <div class="lg:col-span-7 flex flex-col items-start gap-5 text-start">
                        <div class="w-12 h-12 rounded-xl bg-terracotta-soft text-gold-accent flex items-center justify-center">
                            <span class="material-symbols-outlined text-[28px]" style="font-variation-settings: 'FILL' 1;">format_quote</span>
                        </div>
                        <h2 class="text-headline-lg-mobile md:text-headline-lg text-on-surface">
                            {{ $profiles['sambutan']->title }}
                        </h2>
                        <div class="prose prose-slate max-w-prose text-body-lg text-on-surface-muted text-pretty">
                            {!! $profiles['sambutan']->content !!}
                        </div>
                        {{-- Clean Signature Graphic --}}
                        <div class="pt-2 flex flex-col gap-1">
                            <svg width="150" height="44" viewBox="0 0 150 44" fill="none" aria-label="Tanda tangan Kepala Sekolah">
                                <path d="M8 34C18 14 28 8 34 26C38 36 48 12 58 20C64 25 68 32 76 22C84 12 96 18 108 24C120 30 132 20 142 22" stroke="#1B5E20" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M22 36H126" stroke="#C9A227" stroke-width="1.2" stroke-linecap="round"></path>
                            </svg>
                            <span class="text-label-md text-on-surface-subtle">Pamekasan, Darul Ulum Banyuanyar</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 4. Section 2: Tentang Kami & Sejarah Singkat (on #FAFAF8) --}}
    <section id="sejarah" class="bg-surface-alabaster krawangan-light py-section-md lg:py-section-lg border-y border-border-subtle">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl lg:gap-12 items-start">
                {{-- Left Column: Narrative --}}
                <div class="lg:col-span-7 flex flex-col gap-5 text-start">
                    <span class="text-label-md text-terracotta uppercase tracking-widest">{{ __('profile_about_badge') }}</span>
                    @if (isset($profiles['sejarah']))
                        <h2 class="text-headline-lg-mobile md:text-headline-lg text-on-surface text-balance">
                            {{ $profiles['sejarah']->subtitle ?? $profiles['sejarah']->title }}
                        </h2>
                        <div class="prose prose-slate max-w-none text-body-lg text-on-surface-muted text-pretty">
                            {!! $profiles['sejarah']->content !!}
                        </div>
                    @endif
                </div>

                {{-- Right Column: Identitas Resmi Sekolah Card --}}
                <div class="lg:col-span-5">
                    <div class="rounded-2xl bg-surface border border-border-subtle shadow-sm p-6 lg:p-8 flex flex-col gap-5 text-start">
                        <div class="flex items-center justify-between border-b border-border-subtle pb-4">
                            <h3 class="text-title-lg text-on-surface">{{ __('profile_official_identity') }}</h3>
                            <span class="px-3 py-1 rounded-full bg-primary-container text-primary text-label-md">{{ __('profile_status_active') }}</span>
                        </div>
                        <dl class="flex flex-col gap-4">
                            <div class="flex flex-col gap-0.5 border-b border-border-subtle pb-3">
                                <dt class="text-label-md text-on-surface-subtle">NPSN</dt>
                                <dd class="text-title-md text-primary tabular-nums">{{ $identitasMeta['npsn'] ?? '69774631' }}</dd>
                            </div>
                            <div class="flex flex-col gap-0.5 border-b border-border-subtle pb-3">
                                <dt class="text-label-md text-on-surface-subtle">{{ __('profile_accreditation_label') }}</dt>
                                <dd class="text-title-md text-on-surface">{{ __('profile_accreditation_value') }} {{ $identitasMeta['akreditasi'] ?? 'B' }}</dd>
                            </div>
                            <div class="flex flex-col gap-0.5 border-b border-border-subtle pb-3">
                                <dt class="text-label-md text-on-surface-subtle">{{ __('profile_permit_label') }}</dt>
                                <dd class="text-body-md text-on-surface tabular-nums">{{ __('profile_permit_date') }}</dd>
                            </div>
                            <div class="flex flex-col gap-0.5 border-b border-border-subtle pb-3">
                                <dt class="text-label-md text-on-surface-subtle">{{ __('profile_foundation_label') }}</dt>
                                <dd class="text-body-md text-on-surface">{{ __('profile_foundation_name') }}</dd>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <dt class="text-label-md text-on-surface-subtle">{{ __('profile_address_label') }}</dt>
                                <dd class="text-body-md text-on-surface-muted">{{ ($currentLocale === 'id' && (!empty($identitasMeta['address']) || !empty($identitasMeta['alamat']))) ? ($identitasMeta['address'] ?? $identitasMeta['alamat']) : __('footer_address') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Section 3: Visi, Misi & Nilai Utama (Bento Grid Layout) --}}
    <section id="visi-misi" class="bg-surface py-section-md lg:py-section-lg">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl flex flex-col gap-6">
            {{-- Top Full-Width Highlight Card in Deep Emerald Green --}}
            @if (isset($profiles['visi']))
                <div class="rounded-2xl bg-primary text-on-primary krawangan-dark px-5 py-6 sm:px-8 sm:py-8 lg:px-12 lg:py-10 text-center shadow-sm">
                    <div class="max-w-5xl mx-auto flex flex-col items-center gap-4">
                        <span class="px-4 py-1 rounded-full bg-surface/15 border border-gold-accent/50 text-label-md text-on-primary uppercase tracking-widest">
                            {{ $profiles['visi']->title }}
                        </span>
                        <div class="w-full text-headline-lg-mobile md:text-headline-lg text-on-primary text-center [&_p]:text-center prose prose-invert max-w-none">
                            {!! $profiles['visi']->content !!}
                        </div>
                    </div>
                </div>
            @endif

            {{-- Bottom 2-Column Grid --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                {{-- Left Card: MISI SEKOLAH --}}
                @if (isset($profiles['misi']))
                    @php
                        preg_match_all('/<li[^>]*>(.*?)<\/li>/is', (string) $profiles['misi']->content, $misiMatches);
                        $misiItems = array_values(array_filter(array_map(fn ($item) => trim(strip_tags($item)), $misiMatches[1] ?? [])));
                    @endphp
                    <div class="lg:col-span-7 rounded-2xl bg-surface border border-border-subtle p-5 sm:p-8 flex flex-col justify-start gap-5 sm:gap-6 text-start">
                        <div class="flex flex-col gap-1">
                            <span class="text-label-md text-terracotta uppercase tracking-widest">{{ __('profile_mission_badge') }}</span>
                            <h3 class="text-headline-md text-on-surface">{{ $profiles['misi']->title }}</h3>
                        </div>
                        @if (count($misiItems) > 0)
                            <ul class="flex flex-col gap-4 w-full">
                                @foreach ($misiItems as $misiItem)
                                    <li class="flex items-start gap-3.5">
                                        <span class="w-7 h-7 rounded-lg bg-primary-container border border-primary/20 text-primary flex items-center justify-center shrink-0 mt-0.5">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        </span>
                                        <span class="flex-1 min-w-0 text-body-md text-on-surface-muted leading-relaxed text-justify">{{ $misiItem }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="w-full text-body-md text-on-surface-muted leading-relaxed text-justify space-y-3">
                                {!! $profiles['misi']->content !!}
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Right Card: PILAR KARAKTER SISWA in Warm Terracotta --}}
                <div class="lg:col-span-5 rounded-2xl bg-terracotta text-on-terracotta krawangan-dark p-5 sm:p-8 flex flex-col gap-5 sm:gap-6 text-start">
                    <div class="flex flex-col gap-1">
                        <span class="text-label-md text-on-terracotta/85 uppercase tracking-widest">{{ __('profile_values_badge') }}</span>
                        <h3 class="text-headline-md text-on-terracotta">{{ __('profile_values_title') }}</h3>
                    </div>
                    <div class="flex flex-col gap-4">
                        <div class="rounded-xl bg-on-surface/10 border border-on-terracotta/20 p-4 flex items-start gap-3.5">
                            <span class="material-symbols-outlined text-[22px] text-gold-accent shrink-0 mt-0.5">menu_book</span>
                            <div class="flex flex-col gap-0.5">
                                <h4 class="text-title-md text-on-terracotta">{{ __('profile_pillar_1_title') }}</h4>
                                <p class="text-body-md text-on-terracotta">{{ __('profile_pillar_1_desc') }}</p>
                            </div>
                        </div>
                        <div class="rounded-xl bg-on-surface/10 border border-on-terracotta/20 p-4 flex items-start gap-3.5">
                            <span class="material-symbols-outlined text-[22px] text-gold-accent shrink-0 mt-0.5">favorite</span>
                            <div class="flex flex-col gap-0.5">
                                <h4 class="text-title-md text-on-terracotta">{{ __('profile_pillar_2_title') }}</h4>
                                <p class="text-body-md text-on-terracotta">{{ __('profile_pillar_2_desc') }}</p>
                            </div>
                        </div>
                        <div class="rounded-xl bg-on-surface/10 border border-on-terracotta/20 p-4 flex items-start gap-3.5">
                            <span class="material-symbols-outlined text-[22px] text-gold-accent shrink-0 mt-0.5">verified_user</span>
                            <div class="flex flex-col gap-0.5">
                                <h4 class="text-title-md text-on-terracotta">{{ __('profile_pillar_3_title') }}</h4>
                                <p class="text-body-md text-on-terracotta">{{ __('profile_pillar_3_desc') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Section 4: Struktur Organisasi & Direktori Tenaga Pendidik --}}
    <section id="staff" class="bg-surface py-section-md lg:py-section-lg border-t border-border-subtle">
        <div class="max-w-7xl mx-auto px-gutter-lg lg:px-gutter-xl flex flex-col gap-16">
            {{-- Top: Organization Chart Diagram --}}
            <div class="flex flex-col gap-8">
                <div class="text-center max-w-2xl mx-auto flex flex-col gap-2">
                    <span class="text-label-md text-terracotta uppercase tracking-widest">{{ __('profile_org_badge') }}</span>
                    <h2 class="text-headline-lg-mobile md:text-headline-lg text-on-surface">{{ __('profile_org_title') }}</h2>
                </div>

                <div class="rounded-2xl bg-surface-alabaster border border-border-subtle p-6 lg:p-10 flex flex-col items-center">
                    {{-- Level 1: Yayasan --}}
                    <div class="px-7 py-3.5 rounded-xl bg-primary text-on-primary text-center shadow-sm">
                        <span class="text-label-lg">{{ __('profile_foundation_name') }}</span>
                    </div>

                    {{-- Vertical Connector Level 1 -> Level 2 --}}
                    <div class="w-0.5 h-6 bg-primary" aria-hidden="true"></div>

                    {{-- Level 2: Kepala Sekolah & Komite Sekolah (exact gap-free T-junctions top & bottom) --}}
                    <div class="w-full max-w-lg grid grid-cols-1 sm:grid-cols-2 gap-y-3 sm:gap-y-0">
                        {{-- Col 1: Kepala Sekolah --}}
                        <div class="flex flex-col items-center sm:px-3">
                            <div class="hidden sm:block relative w-full h-5" aria-hidden="true">
                                <span class="absolute top-0 start-1/2 end-0 h-0.5 bg-primary"></span>
                                <span class="block w-0.5 h-full bg-primary mx-auto"></span>
                            </div>
                            <div class="w-full px-5 py-3.5 rounded-xl bg-terracotta text-on-terracotta text-center shadow-sm">
                                <span class="text-label-lg">{{ __('profile_org_principal') }}</span>
                            </div>
                            <div class="hidden sm:block relative w-full h-5" aria-hidden="true">
                                <span class="block w-0.5 h-full bg-primary mx-auto"></span>
                                <span class="absolute bottom-0 start-1/2 end-0 h-0.5 bg-primary"></span>
                            </div>
                        </div>
                        {{-- Col 2: Komite Sekolah --}}
                        <div class="flex flex-col items-center sm:px-3">
                            <div class="hidden sm:block relative w-full h-5" aria-hidden="true">
                                <span class="absolute top-0 start-0 end-1/2 h-0.5 bg-primary"></span>
                                <span class="block w-0.5 h-full bg-primary mx-auto"></span>
                            </div>
                            <div class="w-full px-5 py-3.5 rounded-xl bg-surface border-2 border-primary text-on-surface text-center shadow-xs">
                                <span class="text-label-lg">{{ __('profile_org_committee') }}</span>
                            </div>
                            <div class="hidden sm:block relative w-full h-5" aria-hidden="true">
                                <span class="block w-0.5 h-full bg-primary mx-auto"></span>
                                <span class="absolute bottom-0 start-0 end-1/2 h-0.5 bg-primary"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Vertical Connector Level 2 -> Level 3 --}}
                    <div class="w-0.5 h-6 bg-primary" aria-hidden="true"></div>

                    {{-- Level 3: Wakasek & Tata Usaha (exact gap-free 4-column T-junction) --}}
                    <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-0">
                        <div class="flex flex-col items-center lg:px-2">
                            <div class="hidden lg:block relative w-full h-5" aria-hidden="true">
                                <span class="absolute top-0 start-1/2 end-0 h-0.5 bg-primary"></span>
                                <span class="block w-0.5 h-full bg-primary mx-auto"></span>
                            </div>
                            <div class="w-full rounded-xl bg-surface border border-primary/40 p-4 text-center flex flex-col gap-1 shadow-xs">
                                <span class="text-label-md text-terracotta">{{ __('profile_org_acad_label') }}</span>
                                <span class="text-title-md text-on-surface">{{ __('profile_org_acad_title') }}</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-center lg:px-2">
                            <div class="hidden lg:block relative w-full h-5" aria-hidden="true">
                                <span class="absolute top-0 inset-x-0 h-0.5 bg-primary"></span>
                                <span class="block w-0.5 h-full bg-primary mx-auto"></span>
                            </div>
                            <div class="w-full rounded-xl bg-surface border border-primary/40 p-4 text-center flex flex-col gap-1 shadow-xs">
                                <span class="text-label-md text-terracotta">{{ __('profile_org_student_label') }}</span>
                                <span class="text-title-md text-on-surface">{{ __('profile_org_student_title') }}</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-center lg:px-2">
                            <div class="hidden lg:block relative w-full h-5" aria-hidden="true">
                                <span class="absolute top-0 inset-x-0 h-0.5 bg-primary"></span>
                                <span class="block w-0.5 h-full bg-primary mx-auto"></span>
                            </div>
                            <div class="w-full rounded-xl bg-surface border border-primary/40 p-4 text-center flex flex-col gap-1 shadow-xs">
                                <span class="text-label-md text-terracotta">{{ __('profile_org_infra_label') }}</span>
                                <span class="text-title-md text-on-surface">{{ __('profile_org_infra_title') }}</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-center lg:px-2">
                            <div class="hidden lg:block relative w-full h-5" aria-hidden="true">
                                <span class="absolute top-0 start-0 end-1/2 h-0.5 bg-primary"></span>
                                <span class="block w-0.5 h-full bg-primary mx-auto"></span>
                            </div>
                            <div class="w-full rounded-xl bg-surface border border-primary/40 p-4 text-center flex flex-col gap-1 shadow-xs">
                                <span class="text-label-md text-terracotta">{{ __('profile_org_admin_label') }}</span>
                                <span class="text-title-md text-on-surface">{{ __('profile_org_admin_title') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bottom: Tenaga Pendidik & Kependidikan (Compact One-Glance Cards + Profile Modal) --}}
            @php
                $categoryLabels = [
                    'pimpinan' => __('staff_cat_pimpinan'),
                    'guru' => __('staff_cat_guru'),
                    'tendik' => __('staff_cat_tendik'),
                ];
                $staffItems = $staffs->values()->map(fn ($s, $i) => [
                    'name' => $s->name,
                    'nip_nuptk' => $s->nip_nuptk,
                    'position' => $s->position,
                    'subject' => $s->subject ?: ($categoryLabels[$s->category] ?? ucfirst($s->category)),
                    'quote' => $s->quote ?: __('profile_staff_default_quote'),
                    'category' => $s->category,
                    'category_label' => $categoryLabels[$s->category] ?? ucfirst($s->category),
                    'image_url' => $s->image_url,
                    'accent' => $i % 2 === 0 ? 'text-terracotta' : 'text-primary',
                ]);
            @endphp
            <div id="guru-tendik" class="flex flex-col gap-6"
                 x-data="{
                     filter: 'all',
                     page: 0,
                     perPage: 10,
                     selectedStaff: null,
                     items: @js($staffItems),
                     get filtered() {
                         return this.filter === 'all' ? this.items : this.items.filter(i => i.category === this.filter);
                     },
                     get totalPages() {
                         return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
                     },
                     get visibleItems() {
                         const start = this.page * this.perPage;
                         return this.filtered.slice(start, start + this.perPage);
                     },
                     setFilter(val) {
                         this.filter = val;
                         this.page = 0;
                     }
                 }"
                 @keydown.escape.window="selectedStaff = null">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div class="flex flex-col gap-2 text-start">
                        <span class="text-label-md text-terracotta uppercase tracking-widest">{{ __('profile_staff_badge') }}</span>
                        <h2 class="text-headline-lg-mobile md:text-headline-lg text-on-surface">{{ __('profile_staff_title') }}</h2>
                    </div>
                    <div class="flex flex-wrap items-center gap-2" role="group" aria-label="{{ __('profile_staff_title') }}">
                        @foreach (['all' => __('filter_all'), 'pimpinan' => __('staff_cat_pimpinan'), 'guru' => __('staff_cat_guru'), 'tendik' => __('staff_cat_tendik')] as $key => $label)
                            <button type="button"
                                    @click="setFilter('{{ $key }}')"
                                    :class="filter === '{{ $key }}' ? 'bg-primary text-on-primary' : 'bg-surface-alabaster border border-border-subtle text-on-surface-muted hover:text-primary'"
                                    class="px-4 py-1.5 rounded-full text-label-md transition-colors">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="relative sm:px-14">
                    {{-- Left / Start Slider Button --}}
                    <button type="button"
                            x-show="totalPages > 1"
                            x-cloak
                            @click="page = Math.max(0, page - 1)"
                            :disabled="page === 0"
                            class="hidden sm:inline-flex items-center justify-center w-10 h-10 rounded-full border-2 border-primary/25 bg-surface text-primary shadow-md hover:bg-primary hover:text-on-primary disabled:opacity-35 transition-colors absolute start-0 top-1/2 -translate-y-1/2 z-10"
                            aria-label="Sebelumnya">
                        <span class="material-symbols-outlined text-[20px] rtl:rotate-180">chevron_left</span>
                    </button>

                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-3.5 lg:gap-4 items-stretch">
                        <template x-for="(staff, idx) in visibleItems" :key="staff.name + '-' + idx">
                            <button type="button"
                                    @click="selectedStaff = staff"
                                    class="group h-full rounded-xl bg-surface border border-border-subtle overflow-hidden shadow-sm hover:shadow-md hover:border-primary/40 transition-all duration-200 flex flex-col text-start focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                <div class="relative w-full h-32 sm:h-40 overflow-hidden bg-surface-alabaster">
                                    <img :src="staff.image_url" :alt="staff.name" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="p-2.5 sm:p-3.5 flex-1 flex flex-col justify-between gap-1.5 w-full">
                                    <div class="flex flex-col gap-0.5">
                                        <span class="text-[11px] font-semibold uppercase tracking-wider line-clamp-1" :class="staff.accent" x-text="staff.subject"></span>
                                        <h3 class="text-label-lg font-bold text-on-surface line-clamp-2 leading-snug group-hover:text-primary transition-colors"><bdi dir="ltr" x-text="staff.name"></bdi></h3>
                                        <p class="text-[12px] text-on-surface-muted line-clamp-1" x-text="staff.position"></p>
                                    </div>
                                    <span class="pt-1 inline-flex items-center gap-1 text-[11px] font-semibold text-primary/80 group-hover:text-primary">
                                        <span>{{ __('btn_view_profile') }}</span>
                                        <span class="material-symbols-outlined text-[13px] rtl:rotate-180">arrow_forward</span>
                                    </span>
                                </div>
                            </button>
                        </template>
                    </div>

                    {{-- Right / End Slider Button --}}
                    <button type="button"
                            x-show="totalPages > 1"
                            x-cloak
                            @click="page = Math.min(totalPages - 1, page + 1)"
                            :disabled="page >= totalPages - 1"
                            class="hidden sm:inline-flex items-center justify-center w-10 h-10 rounded-full border-2 border-primary/25 bg-surface text-primary shadow-md hover:bg-primary hover:text-on-primary disabled:opacity-35 transition-colors absolute end-0 top-1/2 -translate-y-1/2 z-10"
                            aria-label="Berikutnya">
                        <span class="material-symbols-outlined text-[20px] rtl:rotate-180">chevron_right</span>
                    </button>
                </div>

                {{-- Staff Profile Detail Modal --}}
                <div x-show="selectedStaff"
                     x-cloak
                     x-transition.opacity
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-xs"
                     @click.self="selectedStaff = null"
                     role="dialog"
                     aria-modal="true"
                     aria-labelledby="staff-modal-title">
                    <div x-show="selectedStaff"
                         x-transition.scale.95
                         class="relative w-full max-w-lg rounded-2xl bg-surface border border-border-subtle shadow-2xl overflow-hidden text-start">
                        <button type="button"
                                @click="selectedStaff = null"
                                aria-label="{{ __('btn_close') }}"
                                class="absolute top-3 end-3 z-10 w-9 h-9 rounded-full bg-surface/90 border border-border-subtle text-on-surface hover:bg-primary hover:text-on-primary flex items-center justify-center transition-colors">
                            <span class="material-symbols-outlined text-[20px]">close</span>
                        </button>

                        <template x-if="selectedStaff">
                            <div class="flex flex-col sm:flex-row">
                                <div class="sm:w-44 shrink-0 bg-surface-alabaster">
                                    <img :src="selectedStaff.image_url" :alt="selectedStaff.name" class="w-full h-56 sm:h-full object-cover object-top">
                                </div>
                                <div class="p-6 flex flex-col justify-between gap-4 flex-1">
                                    <div class="flex flex-col gap-2">
                                        <span class="inline-flex self-start px-2.5 py-0.5 rounded-full bg-primary-container text-primary text-[11px] font-semibold uppercase tracking-wider" x-text="selectedStaff.category_label"></span>
                                        <h3 id="staff-modal-title" class="text-headline-sm font-bold text-on-surface leading-snug"><bdi dir="ltr" x-text="selectedStaff.name"></bdi></h3>
                                        <p class="text-body-md font-medium text-terracotta" x-text="selectedStaff.position"></p>
                                    </div>

                                    <div class="space-y-2 pt-3 border-t border-border-subtle text-body-md">
                                        <div class="flex items-center gap-2 text-on-surface-muted">
                                            <span class="material-symbols-outlined text-[18px] text-primary shrink-0">menu_book</span>
                                            <span x-text="selectedStaff.subject"></span>
                                        </div>
                                        <div x-show="selectedStaff.nip_nuptk" class="flex items-center gap-2 text-on-surface-muted tabular-nums">
                                            <span class="material-symbols-outlined text-[18px] text-primary shrink-0">badge</span>
                                            <span>NIP / NUPTK: <strong class="text-on-surface font-medium" x-text="selectedStaff.nip_nuptk"></strong></span>
                                        </div>
                                    </div>

                                    <blockquote x-show="selectedStaff.quote" class="rounded-xl bg-surface-alabaster border-s-4 border-gold-accent px-4 py-3 text-body-md italic text-on-surface-muted leading-relaxed">
                                        &ldquo;<span x-text="selectedStaff.quote"></span>&rdquo;
                                    </blockquote>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Slider Dot Indicators & Mobile Prev/Next --}}
                <div x-show="totalPages > 1" x-cloak class="flex items-center justify-center gap-3 pt-2">
                    <button type="button"
                            @click="page = Math.max(0, page - 1)"
                            :disabled="page === 0"
                            class="sm:hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-border-subtle bg-surface text-on-surface hover:border-primary hover:text-primary disabled:opacity-40 transition-colors"
                            aria-label="Sebelumnya">
                        <span class="material-symbols-outlined text-[18px] rtl:rotate-180">chevron_left</span>
                    </button>
                    <div class="flex items-center gap-1.5">
                        <template x-for="p in totalPages" :key="p">
                            <button type="button"
                                    @click="page = p - 1"
                                    :class="page === (p - 1) ? 'w-6 bg-primary' : 'w-2 bg-border-subtle hover:bg-primary/50'"
                                    class="h-2 rounded-full transition-all"
                                    :aria-label="'Halaman ' + p"></button>
                        </template>
                    </div>
                    <button type="button"
                            @click="page = Math.min(totalPages - 1, page + 1)"
                            :disabled="page >= totalPages - 1"
                            class="sm:hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-border-subtle bg-surface text-on-surface hover:border-primary hover:text-primary disabled:opacity-40 transition-colors"
                            aria-label="Berikutnya">
                        <span class="material-symbols-outlined text-[18px] rtl:rotate-180">chevron_right</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. Section 5: Sarana & Prasarana (on #FAFAF8) --}}
    @php
        $facilityGalleryPool = [
            asset('storage/seeders/facility-kelas.jpg'),
            asset('storage/seeders/facility-lab.jpg'),
            asset('storage/seeders/facility-perpus.jpg'),
            asset('storage/seeders/hero-building.jpg'),
            asset('storage/seeders/program-pesantren.jpg'),
            asset('storage/seeders/program-falak.jpg'),
        ];
    @endphp
    <section id="fasilitas"
             x-data="{
                 selected: null,
                 activePhoto: 0,
                 openFacility(payload) {
                     this.selected = payload;
                     this.activePhoto = 0;
                 },
                 prevPhoto() {
                     if (!this.selected || !this.selected.photos.length) return;
                     this.activePhoto = (this.activePhoto - 1 + this.selected.photos.length) % this.selected.photos.length;
                 },
                 nextPhoto() {
                     if (!this.selected || !this.selected.photos.length) return;
                     this.activePhoto = (this.activePhoto + 1) % this.selected.photos.length;
                 }
             }"
             class="bg-surface-alabaster py-section-md lg:py-section-lg border-t border-border-subtle">
        <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg lg:px-gutter-xl flex flex-col gap-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5">
                <div class="flex flex-col gap-1.5 text-start">
                    <span class="text-label-md text-terracotta uppercase tracking-widest">{{ __('profile_fac_badge') }}</span>
                    <h2 class="text-headline-lg-mobile md:text-headline-lg text-on-surface">{{ __('profile_fac_title') }}</h2>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-primary-container text-primary text-xs font-semibold tabular-nums">{{ __('profile_fac_pill_class') }}</span>
                    <span class="px-3 py-1 rounded-full bg-primary-container text-primary text-xs font-semibold tabular-nums">{{ __('profile_fac_pill_lab') }}</span>
                    <span class="px-3 py-1 rounded-full bg-primary-container text-primary text-xs font-semibold tabular-nums">{{ __('profile_fac_pill_lib') }}</span>
                    <span class="px-3 py-1 rounded-full bg-terracotta-soft text-terracotta text-xs font-semibold">{{ __('profile_fac_pill_pesantren') }}</span>
                </div>
            </div>

            <div class="flex flex-wrap justify-center gap-3.5 sm:gap-4">
                @foreach ($facilities as $facility)
                    @php
                        $facPhotos = collect([$facility->image_url])
                            ->merge($facilities->where('id', '!=', $facility->id)->pluck('image_url'))
                            ->merge($facilityGalleryPool)
                            ->filter()
                            ->unique()
                            ->take(4)
                            ->values()
                            ->all();
                        $facPayload = [
                            'name' => $facility->name,
                            'description' => $facility->description,
                            'quantity' => $facility->quantity,
                            'photos' => $facPhotos,
                        ];
                    @endphp
                    <article @click="openFacility(@js($facPayload))"
                             role="button"
                             tabindex="0"
                             @keydown.enter.prevent="openFacility(@js($facPayload))"
                             class="group cursor-pointer w-[calc(50%-0.4375rem)] md:w-[calc(33.333%-0.667rem)] lg:w-[calc(25%-0.75rem)] rounded-xl bg-surface border border-border-subtle overflow-hidden shadow-xs flex flex-col text-start transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/50 hover:shadow-md">
                        <div class="relative overflow-hidden bg-surface-alabaster">
                            <img src="{{ $facility->image_url }}"
                                 alt="{{ $facility->name }}"
                                 loading="lazy"
                                 decoding="async"
                                 class="w-full aspect-[16/10] object-cover transition-transform duration-300 group-hover:scale-105">
                            <span class="absolute bottom-2 end-2 inline-flex items-center gap-1 rounded-full bg-black/60 px-2 py-0.5 text-[10px] font-semibold text-white backdrop-blur-xs">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                </svg>
                                <span>{{ count($facPhotos) }}</span>
                            </span>
                        </div>
                        <div class="p-3 sm:p-3.5 flex flex-col gap-1 flex-1">
                            <h3 class="text-xs sm:text-sm font-bold text-on-surface line-clamp-1 group-hover:text-primary transition-colors">{{ $facility->name }}</h3>
                            <p class="text-[11px] sm:text-xs text-on-surface-muted line-clamp-2 leading-relaxed">{{ $facility->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        {{-- Modal Galeri Foto Fasilitas --}}
        <div x-show="selected"
             x-cloak
             x-transition.opacity
             @keydown.escape.window="selected = null"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/65 p-4 backdrop-blur-xs">
            <div @click.outside="selected = null"
                 class="w-full max-w-2xl overflow-hidden rounded-2xl border border-border-subtle bg-surface shadow-xl text-start">
                <template x-if="selected">
                    <div>
                        <div class="relative bg-black">
                            <img :src="selected.photos[activePhoto]"
                                 :alt="selected.name"
                                 class="aspect-video w-full object-cover">

                            <div x-show="selected.photos.length > 1" class="pointer-events-none absolute inset-x-3 top-1/2 -translate-y-1/2 flex items-center justify-between">
                                <button type="button"
                                        @click="prevPhoto()"
                                        aria-label="Foto sebelumnya"
                                        class="pointer-events-auto inline-flex h-9 w-9 items-center justify-center rounded-full bg-black/55 text-white backdrop-blur-xs transition hover:bg-primary cursor-pointer">
                                    <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                </button>
                                <button type="button"
                                        @click="nextPhoto()"
                                        aria-label="Foto berikutnya"
                                        class="pointer-events-auto inline-flex h-9 w-9 items-center justify-center rounded-full bg-black/55 text-white backdrop-blur-xs transition hover:bg-primary cursor-pointer">
                                    <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                </button>
                            </div>

                            <span class="absolute top-3 end-3 rounded-full bg-black/60 px-2.5 py-0.5 text-[11px] font-semibold text-white tabular-nums"
                                  x-text="(activePhoto + 1) + ' / ' + selected.photos.length"></span>
                        </div>

                        {{-- Thumbnail Strip --}}
                        <div x-show="selected.photos.length > 1" class="grid grid-cols-4 gap-2 bg-surface-alabaster p-3 border-b border-border-subtle">
                            <template x-for="(photo, pIdx) in selected.photos" :key="'fac-thumb-' + pIdx">
                                <button type="button"
                                        @click="activePhoto = pIdx"
                                        :class="activePhoto === pIdx ? 'ring-2 ring-primary opacity-100' : 'opacity-60 hover:opacity-100'"
                                        class="overflow-hidden rounded-lg transition cursor-pointer">
                                    <img :src="photo" :alt="selected.name" class="aspect-video w-full object-cover">
                                </button>
                            </template>
                        </div>

                        <div class="p-5 flex flex-col gap-2.5">
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="text-base sm:text-lg font-bold text-on-surface" x-text="selected.name"></h3>
                                <span x-show="selected.quantity > 0"
                                      class="rounded-full bg-primary-container px-2.5 py-0.5 text-[11px] font-bold text-primary tabular-nums shrink-0"
                                      x-text="selected.quantity + ' Unit'"></span>
                            </div>
                            <p class="text-xs sm:text-sm text-on-surface-muted leading-relaxed" x-text="selected.description"></p>
                            <div class="pt-2 border-t border-border-subtle flex justify-end">
                                <button type="button"
                                        @click="selected = null"
                                        class="rounded-lg border border-border-subtle px-4 py-1.5 text-xs font-semibold text-on-surface-muted hover:text-on-surface cursor-pointer">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </section>
@endsection
