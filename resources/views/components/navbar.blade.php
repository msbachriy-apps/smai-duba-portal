@php
    $currentLocale = app()->getLocale();
    $locales = [
        'id' => ['short' => 'ID', 'name' => 'Bahasa Indonesia'],
        'en' => ['short' => 'EN', 'name' => 'English'],
        'ar' => ['short' => 'AR', 'name' => 'العربية'],
    ];
    $currentRouteName = request()->route()?->getName() ?? 'home';
    $currentRouteParams = request()->route()?->parameters() ?? [];
    $navMeta = \Illuminate\Support\Facades\Cache::remember('public.profile.identitas', 3600, function () {
        return \App\Models\SchoolProfile::where('key', 'identitas')->first()?->meta ?? [];
    });
    $navMeta = is_array($navMeta) ? $navMeta : [];
    $navLogoUrl = !empty($navMeta['logo_path']) ? asset('storage/' . $navMeta['logo_path']) : asset('images/logo-smai.png');
    $navSchoolName = ($currentLocale === 'id' && !empty($navMeta['school_name'])) ? $navMeta['school_name'] : __('school_name');
    $navSchoolSubtitle = ($currentLocale === 'id' && !empty($navMeta['school_subtitle'])) ? $navMeta['school_subtitle'] : __('school_subtitle');
@endphp

