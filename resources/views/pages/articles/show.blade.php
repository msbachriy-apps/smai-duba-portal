@extends('layouts.app')

@php
    $currentLocale = app()->getLocale();
    $articleUrl = route('articles.show', ['locale' => $currentLocale, 'slug' => $article->slug]);
    $metaTitle = \Illuminate\Support\Str::limit($article->title, 58, '') . ' | SMA Al-Itsbatiyah DUBA';
    $metaDescription = \Illuminate\Support\Str::limit(strip_tags((string) ($article->excerpt ?: $article->content)), 155, '...');
    $publishedIso = ($article->published_at ?? $article->created_at)?->toIso8601String();
    $modifiedIso = ($article->updated_at ?? $article->published_at ?? $article->created_at)?->toIso8601String();
    $readingMinutes = max(1, (int) ceil(str_word_count(strip_tags((string) $article->content)) / 180));
    $sanitizedContent = strip_tags(
        (string) $article->content,
        '<p><br><strong><b><em><i><u><ul><ol><li><h2><h3><h4><blockquote><a><figure><figcaption>'
    );

    $newsArticleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'NewsArticle',
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $articleUrl,
        ],
        'headline' => $article->title,
        'description' => $metaDescription,
        'image' => [$article->image_url],
        'datePublished' => $publishedIso,
        'dateModified' => $modifiedIso,
        'inLanguage' => $currentLocale,
        'articleSection' => $article->category?->name ?? __('nav_articles'),
        'author' => [
            '@type' => 'Person',
            'name' => $article->author_name ?: 'Redaksi SMA Al-Itsbatiyah',
        ],
        'publisher' => [
            '@type' => 'EducationalOrganization',
            'name' => 'SMA Al-Itsbatiyah Darul Ulum Banyuanyar',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('images/logo-smai.png'),
            ],
        ],
    ];

    $encodedUrl = urlencode($articleUrl);
    $encodedTitle = urlencode($article->title . ' — SMA Al-Itsbatiyah Darul Ulum Banyuanyar');
    $waShareUrl = 'https://wa.me/?text=' . urlencode($article->title . ' ' . $articleUrl);
    $xShareUrl = 'https://twitter.com/intent/tweet?url=' . $encodedUrl . '&text=' . $encodedTitle;
    $fbShareUrl = 'https://www.facebook.com/sharer/sharer.php?u=' . $encodedUrl;
@endphp

@section('title', $metaTitle)
@section('meta_description', $metaDescription)
@section('canonical', $articleUrl)
@section('og_type', 'article')
@section('og_title', $article->title)
@section('og_description', $metaDescription)
@section('og_image', $article->image_url)

