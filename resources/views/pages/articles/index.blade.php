@extends('layouts.app')

@php
    $currentLocale = app()->getLocale();
@endphp

@section('title', __('articles_page_title') . ' | SMA Al-Itsbatiyah DUBA')
@section('meta_description', __('articles_page_subtitle'))
@section('canonical', route('articles.index', ['locale' => $currentLocale]))

@section('content')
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

            {{-- Category Filter Pills & Keyword Search --}}
            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-border-subtle bg-white p-4 shadow-xs lg:flex-row lg:items-center lg:p-5">
                <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="{{ __('articles_filter_category') }}">
                    <a href="{{ route('articles.index', array_filter(['locale' => $currentLocale, 'q' => $search ?: null])) }}"
                       class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $selectedCategory === '' ? 'bg-primary text-white shadow-xs' : 'border border-border-subtle bg-surface-alabaster text-on-surface-muted hover:border-primary/40 hover:text-primary' }}">
                        {{ __('articles_all_categories') }}
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('articles.index', array_filter(['locale' => $currentLocale, 'kategori' => $category->slug, 'q' => $search ?: null])) }}"
                           class="inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $selectedCategory === $category->slug ? 'bg-primary text-white shadow-xs' : 'border border-border-subtle bg-surface-alabaster text-on-surface-muted hover:border-primary/40 hover:text-primary' }}">
                            <span>{{ $category->name }}</span>
                            <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $selectedCategory === $category->slug ? 'bg-white/20 text-white' : 'bg-slate-200/70 text-on-surface-muted' }}">
                                {{ $category->articles_count }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <form action="{{ route('articles.index', ['locale' => $currentLocale]) }}" method="GET" class="flex w-full items-center gap-2 lg:w-auto">
                    @if ($selectedCategory !== '')
                        <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
                    @endif
                    <div class="relative flex-1 lg:w-72">
                        <svg class="pointer-events-none absolute start-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="{{ __('articles_search_placeholder') }}"
                            aria-label="{{ __('articles_search_placeholder') }}"
                            class="w-full rounded-xl border border-border-subtle bg-surface-alabaster py-2 ps-10 pe-4 text-sm text-slate-800 placeholder:text-slate-400 focus:border-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-primary/20"
                        >
                    </div>
                    <button type="submit" class="rounded-xl bg-primary px-4 py-2 text-xs font-bold text-white transition hover:bg-footer-forest">
                        {{ __('btn_search') }}
                    </button>
                    @if ($search !== '' || $selectedCategory !== '')
                        <a href="{{ route('articles.index', ['locale' => $currentLocale]) }}"
                           class="rounded-xl border border-border-subtle bg-white px-3 py-2 text-xs font-semibold text-on-surface-muted transition hover:border-terracotta hover:text-terracotta">
                            {{ __('btn_reset') }}
                        </a>
                    @endif
                </form>
            </div>
        </div>
    </section>

    {{-- 2. Featured Main Article (Hero Editorial Split Card) --}}
    @if ($featuredArticle && $articles->currentPage() === 1)
        <section id="artikel-utama" class="bg-white py-10 lg:py-14">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <article class="grid grid-cols-1 items-stretch overflow-hidden rounded-2xl border-2 border-gold-accent/60 bg-white shadow-sm lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $featuredArticle->slug]) }}" class="block h-full overflow-hidden">
                            <img
                                src="{{ $featuredArticle->image_url }}"
                                alt="{{ $featuredArticle->title }}"
                                width="840"
                                height="472"
                                fetchpriority="high"
                                class="aspect-video h-full min-h-[260px] w-full object-cover transition duration-300 hover:scale-[1.02]"
                            >
                        </a>
                    </div>

                    <div class="flex flex-col justify-center gap-4 p-6 text-start sm:p-8 lg:col-span-5 lg:p-10">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-gold-accent px-3.5 py-1 text-xs font-bold text-on-surface">
                                {{ __('articles_featured_badge') }}
                                @if ($featuredArticle->category)
                                    &bull; {{ $featuredArticle->category->name }}
                                @endif
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-3 text-xs font-semibold text-slate-500 tabular-nums">
                            <span>{{ ($featuredArticle->published_at ?? $featuredArticle->created_at)?->translatedFormat('d M Y') }}</span>
                            <span aria-hidden="true">&bull;</span>
                            <span>{{ max(1, (int) ceil(str_word_count(strip_tags((string) $featuredArticle->content)) / 180)) }} {{ __('articles_min_read') }}</span>
                            <span aria-hidden="true">&bull;</span>
                            <span>{{ number_format($featuredArticle->views) }} {{ __('articles_views') }}</span>
                        </div>

                        <h2 class="text-2xl font-bold leading-snug text-on-surface sm:text-3xl">
                            <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $featuredArticle->slug]) }}" class="transition hover:text-primary">
                                {{ $featuredArticle->title }}
                            </a>
                        </h2>

                        <p class="text-sm leading-relaxed text-on-surface-muted sm:text-base">
                            {{ $featuredArticle->excerpt }}
                        </p>

                        <div class="pt-1">
                            <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $featuredArticle->slug]) }}"
                               class="inline-flex items-center gap-2 text-sm font-bold text-primary transition hover:text-terracotta">
                                <span>{{ __('btn_read_more') }}</span>
                                <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        </section>
    @endif

    {{-- 3. Main Content Layout (8-Col Grid + 4-Col Editorial Sidebar) --}}
    <section class="border-t border-border-subtle bg-surface-alabaster py-12 lg:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
                {{-- Left Column: Articles Grid & Pagination --}}
                <div class="flex flex-col gap-10 lg:col-span-8">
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

                    <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2">
                        @forelse ($articles as $item)
                            <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-border-subtle bg-white text-start shadow-xs transition hover:border-primary/40 hover:shadow-md">
                                <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $item->slug]) }}" class="block overflow-hidden">
                                    <img
                                        src="{{ $item->image_url }}"
                                        alt="{{ $item->title }}"
                                        width="640"
                                        height="360"
                                        loading="lazy"
                                        decoding="async"
                                        class="aspect-video w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                    >
                                </a>

                                <div class="flex flex-1 flex-col justify-between gap-4 p-6">
                                    <div class="flex flex-col gap-2.5">
                                        <div class="flex items-center justify-between gap-2">
                                            @if ($item->category)
                                                <a href="{{ route('articles.index', ['locale' => $currentLocale, 'kategori' => $item->category->slug]) }}"
                                                   class="rounded-full {{ $loop->even ? 'bg-terracotta-soft text-terracotta' : 'bg-primary-container text-primary' }} px-3 py-0.5 text-xs font-bold transition hover:opacity-85">
                                                    {{ $item->category->name }}
                                                </a>
                                            @endif
                                            <span class="text-xs font-semibold text-slate-400 tabular-nums">
                                                {{ ($item->published_at ?? $item->created_at)?->translatedFormat('d M Y') }}
                                            </span>
                                        </div>

                                        <h3 class="text-lg font-bold leading-snug text-on-surface transition group-hover:text-primary">
                                            <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $item->slug]) }}">
                                                {{ $item->title }}
                                            </a>
                                        </h3>

                                        <p class="line-clamp-3 text-sm leading-relaxed text-on-surface-muted">
                                            {{ $item->excerpt }}
                                        </p>
                                    </div>

                                    <div class="flex items-center justify-between border-t border-slate-100 pt-3 text-xs text-slate-500">
                                        <div class="flex items-center gap-1.5 font-medium text-on-surface-subtle">
                                            <span class="material-symbols-outlined text-[16px] text-terracotta" aria-hidden="true">person</span>
                                            <span>{{ $item->author_name === 'Admin Sekolah' ? __('article_author_admin') : $item->author_name }}</span>
                                        </div>
                                        <span class="tabular-nums">{{ number_format($item->views) }} {{ __('articles_views') }}</span>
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
                <aside class="flex flex-col gap-6 lg:sticky lg:top-24 lg:col-span-4">
                    {{-- Widget 1: Popular Articles --}}
                    <div class="flex flex-col gap-4 rounded-2xl border border-border-subtle bg-white p-6 text-start shadow-xs">
                        <div class="flex items-center gap-2.5 border-b border-slate-100 pb-3">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true" class="shrink-0">
                                <rect x="5" y="5" width="14" height="14" stroke="#C9A227" stroke-width="1.6"></rect>
                                <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" stroke="#1B5E20" stroke-width="1.4"></rect>
                            </svg>
                            <h2 class="text-base font-bold text-on-surface">{{ __('articles_popular_title') }}</h2>
                        </div>

                        <ol class="flex flex-col gap-4">
                            @forelse ($popularArticles as $idx => $pop)
                                <li class="flex items-start gap-3">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-primary-container text-xs font-bold text-primary tabular-nums">
                                        {{ $idx + 1 }}
                                    </span>
                                    <div class="flex flex-col gap-1">
                                        <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $pop->slug]) }}"
                                           class="text-sm font-semibold leading-snug text-slate-800 transition hover:text-primary">
                                            {{ $pop->title }}
                                        </a>
                                        <div class="flex items-center gap-2 text-xs text-slate-400 tabular-nums">
                                            <span>{{ ($pop->published_at ?? $pop->created_at)?->translatedFormat('d M Y') }}</span>
                                            <span aria-hidden="true">&bull;</span>
                                            <span>{{ number_format($pop->views) }} {{ __('articles_views') }}</span>
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="text-sm text-slate-500">{{ __('articles_empty_title') }}</li>
                            @endforelse
                        </ol>
                    </div>

                    {{-- Widget 2: Agenda Sekolah Mendatang --}}
                    <div class="flex flex-col gap-4 rounded-2xl border border-border-subtle bg-white p-6 text-start shadow-xs">
                        <h2 class="border-b border-slate-100 pb-3 text-base font-bold text-on-surface">
                            {{ __('articles_agenda_title') }}
                        </h2>
                        <div class="flex flex-col gap-3.5">
                            <div class="flex items-center gap-3.5">
                                <div class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-xl bg-primary/10 text-primary">
                                    <span class="text-sm font-extrabold leading-none tabular-nums">12</span>
                                    <span class="mt-0.5 text-[10px] font-bold uppercase leading-none">{{ __('agenda_1_month') }}</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-slate-800">{{ __('agenda_1_title') }}</span>
                                    <span class="text-xs text-slate-500">{{ __('agenda_1_loc') }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3.5">
                                <div class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-xl bg-terracotta/10 text-terracotta">
                                    <span class="text-sm font-extrabold leading-none tabular-nums">04</span>
                                    <span class="mt-0.5 text-[10px] font-bold uppercase leading-none">{{ __('agenda_2_month') }}</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-slate-800">{{ __('agenda_2_title') }}</span>
                                    <span class="text-xs text-slate-500">{{ __('agenda_2_loc') }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3.5">
                                <div class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-xl bg-primary/10 text-primary">
                                    <span class="text-sm font-extrabold leading-none tabular-nums">20</span>
                                    <span class="mt-0.5 text-[10px] font-bold uppercase leading-none">{{ __('agenda_3_month') }}</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-slate-800">{{ __('agenda_3_title') }}</span>
                                    <span class="text-xs text-slate-500">{{ __('agenda_3_loc') }}</span>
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
@endsection
