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
    $datelinePrefix = $currentLocale === 'ar' ? 'باميكاسان، SMAI DUBA' : 'PAMEKASAN, SMAI DUBA';
    $datelineHtml = '<strong class="font-bold tracking-wide text-slate-900">' . e($datelinePrefix) . '</strong> &mdash; ';
    $trimmedContent = ltrim($sanitizedContent);
    $formattedContent = preg_replace('/^\s*<p(\b[^>]*)>/i', '<p$1>' . $datelineHtml, $trimmedContent, 1);
    if ($formattedContent === null || $formattedContent === $trimmedContent) {
        $formattedContent = '<p>' . $datelineHtml . '</p>' . $trimmedContent;
    }

    $siteMeta = \Illuminate\Support\Facades\Cache::remember('public.profile.identitas', 3600, function () {
        return \App\Models\SchoolProfile::where('key', 'identitas')->first()?->meta ?? [];
    });
    $siteLogoUrl = !empty($siteMeta['logo_path']) ? asset('storage/' . $siteMeta['logo_path']) : asset('images/logo-smai.png');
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
                'url' => $siteLogoUrl,
            ],
        ],
    ];

    $encodedUrl = urlencode($articleUrl);
    $encodedTitle = urlencode($article->title . ' — SMA Al-Itsbatiyah Darul Ulum Banyuanyar');
    $waShareUrl = 'https://wa.me/?text=' . urlencode($article->title . ' ' . $articleUrl);
    $xShareUrl = 'https://twitter.com/intent/tweet?url=' . $encodedUrl . '&text=' . $encodedTitle;
    $fbShareUrl = 'https://www.facebook.com/sharer/sharer.php?u=' . $encodedUrl;
@endphp

@php
    $ogArticleImage = str_ends_with(strtolower((string) $article->thumbnail), '.svg')
        ? asset('storage/seeders/artikel-kegiatan.jpg')
        : $article->image_url;
    if (str_starts_with($ogArticleImage, '/')) {
        $ogArticleImage = url($ogArticleImage);
    }
    $categoryHashtag = $article->category
        ? preg_replace('/[^A-Za-z0-9\p{Arabic}]/u', '', (string) $article->category->name)
        : null;
    $articleHashtags = array_values(array_filter([
        $categoryHashtag ? ['label' => '#' . $categoryHashtag, 'url' => route('articles.index', ['locale' => $currentLocale, 'kategori' => $article->category->slug])] : null,
        ['label' => '#SMAAlItsbatiyah', 'url' => route('articles.index', ['locale' => $currentLocale])],
        ['label' => '#DarulUlumBanyuanyar', 'url' => route('articles.index', ['locale' => $currentLocale])],
        ['label' => '#Pamekasan', 'url' => route('articles.index', ['locale' => $currentLocale, 'q' => 'Pamekasan'])],
        ['label' => '#SantriBerprestasi', 'url' => route('articles.index', ['locale' => $currentLocale])],
    ]));
@endphp