@push('head')
    @if ($publishedIso)
        <meta property="article:published_time" content="{{ $publishedIso }}">
    @endif
    @if ($modifiedIso)
        <meta property="article:modified_time" content="{{ $modifiedIso }}">
    @endif
    @if ($article->category)
        <meta property="article:section" content="{{ $article->category->name }}">
    @endif
    <meta property="article:author" content="{{ $article->author_name }}">
    <script type="application/ld+json">{!! json_encode($newsArticleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    {{-- Article Header --}}
    <section class="border-b border-border-subtle bg-surface-alabaster krawangan-light py-10 lg:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl text-start">
                <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-500">
                    <a href="{{ route('home', ['locale' => $currentLocale]) }}" class="transition hover:text-primary">{{ __('nav_home') }}</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('articles.index', ['locale' => $currentLocale]) }}" class="transition hover:text-primary">{{ __('nav_articles') }}</a>
                    @if ($article->category)
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('articles.index', ['locale' => $currentLocale, 'kategori' => $article->category->slug]) }}" class="text-terracotta transition hover:underline">
                            {{ $article->category->name }}
                        </a>
                    @endif
                </nav>

                @if ($article->category)
                    <span class="inline-flex rounded-full bg-primary/10 px-3.5 py-1 text-xs font-bold text-primary">
                        {{ $article->category->name }}
                    </span>
                @endif

                <h1 class="mt-4 text-2xl font-extrabold leading-tight tracking-tight text-on-surface sm:text-4xl lg:leading-[1.2]">
                    {{ $article->title }}
                </h1>

                <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-semibold text-slate-500">
                    <div class="flex items-center gap-2 text-slate-700">
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-terracotta/15 text-terracotta">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </span>
                        <span>{{ $article->author_name === 'Admin Sekolah' ? __('article_author_admin') : $article->author_name }}</span>
                    </div>
                    <span aria-hidden="true">&bull;</span>
                    <time datetime="{{ $publishedIso }}" class="tabular-nums">
                        {{ ($article->published_at ?? $article->created_at)?->translatedFormat('d F Y') }}
                    </time>
                    <span aria-hidden="true">&bull;</span>
                    <span class="tabular-nums">{{ $readingMinutes }} {{ __('articles_min_read') }}</span>
                    <span aria-hidden="true">&bull;</span>
                    <span class="inline-flex items-center gap-1 tabular-nums">
                        <svg class="h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        {{ number_format($article->views) }} {{ __('articles_views') }}
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Body + Sticky Sidebar --}}
    <section class="bg-white py-10 lg:py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12">
                {{-- Article Content --}}
                <article class="lg:col-span-8 text-start">
                    <figure class="overflow-hidden rounded-2xl border border-border-subtle shadow-xs">
                        <img
                            src="{{ $article->image_url }}"
                            alt="{{ $article->title }}"
                            width="1200"
                            height="675"
                            fetchpriority="high"
                            class="aspect-video w-full object-cover"
                        >
                    </figure>

                    @if ($article->excerpt)
                        <p class="mt-7 rounded-xl border-s-4 border-gold-accent bg-surface-alabaster p-5 text-base font-medium leading-relaxed text-slate-700">
                            {{ $article->excerpt }}
                        </p>
                    @endif

                    <div class="mt-7 space-y-5 text-base leading-8 text-slate-700 [&_h2]:mt-8 [&_h2]:text-2xl [&_h2]:font-bold [&_h2]:text-on-surface [&_h3]:mt-6 [&_h3]:text-xl [&_h3]:font-bold [&_h3]:text-on-surface [&_ul]:list-disc [&_ul]:ps-6 [&_ol]:list-decimal [&_ol]:ps-6 [&_blockquote]:border-s-4 [&_blockquote]:border-primary [&_blockquote]:ps-4 [&_blockquote]:italic [&_a]:font-semibold [&_a]:text-primary [&_a]:underline">
                        {!! $sanitizedContent !!}
                    </div>

                    {{-- Social Share Buttons --}}
                    <div x-data="{ copied: false }" class="mt-10 flex flex-col justify-between gap-4 rounded-2xl border border-border-subtle bg-surface-alabaster p-5 sm:flex-row sm:items-center">
                        <span class="text-sm font-bold text-slate-800">{{ __('articles_share_label') }}:</span>

                        <div class="flex flex-wrap items-center gap-2.5">
                            {{-- WhatsApp --}}
                            <a href="{{ $waShareUrl }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 rounded-xl bg-[#25D366] px-3.5 py-2 text-xs font-bold text-white transition hover:opacity-90">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.95L0 24l6.33-1.66a11.87 11.87 0 005.73 1.46h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.17-3.44-8.42zM12.07 21.8a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.85 9.85 0 01-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.89 7c0 5.45-4.44 9.89-9.89 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.27.49 1.7.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35z"/>
                                </svg>
                                <span>WhatsApp</span>
                            </a>

                            {{-- X / Twitter --}}
                            <a href="{{ $xShareUrl }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-3.5 py-2 text-xs font-bold text-white transition hover:bg-slate-700">
                                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                </svg>
                                <span>X</span>
                            </a>

                            {{-- Facebook --}}
                            <a href="{{ $fbShareUrl }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 rounded-xl bg-[#1877F2] px-3.5 py-2 text-xs font-bold text-white transition hover:opacity-90">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                                <span>Facebook</span>
                            </a>

                            {{-- Copy Link --}}
                            <button
                                type="button"
                                @click="navigator.clipboard.writeText(@js($articleUrl)); copied = true; setTimeout(() => copied = false, 2500)"
                                class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 transition hover:border-primary hover:text-primary"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                                <span x-text="copied ? @js(__('articles_link_copied')) : @js(__('articles_copy_link'))">{{ __('articles_copy_link') }}</span>
                            </button>
                        </div>
                    </div>
                </article>

                {{-- Sticky Sidebar --}}
                <aside class="flex flex-col gap-6 lg:sticky lg:top-24 lg:col-span-4">
                    <div class="flex flex-col gap-4 rounded-2xl border border-border-subtle bg-surface-alabaster p-6 text-start">
                        <div class="flex items-center gap-2.5 border-b border-border-subtle pb-3">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="5" y="5" width="14" height="14" stroke="#C9A227" stroke-width="1.6"></rect>
                                <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" stroke="#1B5E20" stroke-width="1.4"></rect>
                            </svg>
                            <h2 class="text-base font-bold text-on-surface">{{ __('articles_popular_title') }}</h2>
                        </div>

                        <ol class="flex flex-col gap-4">
                            @foreach ($popularArticles as $idx => $pop)
                                <li class="flex items-start gap-3">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-xs font-bold text-primary tabular-nums">
                                        {{ $idx + 1 }}
                                    </span>
                                    <div class="flex flex-col gap-1">
                                        <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $pop->slug]) }}"
                                           class="text-sm font-semibold leading-snug text-slate-800 transition hover:text-primary">
                                            {{ $pop->title }}
                                        </a>
                                        <span class="text-xs text-slate-400 tabular-nums">
                                            {{ ($pop->published_at ?? $pop->created_at)?->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    <div class="flex flex-col gap-4 rounded-2xl border-2 border-gold-accent/80 bg-terracotta p-6 text-start text-white shadow-sm">
                        <span class="text-xs font-bold uppercase tracking-widest text-gold-accent">{{ __('spmb_banner_badge') }}</span>
                        <h2 class="text-xl font-bold leading-snug text-white">{{ __('spmb_banner_title') }}</h2>
                        <p class="text-sm leading-relaxed text-white/90">{{ __('spmb_banner_desc') }}</p>
                        <a href="{{ route('contact', ['locale' => $currentLocale]) }}#spmb"
                           class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-terracotta transition hover:bg-surface-alabaster">
                            <span>{{ __('spmb_banner_cta') }}</span>
                            <svg class="h-4 w-4 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Related Articles --}}
    @if ($relatedArticles->isNotEmpty())
        <section class="border-t border-border-subtle bg-surface-alabaster py-12 lg:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-8 flex items-center justify-between gap-4 text-start">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-terracotta">{{ __('nav_articles') }}</span>
                        <h2 class="mt-1 text-2xl font-bold text-on-surface">{{ __('articles_related_title') }}</h2>
                    </div>
                    <a href="{{ route('articles.index', ['locale' => $currentLocale]) }}" class="text-sm font-bold text-primary hover:underline">
                        {{ __('btn_view_all') }}
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach ($relatedArticles as $rel)
                        <article class="group flex flex-col overflow-hidden rounded-2xl border border-border-subtle bg-white text-start shadow-xs transition hover:border-primary/40 hover:shadow-md">
                            <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $rel->slug]) }}" class="block overflow-hidden">
                                <img
                                    src="{{ $rel->image_url }}"
                                    alt="{{ $rel->title }}"
                                    width="640"
                                    height="360"
                                    loading="lazy"
                                    decoding="async"
                                    class="aspect-video w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                >
                            </a>
                            <div class="flex flex-1 flex-col justify-between gap-3 p-5">
                                <div>
                                    @if ($rel->category)
                                        <span class="inline-block rounded-full bg-primary/10 px-2.5 py-0.5 text-xs font-bold text-primary">
                                            {{ $rel->category->name }}
                                        </span>
                                    @endif
                                    <h3 class="mt-2.5 text-base font-bold leading-snug text-on-surface transition group-hover:text-primary">
                                        <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $rel->slug]) }}">
                                            {{ $rel->title }}
                                        </a>
                                    </h3>
                                </div>
                                <span class="text-xs font-semibold text-slate-400 tabular-nums">
                                    {{ ($rel->published_at ?? $rel->created_at)?->translatedFormat('d M Y') }}
                                </span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