<header x-data="{ mobileOpen: false }" class="sticky top-0 z-50 bg-surface/95 backdrop-blur-md border-b border-border-subtle shadow-[0_2px_12px_-2px_rgba(17,24,39,0.06)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg lg:px-gutter-xl h-14 lg:h-16 flex items-center justify-between gap-2 sm:gap-gutter-md">
        {{-- Start: School Emblem + Title --}}
        <a href="{{ route('home', ['locale' => $currentLocale]) }}" class="flex items-center gap-2 sm:gap-2.5 min-w-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-lg">
            <img src="{{ $navLogoUrl }}" alt="{{ $navSchoolName }}" class="w-8 h-8 sm:w-9 sm:h-9 object-contain shrink-0">
            <div class="flex flex-col text-start min-w-0">
                <span class="font-bold text-sm text-primary tracking-tight leading-tight uppercase truncate">{{ $navSchoolName }}</span>
                <span class="font-semibold text-xs text-on-surface-muted leading-tight truncate">{{ $navSchoolSubtitle }}</span>
            </div>
        </a>

        {{-- End: Right-Aligned Menu Links + Language Icon Dropdown + Mobile Toggle --}}
        <div class="flex items-center gap-4 lg:gap-6 ms-auto shrink-0">
            <nav aria-label="{{ __('nav_main') }}" class="hidden xl:flex items-center gap-5 lg:gap-6">
                <a href="{{ route('profile', ['locale' => $currentLocale]) }}"
                   class="py-1.5 text-sm font-medium whitespace-nowrap transition-colors duration-150 {{ request()->routeIs('profile') ? 'text-primary font-semibold border-b-2 border-gold-accent' : 'text-on-surface-muted hover:text-primary' }}">
                    {{ __('nav_profile') }}
                </a>
                <a href="{{ route('programs', ['locale' => $currentLocale]) }}"
                   class="py-1.5 text-sm font-medium whitespace-nowrap transition-colors duration-150 {{ request()->routeIs('programs') ? 'text-primary font-semibold border-b-2 border-gold-accent' : 'text-on-surface-muted hover:text-primary' }}">
                    {{ __('nav_programs') }}
                </a>
                <a href="{{ route('achievements', ['locale' => $currentLocale]) }}"
                   class="py-1.5 text-sm font-medium whitespace-nowrap transition-colors duration-150 {{ request()->routeIs('achievements') ? 'text-primary font-semibold border-b-2 border-gold-accent' : 'text-on-surface-muted hover:text-primary' }}">
                    {{ __('nav_achievements') }}
                </a>
                <a href="{{ route('articles.index', ['locale' => $currentLocale]) }}"
                   class="py-1.5 text-sm font-medium whitespace-nowrap transition-colors duration-150 {{ request()->routeIs('articles.*') ? 'text-primary font-semibold border-b-2 border-gold-accent' : 'text-on-surface-muted hover:text-primary' }}">
                    {{ __('nav_articles') }}
                </a>
                <a href="{{ route('alumni.index', ['locale' => $currentLocale]) }}"
                   class="py-1.5 text-sm font-medium whitespace-nowrap transition-colors duration-150 {{ request()->routeIs('alumni.*') ? 'text-primary font-semibold border-b-2 border-gold-accent' : 'text-on-surface-muted hover:text-primary' }}">
                    {{ __('nav_alumni') }}
                </a>
                <a href="{{ route('contact', ['locale' => $currentLocale]) }}"
                   class="py-1.5 text-sm font-medium whitespace-nowrap transition-colors duration-150 {{ request()->routeIs('contact*') ? 'text-primary font-semibold border-b-2 border-gold-accent' : 'text-on-surface-muted hover:text-primary' }}">
                    {{ __('nav_contact') }}
                </a>
            </nav>

            {{-- Language Icon Dropdown --}}
            <div x-data="{ langOpen: false }"
                 @click.outside="langOpen = false"
                 @keydown.escape.window="langOpen = false"
                 class="relative">
                <button type="button"
                        @click="langOpen = !langOpen"
                        :aria-expanded="langOpen.toString()"
                        aria-haspopup="true"
                        aria-label="{{ __('nav_language') }}"
                        :class="langOpen ? 'border-primary bg-primary-container/50 text-primary' : 'border-border-subtle bg-surface-alabaster text-on-surface hover:border-primary/50 hover:bg-primary-container/30 hover:text-primary'"
                        class="inline-flex items-center gap-1.5 h-9 px-3 rounded-full border text-xs font-bold transition-all duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary cursor-pointer">
                    <svg class="h-4 w-4 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                    </svg>
                    <span class="tracking-wide uppercase">{{ $locales[$currentLocale]['short'] ?? strtoupper($currentLocale) }}</span>
                    <svg class="h-3.5 w-3.5 text-on-surface-muted transition-transform duration-150 shrink-0" :class="langOpen ? 'rotate-180 text-primary' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>

                <div x-show="langOpen"
                     x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     role="menu"
                     aria-label="{{ __('nav_language') }}"
                     class="absolute end-0 mt-2 w-52 rounded-2xl bg-surface border border-border-subtle shadow-xl ring-1 ring-black/5 p-1.5 z-50 space-y-0.5">
                    @foreach ($locales as $code => $item)
                        <a href="{{ route($currentRouteName, array_merge($currentRouteParams, ['locale' => $code])) }}"
                           role="menuitem"
                           class="flex items-center justify-between rounded-xl px-3 py-2 text-start text-xs transition-colors {{ $currentLocale === $code ? 'bg-primary-container text-primary font-bold' : 'text-on-surface-muted font-medium hover:bg-surface-alabaster hover:text-on-surface' }}">
                            <span class="flex items-center gap-2.5">
                                <span class="inline-flex h-6 w-7 items-center justify-center rounded-lg text-[10px] font-bold uppercase tracking-wider {{ $currentLocale === $code ? 'bg-primary text-on-primary' : 'bg-surface-alabaster border border-border-subtle text-on-surface' }}">{{ $item['short'] }}</span>
                                <span>{{ $item['name'] }}</span>
                            </span>
                            @if ($currentLocale === $code)
                                <svg class="h-4 w-4 text-primary shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Mobile Menu Toggle --}}
            <button type="button"
                    @click="mobileOpen = !mobileOpen"
                    aria-label="{{ __('nav_menu_toggle') }}"
                    class="xl:hidden inline-flex items-center justify-center rounded-lg border border-border-subtle p-1.5 text-on-surface hover:bg-surface-alabaster">
                <span class="material-symbols-outlined text-[20px]" x-text="mobileOpen ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div x-show="mobileOpen" x-cloak x-transition class="xl:hidden border-t border-border-subtle bg-surface px-4 py-3 space-y-1 shadow-lg">
        <a href="{{ route('profile', ['locale' => $currentLocale]) }}" class="block rounded-xl px-3.5 py-2.5 text-start text-sm font-medium {{ request()->routeIs('profile') ? 'bg-primary-container text-primary font-semibold' : 'text-on-surface-muted hover:bg-surface-alabaster' }}">{{ __('nav_profile') }}</a>
        <a href="{{ route('programs', ['locale' => $currentLocale]) }}" class="block rounded-xl px-3.5 py-2.5 text-start text-sm font-medium {{ request()->routeIs('programs') ? 'bg-primary-container text-primary font-semibold' : 'text-on-surface-muted hover:bg-surface-alabaster' }}">{{ __('nav_programs') }}</a>
        <a href="{{ route('achievements', ['locale' => $currentLocale]) }}" class="block rounded-xl px-3.5 py-2.5 text-start text-sm font-medium {{ request()->routeIs('achievements') ? 'bg-primary-container text-primary font-semibold' : 'text-on-surface-muted hover:bg-surface-alabaster' }}">{{ __('nav_achievements') }}</a>
        <a href="{{ route('articles.index', ['locale' => $currentLocale]) }}" class="block rounded-xl px-3.5 py-2.5 text-start text-sm font-medium {{ request()->routeIs('articles.*') ? 'bg-primary-container text-primary font-semibold' : 'text-on-surface-muted hover:bg-surface-alabaster' }}">{{ __('nav_articles') }}</a>
        <a href="{{ route('alumni.index', ['locale' => $currentLocale]) }}" class="block rounded-xl px-3.5 py-2.5 text-start text-sm font-medium {{ request()->routeIs('alumni.*') ? 'bg-primary-container text-primary font-semibold' : 'text-on-surface-muted hover:bg-surface-alabaster' }}">{{ __('nav_alumni') }}</a>
        <a href="{{ route('contact', ['locale' => $currentLocale]) }}" class="block rounded-xl px-3.5 py-2.5 text-start text-sm font-medium {{ request()->routeIs('contact*') ? 'bg-primary-container text-primary font-semibold' : 'text-on-surface-muted hover:bg-surface-alabaster' }}">{{ __('nav_contact') }}</a>
    </div>
</header>