@section('title', $metaTitle)
@section('meta_description', $metaDescription)
@section('canonical', $articleUrl)
@section('og_type', 'article')
@section('og_title', $article->title)
@section('og_description', $metaDescription)
@section('og_image', $ogArticleImage)
@section('og_image_alt', $article->title)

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
    {{-- Reading Progress Bar (CNN / Kompas style) --}}
    <div x-data="{ progress: 0 }"
         @scroll.window="
             const doc = document.documentElement;
             const scrollTop = window.scrollY || doc.scrollTop;
             const height = doc.scrollHeight - doc.clientHeight;
             progress = height > 0 ? Math.min(100, Math.round((scrollTop / height) * 100)) : 0;
         "
         class="fixed top-0 inset-x-0 z-50 h-0.5 bg-transparent pointer-events-none">
        <div class="h-full bg-gradient-to-r from-primary via-gold-accent to-terracotta transition-all duration-100"
             :style="`width: ${progress}%`"></div>
    </div>

    {{-- Main News Editorial Container --}}
    <section class="bg-white py-6 sm:py-8 lg:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="mb-4 sm:mb-6 flex flex-wrap items-center gap-1.5 text-[11px] sm:text-xs font-medium text-slate-500">
                <a href="{{ route('home', ['locale' => $currentLocale]) }}" class="transition hover:text-primary">{{ __('nav_home') }}</a>
                <span aria-hidden="true" class="text-slate-300">&rsaquo;</span>
                <a href="{{ route('articles.index', ['locale' => $currentLocale]) }}" class="transition hover:text-primary">{{ __('nav_articles') }}</a>
                @if ($article->category)
                    <span aria-hidden="true" class="text-slate-300">&rsaquo;</span>
                    <a href="{{ route('articles.index', ['locale' => $currentLocale, 'kategori' => $article->category->slug]) }}" class="font-semibold text-primary transition hover:underline">
                        {{ $article->category->name }}
                    </a>
                @endif
            </nav>

            <div class="grid grid-cols-1 items-start gap-8 lg:gap-10 lg:grid-cols-12">
                {{-- Left 8-Column: Headline, Byline, Photo, Article Body & Share --}}
                <article class="lg:col-span-8 text-start">
                    {{-- Editorial Headline Block --}}
                    <header class="border-b border-slate-100 pb-5">
                        @if ($article->category)
                            <a href="{{ route('articles.index', ['locale' => $currentLocale, 'kategori' => $article->category->slug]) }}"
                               class="inline-block text-xs font-extrabold uppercase tracking-wider text-terracotta hover:underline">
                                {{ $article->category->name }}
                            </a>
                        @endif

                        <h1 class="mt-2 text-2xl font-extrabold leading-[1.24] tracking-tight text-slate-900 sm:text-3xl lg:text-[36px] lg:leading-[1.2]">
                            {{ $article->title }}
                        </h1>

                        {{-- Byline + Inline Share Bar (Kompas / CNN style) --}}
                        <div x-data="{ copied: false }" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs text-slate-500">
                                <span class="font-bold text-slate-800">
                                    {{ $article->author_name === 'Admin Sekolah' ? __('article_author_admin') : $article->author_name }}
                                </span>
                                <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                <time datetime="{{ $publishedIso }}" class="tabular-nums">
                                    {{ ($article->published_at ?? $article->created_at)?->translatedFormat('l, d M Y') }}
                                </time>
                                <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                <span class="tabular-nums">{{ $readingMinutes }} {{ __('articles_min_read') }}</span>
                                <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                <span class="tabular-nums">{{ number_format($article->views) }} {{ __('articles_views') }}</span>
                            </div>

                            {{-- Compact Share Icons --}}
                            <div class="flex items-center gap-1.5 shrink-0">
                                <a href="{{ $waShareUrl }}" target="_blank" rel="noopener noreferrer" title="Bagikan ke WhatsApp" aria-label="WhatsApp"
                                   class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#25D366]/12 text-[#128C7E] transition hover:bg-[#25D366] hover:text-white">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.95L0 24l6.33-1.66a11.87 11.87 0 005.73 1.46h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.17-3.44-8.42zM12.07 21.8a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.85 9.85 0 01-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.89 7c0 5.45-4.44 9.89-9.89 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.27.49 1.7.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35z"/>
                                    </svg>
                                </a>
                                <a href="{{ $xShareUrl }}" target="_blank" rel="noopener noreferrer" title="Bagikan ke X" aria-label="X"
                                   class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-700 transition hover:bg-slate-900 hover:text-white">
                                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                    </svg>
                                </a>
                                <a href="{{ $fbShareUrl }}" target="_blank" rel="noopener noreferrer" title="Bagikan ke Facebook" aria-label="Facebook"
                                   class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#1877F2]/12 text-[#1877F2] transition hover:bg-[#1877F2] hover:text-white">
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </a>
                                <button type="button"
                                        @click="navigator.clipboard.writeText(@js($articleUrl)); copied = true; setTimeout(() => copied = false, 2000)"
                                        :title="copied ? @js(__('articles_link_copied')) : @js(__('articles_copy_link'))"
                                        class="inline-flex h-8 items-center gap-1.5 rounded-full border border-border-subtle bg-surface-alabaster px-3 text-[11px] font-semibold text-slate-600 transition hover:border-primary hover:text-primary cursor-pointer">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                    </svg>
                                    <span x-text="copied ? @js(__('articles_link_copied')) : @js(__('articles_copy_link'))">{{ __('articles_copy_link') }}</span>
                                </button>
                            </div>
                        </div>
                    </header>

                    {{-- Lead Photo + Caption --}}
                    <figure class="mt-5">
                        <div class="overflow-hidden rounded-xl border border-border-subtle bg-surface-alabaster">
                            <img
                                src="{{ $article->image_url }}"
                                alt="{{ $article->title }}"
                                width="1200"
                                height="675"
                                fetchpriority="high"
                                class="aspect-video w-full object-cover"
                            >
                        </div>
                        @php
                            $photoDate = ($article->published_at ?? $article->created_at)?->translatedFormat('l (j/n/Y)');
                            $photoCaption = match ($currentLocale) {
                                'en' => 'Activity documentation: ' . $article->title . ' (Photo: Humas SMA Al-Itsbatiyah DUBA, ' . $photoDate . ').',
                                'ar' => 'توثيق النشاط: ' . $article->title . ' (تصوير: العلاقات العامة لمدرسة الإثباتية، ' . $photoDate . ').',
                                default => 'Dokumentasi kegiatan ' . strtolower($article->category?->name ?? 'sekolah') . ': ' . $article->title . ' (Foto: Dok. Humas SMA Al-Itsbatiyah DUBA, ' . $photoDate . ').',
                            };
                        @endphp
                        <figcaption class="mt-2 text-xs leading-relaxed text-slate-500">
                            {{ $photoCaption }}
                        </figcaption>
                    </figure>

                    {{-- Lead / Excerpt --}}
                    @if ($article->excerpt)
                        <p class="mt-6 border-s-4 border-gold-accent bg-surface-alabaster/80 px-4 py-3.5 sm:px-5 sm:py-4 rounded-e-xl text-base font-medium leading-relaxed text-slate-800 before:content-['\201C'] before:font-serif before:text-xl before:text-gold-accent before:me-1 after:content-['\201D'] after:font-serif after:text-xl after:text-gold-accent after:ms-1">
                            {{ $article->excerpt }}
                        </p>
                    @endif

                    {{-- Article Body (News Editorial Typography) --}}
                    <div class="mt-6 space-y-5 text-base sm:text-[17px] leading-[1.85] text-slate-800 text-justify [&_h2]:text-start [&_h3]:text-start [&_h2]:mt-8 [&_h2]:text-xl sm:[&_h2]:text-2xl [&_h2]:font-bold [&_h2]:text-slate-900 [&_h3]:mt-6 [&_h3]:text-lg sm:[&_h3]:text-xl [&_h3]:font-bold [&_h3]:text-slate-900 [&_ul]:list-disc [&_ul]:ps-6 [&_ol]:list-decimal [&_ol]:ps-6 [&_blockquote]:text-start [&_blockquote]:border-s-4 [&_blockquote]:border-primary [&_blockquote]:bg-surface-alabaster [&_blockquote]:px-5 [&_blockquote]:py-3.5 [&_blockquote]:rounded-e-xl [&_blockquote]:italic [&_blockquote]:text-slate-700 [&_blockquote_p]:inline [&_blockquote]:before:content-['\201C'] [&_blockquote]:before:font-serif [&_blockquote]:before:text-xl [&_blockquote]:before:text-gold-accent [&_blockquote]:before:me-1 [&_blockquote]:after:content-['\201D'] [&_blockquote]:after:font-serif [&_blockquote]:after:text-xl [&_blockquote]:after:text-gold-accent [&_blockquote]:after:ms-1 [&_a]:font-semibold [&_a]:text-primary [&_a]:underline">
                        {!! $formattedContent !!}
                    </div>

                    {{-- Bottom Tags / Hashtags & Back Bar --}}
                    <div class="mt-10 flex flex-col justify-between gap-4 border-t border-b border-border-subtle py-4 sm:flex-row sm:items-center">
                        <div class="flex flex-wrap items-center gap-2">
                            @foreach ($articleHashtags as $tag)
                                <a href="{{ $tag['url'] }}"
                                   class="inline-flex items-center rounded-full border border-border-subtle bg-surface-alabaster px-3 py-1 text-xs font-semibold text-primary transition hover:border-primary hover:bg-primary-container">
                                    {{ $tag['label'] }}
                                </a>
                            @endforeach
                        </div>

                        <a href="{{ route('articles.index', ['locale' => $currentLocale]) }}"
                           class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-primary hover:text-terracotta transition-colors shrink-0">
                            <span aria-hidden="true" class="rtl:rotate-180">&larr;</span>
                            <span>{{ __('nav_articles') }}</span>
                        </a>
                    </div>
                </article>

                {{-- Sticky Sidebar: Related Articles + SPMB Banner --}}
                <aside class="flex flex-col gap-4 lg:sticky lg:top-24 lg:col-span-4">
                    @if ($relatedArticles->isNotEmpty())
                        <div class="flex flex-col gap-3 rounded-xl border border-border-subtle bg-white p-4 text-start shadow-xs">
                            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-2.5">
                                <div class="flex items-center gap-2">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true" class="shrink-0">
                                        <rect x="5" y="5" width="14" height="14" stroke="#C9A227" stroke-width="1.6"></rect>
                                        <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" stroke="#1B5E20" stroke-width="1.4"></rect>
                                    </svg>
                                    <h2 class="text-sm font-bold text-on-surface">{{ __('articles_related_title') }}</h2>
                                </div>
                                <a href="{{ route('articles.index', ['locale' => $currentLocale]) }}" class="text-[11px] font-semibold text-primary hover:underline shrink-0">
                                    {{ __('btn_view_all') }}
                                </a>
                            </div>

                            <div class="flex flex-col divide-y divide-slate-100">
                                @foreach ($relatedArticles as $rel)
                                    <a href="{{ route('articles.show', ['locale' => $currentLocale, 'slug' => $rel->slug]) }}"
                                       class="group flex items-center gap-3 py-2.5 first:pt-0 last:pb-0">
                                        <div class="w-20 h-14 shrink-0 overflow-hidden rounded-lg bg-surface-alabaster">
                                            <img
                                                src="{{ $rel->image_url }}"
                                                alt="{{ $rel->title }}"
                                                width="160"
                                                height="112"
                                                loading="lazy"
                                                decoding="async"
                                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                            >
                                        </div>
                                        <div class="flex flex-col gap-1 min-w-0 flex-1">
                                            <div class="flex items-center gap-1.5 text-[10px]">
                                                @if ($rel->category)
                                                    <span class="font-bold text-primary truncate">{{ $rel->category->name }}</span>
                                                    <span class="text-slate-300" aria-hidden="true">&bull;</span>
                                                @endif
                                                <span class="text-slate-400 tabular-nums shrink-0">
                                                    {{ ($rel->published_at ?? $rel->created_at)?->translatedFormat('d M Y') }}
                                                </span>
                                            </div>
                                            <h3 class="text-xs font-semibold leading-snug text-slate-800 line-clamp-2 transition group-hover:text-primary">
                                                {{ $rel->title }}
                                            </h3>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-col gap-3 rounded-xl border border-gold-accent/60 bg-terracotta krawangan-dark p-5 text-start text-white shadow-xs">
                        <span class="text-[11px] font-bold uppercase tracking-widest text-gold-accent">{{ __('spmb_banner_badge') }}</span>
                        <h2 class="text-base font-bold leading-snug text-white">{{ __('spmb_banner_title') }}</h2>
                        <p class="text-xs leading-relaxed text-white/90">{{ __('spmb_banner_desc') }}</p>
                        <a href="{{ route('contact', ['locale' => $currentLocale]) }}#spmb"
                           class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-white px-4 py-2.5 text-xs font-bold text-terracotta transition hover:bg-surface-alabaster">
                            <span>{{ __('spmb_banner_cta') }}</span>
                            <svg class="h-3.5 w-3.5 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
