<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <meta name="theme-color" content="#1B5E20">
    <title>@yield('title', __('school_name') . ' — ' . __('school_subtitle'))</title>
    <meta name="description" content="@yield('meta_description', __('hero_subtitle'))">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smai.png') }}">

    @php
        $currentRouteName = request()->route()?->getName();
        $currentRouteParams = request()->route()?->parameters() ?? [];
    @endphp
    @if ($currentRouteName && \Illuminate\Support\Facades\Route::has($currentRouteName))
        @foreach (['id', 'en', 'ar'] as $altLocale)
            <link rel="alternate" hreflang="{{ $altLocale }}" href="{{ route($currentRouteName, array_merge($currentRouteParams, ['locale' => $altLocale])) }}">
        @endforeach
        <link rel="alternate" hreflang="x-default" href="{{ route($currentRouteName, array_merge($currentRouteParams, ['locale' => 'id'])) }}">
    @endif

    {{-- Dynamic Open Graph & Twitter Card Meta Tags --}}
    <meta property="og:site_name" content="{{ __('school_name') }} {{ __('school_subtitle') }}">
    <meta property="og:locale" content="{{ match(app()->getLocale()) { 'en' => 'en_US', 'ar' => 'ar_SA', default => 'id_ID' } }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', $__env->yieldContent('title', __('school_name') . ' — ' . __('school_subtitle')))">
    <meta property="og:description" content="@yield('og_description', $__env->yieldContent('meta_description', __('hero_subtitle')))">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/logo-smai.png'))">

    <meta name="twitter:card" content="@yield('twitter_card', 'summary_large_image')">
    <meta name="twitter:title" content="@yield('og_title', $__env->yieldContent('title', __('school_name') . ' — ' . __('school_subtitle')))">
    <meta name="twitter:description" content="@yield('og_description', $__env->yieldContent('meta_description', __('hero_subtitle')))">
    <meta name="twitter:image" content="@yield('og_image', asset('images/logo-smai.png'))">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @if (app()->getLocale() === 'ar')
        <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Noto+Kufi+Arabic:wght@400;500;600&display=swap" rel="stylesheet">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @endif

    <style>[x-cloak] { display: none !important; }</style>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => ['HighSchool', 'EducationalOrganization'],
            'name' => 'SMA Al-Itsbatiyah Darul Ulum Banyuanyar',
            'url' => url('/'),
            'logo' => asset('images/logo-smai.png'),
            'email' => 'smaitsbatiyahduba@gmail.com',
            'telephone' => '+62-878-6192-0666',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Dsn. Ponpes Banyuanyar, Desa Potoan Daja, Kec. Palengaan',
                'addressLocality' => 'Pamekasan',
                'addressRegion' => 'Jawa Timur',
                'postalCode' => '69362',
                'addressCountry' => 'ID',
            ],
            'sameAs' => [
                'https://www.instagram.com/smaitsbatiyah.duba/',
                'https://www.youtube.com/@smaitsbatiyahduba',
                'https://www.tiktok.com/@smaitsbatiyah.duba',
                'https://www.facebook.com/smaitsbatiyah.duba',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    @stack('head')
</head>
<body class="{{ app()->getLocale() === 'ar' ? 'font-arabic' : 'font-sans' }} bg-alabaster text-slate-800 antialiased selection:bg-emerald-primary selection:text-white">
    {{-- Initial Website Loading Screen (First Open) --}}
    <div id="smai-preloader"
         aria-hidden="true"
         class="fixed inset-0 z-[100] flex flex-col items-center justify-center gap-4 bg-footer-forest text-on-footer transition-opacity duration-500"
         style="display: none;">
        <div class="relative flex items-center justify-center w-24 h-24">
            <div class="absolute inset-0 rounded-full border-2 border-gold-accent/20 border-t-gold-accent animate-spin"></div>
            <img src="{{ asset('images/logo-smai.png') }}" alt="{{ __('school_name') }}" class="w-14 h-14 object-contain">
        </div>
        <div class="flex flex-col items-center text-center gap-1 px-6">
            <span class="text-label-lg font-bold tracking-wider uppercase text-on-footer">{{ __('school_name') }}</span>
            <span class="text-label-md text-gold-accent/90">{{ __('school_subtitle') }}</span>
        </div>
    </div>
    <script>
        (function () {
            var el = document.getElementById('smai-preloader');
            if (!el) return;
            try {
                if (sessionStorage.getItem('smai_loaded')) {
                    el.remove();
                    return;
                }
            } catch (e) {}
            el.style.display = 'flex';
            var start = Date.now();
            var hide = function () {
                var elapsed = Date.now() - start;
                var delay = Math.max(0, 450 - elapsed);
                setTimeout(function () {
                    el.classList.add('opacity-0', 'pointer-events-none');
                    try { sessionStorage.setItem('smai_loaded', '1'); } catch (e) {}
                    setTimeout(function () { el.remove(); }, 500);
                }, delay);
            };
            if (document.readyState === 'complete') {
                hide();
            } else {
                window.addEventListener('load', hide, { once: true });
                setTimeout(hide, 1800);
            }
        })();
    </script>

    <x-navbar />

    <main>
        @yield('content')
    </main>

    <x-footer />
    @stack('scripts')
</body>
</html>
