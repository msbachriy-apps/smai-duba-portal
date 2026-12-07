@extends('layouts.app')

@php
    $currentLocale = app()->getLocale();
@endphp

@section('title', __('articles_page_title') . ' | SMA Al-Itsbatiyah DUBA')
@section('meta_description', __('articles_page_subtitle'))
@section('canonical', route('articles.index', ['locale' => $currentLocale]))

@section('content')
    <div x-data="{
        baseUrl: @js(route('articles.index', ['locale' => $currentLocale])),
        category: @js($selectedCategory),
        search: @js($search),
        loading: false,
        controller: null,
        buildUrl(pageUrl = null) {
            if (pageUrl) return pageUrl;
            const url = new URL(this.baseUrl, window.location.origin);
            if (this.category) url.searchParams.set('kategori', this.category);
            if (this.search.trim() !== '') url.searchParams.set('q', this.search.trim());
            return url.toString();
        },
        async fetchResults(targetUrl) {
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
                const newResults = doc.getElementById('articles-results');
                const currentResults = document.getElementById('articles-results');
                if (newResults && currentResults) {
                    currentResults.innerHTML = newResults.innerHTML;
                }
                const newFeatured = doc.getElementById('articles-featured-wrap');
                const currentFeatured = document.getElementById('articles-featured-wrap');
                if (newFeatured && currentFeatured) {
                    currentFeatured.innerHTML = newFeatured.innerHTML;
                }
                window.history.replaceState({}, '', targetUrl);
            } catch (e) {
                if (e.name !== 'AbortError') window.location.href = targetUrl;
            } finally {
                this.loading = false;
            }
        },
        setCategory(slug) {
            this.category = slug;
            this.fetchResults(this.buildUrl());
        },
        resetFilters() {
            this.category = '';
            this.search = '';
            this.fetchResults(this.buildUrl());
        },
        handleResultsClick(e) {
            const link = e.target.closest('a[href]');
            if (!link) return;
            const href = link.getAttribute('href');
            if (!href) return;
            const url = new URL(href, window.location.origin);
            if (url.pathname === new URL(this.baseUrl, window.location.origin).pathname) {
                e.preventDefault();
                this.category = url.searchParams.get('kategori') || '';
                this.search = url.searchParams.get('q') || '';
                this.fetchResults(url.toString());
            }
        }
    }">
    {{-- 1. Editorial Page Header & Filter Strip --}}
    <section class="border-b border-border-subtle bg-surface-alabaster krawangan-light py-12 lg:py-16">
        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 text-start">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                    <a href="{{ route('home', ['locale' => $currentLocale]) }}" class="transition hover:text-primary">
                        {{ __('nav_home') }}
                    </a>
                    <span aria-hidden="true">/</span>
                    <span class="text-terracotta">{{ __('nav_articles') }}</span>
                </nav>

                <h1 class="max-w-3xl text-2xl md:text-3xl lg:text-4xl font-bold leading-tight tracking-tight text-on-surface text-balance">
                    {{ __('articles_hero_title') }}
                </h1>
                <p class="max-w-2xl text-base leading-relaxed text-on-surface-muted">
                    {{ __('articles_hero_subtitle') }}
                </p>
            </div>

            {{-- Category Filter Pills & Live Keyword Search --}}
            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-border-subtle bg-white p-4 shadow-xs lg:flex-row lg:items-center lg:p-5">
                <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="{{ __('articles_filter_category') }}">
                    <a href="{{ route('articles.index', array_filter(['locale' => $currentLocale, 'q' => $search ?: null])) }}"
                       @click.prevent="setCategory('')"
                       :class="category === '' ? 'bg-primary text-white shadow-xs' : 'border border-border-subtle bg-surface-alabaster text-on-surface-muted hover:border-primary/40 hover:text-primary'"
                       class="rounded-full px-4 py-1.5 text-xs font-semibold transition">
                        {{ __('articles_all_categories') }}
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('articles.index', array_filter(['locale' => $currentLocale, 'kategori' => $category->slug, 'q' => $search ?: null])) }}"
                           @click.prevent="setCategory('{{ $category->slug }}')"
                           :class="category === '{{ $category->slug }}' ? 'bg-primary text-white shadow-xs' : 'border border-border-subtle bg-surface-alabaster text-on-surface-muted hover:border-primary/40 hover:text-primary'"
                           class="inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-xs font-semibold transition">
                            <span>{{ $category->name }}</span>
                            <span :class="category === '{{ $category->slug }}' ? 'bg-white/20 text-white' : 'bg-slate-200/70 text-on-surface-muted'"
                                  class="rounded-full px-1.5 py-0.5 text-[10px]">
                                {{ $category->articles_count }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <form action="{{ route('articles.index', ['locale' => $currentLocale]) }}" method="GET" @submit.prevent="fetchResults(buildUrl())" class="flex w-full items-center gap-2 lg:w-auto">
                    <div class="relative flex-1 lg:w-72">
                        <svg class="pointer-events-none absolute start-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input
                            type="search"
                            name="q"
                            x-model="search"
                            @input.debounce.350ms="fetchResults(buildUrl())"
                            placeholder="{{ __('articles_search_placeholder') }}"
                            aria-label="{{ __('articles_search_placeholder') }}"
                            class="w-full rounded-xl border border-border-subtle bg-surface-alabaster py-2 ps-10 pe-4 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
                        >
                    </div>
                    <button type="submit" class="rounded-xl bg-primary px-4 py-2 text-xs font-bold text-white transition hover:bg-footer-forest cursor-pointer">
                        {{ __('btn_search') }}
                    </button>
                    <button type="button"
                            x-show="category !== '' || search.trim() !== ''"
                            x-cloak
                            @click="resetFilters()"
                            class="rounded-xl border border-border-subtle bg-white px-3 py-2 text-xs font-semibold text-on-surface-muted transition hover:border-terracotta hover:text-terracotta cursor-pointer">
                        {{ __('btn_reset') }}
                    </button>
                </form>
            </div>
        </div>
    </section>

    <div id="articles-featured-wrap">
    {{-- 2. Featured Main Articles (2-Up Horizontal Sliding Banner Carousel) --}}
    @if (isset($featuredArticles) && $featuredArticles->isNotEmpty() && $articles->currentPage() === 1)
        @php
            $featuredSlides = $featuredArticles->values()->map(fn ($fa) => [
                'title' => $fa->title,
                'excerpt' => $fa->excerpt,
                'image_url' => $fa->image_url,
                'url' => route('articles.show', ['locale' => $currentLocale, 'slug' => $fa->slug]),
                'category' => $fa->category?->name,
                'date' => ($fa->published_at ?? $fa->created_at)?->translatedFormat('d M Y'),
                'read_time' => max(1, (int) ceil(str_word_count(strip_tags((string) $fa->content)) / 180)) . ' ' . __('articles_min_read'),
                'views' => number_format($fa->views) . ' ' . __('articles_views'),
            ]);
            $isRtl = $currentLocale === 'ar';
        @endphp
        <section id="artikel-utama"
                 x-data="{
                     active: 0,
                     total: {{ $featuredSlides->count() }},
                     isRtl: {{ $isRtl ? 'true' : 'false' }},
                     perView: window.innerWidth >= 1024 ? 3 : (window.innerWidth >= 768 ? 2 : 1),
                     timer: null,
                     get maxIndex() {
                         return Math.max(0, this.total - this.perView);
                     },
                     get trackStyle() {
                         const step = 100 / this.perView;
                         const dir = this.isRtl ? 1 : -1;
                         return `transform: translateX(${dir * this.active * step}%)`;
                     },
                     updatePerView() {
                         this.perView = window.innerWidth >= 1024 ? 3 : (window.innerWidth >= 768 ? 2 : 1);
                         if (this.active > this.maxIndex) this.active = this.maxIndex;
                     },
                     start() {
                         if (this.maxIndex <= 0) return;
                         this.stop();
                         this.timer = setInterval(() => {
                             this.active = this.active >= this.maxIndex ? 0 : this.active + 1;
                         }, 4000);
                     },
                     stop() {
                         if (this.timer) {
                             clearInterval(this.timer);
                             this.timer = null;
                         }
                     },
                     prev() {
                         if (this.maxIndex <= 0) return;
                         this.active = this.active <= 0 ? this.maxIndex : this.active - 1;
                     },
                     next() {
                         if (this.maxIndex <= 0) return;
                         this.active = this.active >= this.maxIndex ? 0 : this.active + 1;
                     }
                 }"
                 x-init="updatePerView(); start()"
                 @resize.window="updatePerView()"
                 @mouseenter="stop()"
                 @mouseleave="start()"
                 class="bg-white py-6 sm:py-8 lg:py-10">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex h-2 w-2 rounded-full bg-gold-accent"></span>
                        <span class="text-xs font-bold uppercase tracking-wider text-primary">{{ __('articles_featured_badge') }}</span>
                    </div>

                    <div x-show="maxIndex > 0" x-cloak class="flex items-center gap-2">
                        <button type="button"
                                @click="prev()"
                                aria-label="Sebelumnya"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-border-subtle bg-surface text-on-surface-muted transition hover:border-primary hover:text-primary cursor-pointer">
                            <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                        </button>
                        <button type="button"
                                @click="next()"
                                aria-label="Berikutnya"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-border-subtle bg-surface text-on-surface-muted transition hover:border-primary hover:text-primary cursor-pointer">
                            <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </button>
                    </div>
                </div>

                {{-- Sliding Track Viewport --}}
                <div class="overflow-hidden">
                    <div :style="trackStyle" class="flex -mx-2 transition-transform duration-700 ease-out">
                        @foreach ($featuredSlides as $slide)
                            <div class="w-full md:w-1/2 lg:w-1/3 shrink-0 px-2">
                                <article class="group relative h-60 sm:h-64 overflow-hidden rounded-2xl border border-border-subtle bg-footer-forest text-start shadow-xs transition-shadow duration-200 hover:shadow-lg">
                                    <a href="{{ $slide['url'] }}" class="relative flex h-full w-full flex-col justify-between p-4 sm:p-5">
                                        <img
                                            src="{{ $slide['image_url'] }}"
                                            alt="{{ $slide['title'] }}"
                                            width="480"
                                            height="320"
                                            loading="eager"
                                            class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        >
                                        <div class="absolute inset-0 bg-gradient-to-t from-footer-forest/95 via-footer-forest/55 to-black/20" aria-hidden="true"></div>

                                        <div class="relative z-10 flex items-center justify-between gap-2">
                                            <span class="inline-flex items-center rounded-full bg-gold-accent px-2.5 py-0.5 text-[10px] font-bold text-on-surface truncate">
                                                {{ __('articles_featured_badge') }}
                                                @if ($slide['category'])
                                                    &bull; {{ $slide['category'] }}
                                                @endif
                                            </span>
                                            <span class="text-[11px] font-medium text-white/85 tabular-nums shrink-0">{{ $slide['date'] }}</span>
                                        </div>

                                        <div class="relative z-10 flex flex-col gap-1.5">
                                            <h2 class="text-base sm:text-lg font-bold leading-snug text-white line-clamp-2 transition-colors group-hover:text-gold-accent">
                                                {{ $slide['title'] }}
                                            </h2>
                                            <p class="line-clamp-2 text-xs text-white/80">
                                                {{ $slide['excerpt'] }}
                                            </p>
                                            <div class="pt-1 text-[11px]">
                                                <span class="inline-flex items-center gap-1 font-semibold text-gold-accent">
                                                    <span>{{ __('btn_read_more') }}</span>
                                                    <span aria-hidden="true" class="rtl:rotate-180">&rarr;</span>
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Slider Dots --}}
                <div x-show="maxIndex > 0" x-cloak class="mt-4 flex items-center justify-center gap-1.5">
                    <template x-for="idx in (maxIndex + 1)" :key="'feat-dot-' + idx">
                        <button type="button"
                                @click="active = idx - 1"
                                :aria-label="'Slide ' + idx"
                                :class="active === (idx - 1) ? 'w-7 bg-primary' : 'w-2 bg-slate-300 hover:bg-primary/50'"
                                class="h-1.5 rounded-full transition-all duration-300 cursor-pointer"></button>
                    </template>
                </div>
            </div>
        </section>
    @endif
    </div>

    {{-- 3. Main Content Layout (8-Col Grid + 4-Col Editorial Sidebar) --}}
    <section class="border-t border-border-subtle bg-surface-alabaster py-8 sm:py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
                {{-- Left Column: Articles Grid & Pagination --}}
                <div id="articles-results"
                     @click="handleResultsClick($event)"
                     :class="loading ? 'opacity-60 pointer-events-none' : 'opacity-100'"
                     class="flex flex-col gap-8 sm:gap-10 lg:col-span-8 transition-opacity duration-150">
                    @if ($search !== '' || $selectedCategory !== '')
                        <div class="flex items-center justify-between rounded-xl border border-border-subtle bg-white px-4 py-3 text-start text-sm text-on-surface-muted">
                            <span>
                                {{ __('articles_showing_results') }}: <strong class="text-on-surface">{{ $articles->total() }}</strong>
                                @if ($search !== '')
                                    &ldquo;{{ $search }}&rdquo;
                                @endif
                            </span>
                            <a href="{{ route('articles.index', ['locale' => $currentLocale]) }}" class="text-xs font-bold text-primary hover:underline">
                                {{ __('btn_reset') }}
                            </a>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 items-stretch gap-4">
                        @forelse ($articles as $item)
                            <article class="group flex h-full flex-col overflow-hidden rounded-xl border border-border-subtle bg-white text-start shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md">
                                <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $item->slug]) }}" class="block overflow-hidden bg-surface-alabaster">
                                    <img
                                        src="{{ $item->image_url }}"
                                        alt="{{ $item->title }}"
                                        width="480"
                                        height="300"
                                        loading="lazy"
                                        decoding="async"
                                        class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                    >
                                </a>

                                <div class="flex flex-1 flex-col justify-between gap-2.5 p-3.5">
                                    <div class="flex flex-col gap-1.5">
                                        <div class="flex items-center justify-between gap-1.5">
                                            @if ($item->category)
                                                <a href="{{ route('articles.index', ['locale' => $currentLocale, 'kategori' => $item->category->slug]) }}"
                                                   class="rounded-full {{ $loop->even ? 'bg-terracotta-soft text-terracotta' : 'bg-primary-container text-primary' }} px-2 py-0.5 text-[10px] font-bold transition hover:opacity-85 truncate">
                                                    {{ $item->category->name }}
                                                </a>
                                            @endif
                                            <span class="text-[10px] font-medium text-slate-400 tabular-nums shrink-0">
                                                {{ ($item->published_at ?? $item->created_at)?->translatedFormat('d M Y') }}
                                            </span>
                                        </div>

                                        <h3 class="text-sm font-bold leading-snug text-on-surface line-clamp-2 transition group-hover:text-primary">
                                            <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $item->slug]) }}">
                                                {{ $item->title }}
                                            </a>
                                        </h3>

                                        <p class="line-clamp-2 text-xs leading-relaxed text-on-surface-muted">
                                            {{ $item->excerpt }}
                                        </p>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                                <svg class="mx-auto h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                                <p class="mt-3 text-base font-bold text-slate-800">{{ __('articles_empty_title') }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ __('articles_empty_subtitle') }}</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Pagination --}}
                    @if ($articles->hasPages())
                        <nav aria-label="{{ __('articles_pagination_label') }}" class="flex flex-wrap items-center justify-center gap-2 pt-2">
                            @if ($articles->onFirstPage())
                                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-border-subtle bg-white/60 text-slate-300">
                                    <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                </span>
                            @else
                                <a href="{{ $articles->previousPageUrl() }}" rel="prev"
                                   class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-border-subtle bg-white text-on-surface-muted transition hover:border-primary hover:text-primary">
                                    <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                </a>
                            @endif

                            @foreach ($articles->getUrlRange(1, $articles->lastPage()) as $page => $url)
                                @if ($page == $articles->currentPage())
                                    <span aria-current="page" class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-xs font-bold text-white tabular-nums">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-border-subtle bg-white text-xs font-bold text-slate-700 tabular-nums transition hover:border-primary hover:text-primary">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            @if ($articles->hasMorePages())
                                <a href="{{ $articles->nextPageUrl() }}" rel="next"
                                   class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-border-subtle bg-white text-on-surface-muted transition hover:border-primary hover:text-primary">
                                    <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                </a>
                            @else
                                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-border-subtle bg-white/60 text-slate-300">
                                    <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                </span>
                            @endif
                        </nav>
                    @endif
                </div>

                {{-- Right Column: Editorial Sidebar (Popular Articles & SPMB Banner) --}}
                <aside class="flex flex-col gap-4 lg:sticky lg:top-24 lg:col-span-4">
                    {{-- Widget 1: Popular Articles --}}
                    <div class="flex flex-col gap-3 rounded-xl border border-border-subtle bg-white p-4 text-start shadow-xs">
                        <div class="flex items-center gap-2 border-b border-slate-100 pb-2.5">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true" class="shrink-0">
                                <rect x="5" y="5" width="14" height="14" stroke="#C9A227" stroke-width="1.6"></rect>
                                <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" stroke="#1B5E20" stroke-width="1.4"></rect>
                            </svg>
                            <h2 class="text-sm font-bold text-on-surface">{{ __('articles_popular_title') }}</h2>
                        </div>

                        <ol class="flex flex-col divide-y divide-slate-100">
                            @forelse ($popularArticles as $idx => $pop)
                                <li class="flex items-start gap-2.5 py-2.5 first:pt-0 last:pb-0">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-primary-container text-[11px] font-bold text-primary tabular-nums">
                                        {{ $idx + 1 }}
                                    </span>
                                    <div class="flex flex-col gap-0.5 min-w-0">
                                        <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $pop->slug]) }}"
                                           class="text-xs font-semibold leading-snug text-slate-800 line-clamp-2 transition hover:text-primary">
                                            {{ $pop->title }}
                                        </a>
                                        <span class="text-[10px] text-slate-400 tabular-nums">
                                            {{ ($pop->published_at ?? $pop->created_at)?->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                </li>
                            @empty
                                <li class="text-xs text-slate-500">{{ __('articles_empty_title') }}</li>
                            @endforelse
                        </ol>
                    </div>

                    {{-- Widget 2: Agenda Sekolah Mendatang --}}
                    <div class="flex flex-col gap-3 rounded-xl border border-border-subtle bg-white p-4 text-start shadow-xs">
                        <div class="flex items-center gap-2 border-b border-slate-100 pb-2.5">
                            <span class="h-2 w-2 rounded-full bg-terracotta shrink-0" aria-hidden="true"></span>
                            <h2 class="text-sm font-bold text-on-surface">
                                {{ __('articles_agenda_title') }}
                            </h2>
                        </div>
                        <div class="flex flex-col gap-2.5">
                            <div class="flex items-center gap-3 rounded-lg p-1.5 transition hover:bg-surface-alabaster">
                                <div class="flex h-10 w-10 shrink-0 flex-col items-center justify-center rounded-lg bg-primary/10 text-primary">
                                    <span class="text-xs font-extrabold leading-none tabular-nums">12</span>
                                    <span class="mt-0.5 text-[9px] font-bold uppercase leading-none">{{ __('agenda_1_month') }}</span>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span class="text-xs font-bold text-slate-800 leading-snug truncate">{{ __('agenda_1_title') }}</span>
                                    <span class="text-[11px] text-slate-500 truncate">{{ __('agenda_1_loc') }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 rounded-lg p-1.5 transition hover:bg-surface-alabaster">
                                <div class="flex h-10 w-10 shrink-0 flex-col items-center justify-center rounded-lg bg-terracotta/10 text-terracotta">
                                    <span class="text-xs font-extrabold leading-none tabular-nums">04</span>
                                    <span class="mt-0.5 text-[9px] font-bold uppercase leading-none">{{ __('agenda_2_month') }}</span>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span class="text-xs font-bold text-slate-800 leading-snug truncate">{{ __('agenda_2_title') }}</span>
                                    <span class="text-[11px] text-slate-500 truncate">{{ __('agenda_2_loc') }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 rounded-lg p-1.5 transition hover:bg-surface-alabaster">
                                <div class="flex h-10 w-10 shrink-0 flex-col items-center justify-center rounded-lg bg-primary/10 text-primary">
                                    <span class="text-xs font-extrabold leading-none tabular-nums">20</span>
                                    <span class="mt-0.5 text-[9px] font-bold uppercase leading-none">{{ __('agenda_3_month') }}</span>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span class="text-xs font-bold text-slate-800 leading-snug truncate">{{ __('agenda_3_title') }}</span>
                                    <span class="text-[11px] text-slate-500 truncate">{{ __('agenda_3_loc') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Widget 3: Info SPMB Banner (Warm Terracotta) --}}
                    <div class="flex flex-col gap-4 rounded-2xl bg-terracotta krawangan-dark p-6 text-start text-on-terracotta shadow-md">
                        <span class="text-label-md uppercase tracking-widest text-on-terracotta">
                            {{ __('spmb_banner_badge') }}
                        </span>
                        <h2 class="text-title-lg text-on-terracotta">
                            {{ __('spmb_banner_title') }}
                        </h2>
                        <p class="text-body-md text-on-terracotta/95">
                            {{ __('spmb_banner_desc') }}
                        </p>
                        <a href="{{ route('contact', ['locale' => $currentLocale]) }}#spmb"
                           class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-surface px-5 py-3 text-label-lg text-terracotta transition-colors hover:bg-surface-alabaster">
                            <span>{{ __('spmb_banner_cta') }} &#8599;</span>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
    </div>
@endsection
