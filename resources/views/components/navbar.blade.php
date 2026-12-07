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
                        class="inline-flex items-center gap-1 h-8 px-2.5 rounded-lg border border-border-subtle bg-surface-alabaster text-on-surface hover:border-primary/40 hover:text-primary transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <span class="material-symbols-outlined text-[16px] text-primary">language</span>
                    <span class="text-xs font-semibold uppercase">{{ $locales[$currentLocale]['short'] ?? strtoupper($currentLocale) }}</span>
                    <span class="material-symbols-outlined text-[14px] text-on-surface-muted transition-transform duration-150" :class="langOpen ? 'rotate-180' : ''">expand_more</span>
                </button>

                <div x-show="langOpen"
                     x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     role="menu"
                     aria-label="{{ __('nav_language') }}"
                     class="absolute end-0 mt-2 w-48 rounded-xl bg-surface border border-border-subtle shadow-lg py-1.5 z-50">
                    @foreach ($locales as $code => $item)
                        <a href="{{ route($currentRouteName, array_merge($currentRouteParams, ['locale' => $code])) }}"
                           role="menuitem"
                           class="flex items-center justify-between px-3.5 py-2 text-start text-label-md transition-colors {{ $currentLocale === $code ? 'bg-primary-container text-primary font-semibold' : 'text-on-surface-muted hover:bg-surface-alabaster hover:text-on-surface' }}">
                            <span class="flex items-center gap-2.5">
                                <span class="text-[11px] font-bold uppercase tracking-wider px-1.5 py-0.5 rounded bg-surface-alabaster border border-border-subtle text-on-surface">{{ $item['short'] }}</span>
                                <span>{{ $item['name'] }}</span>
                            </span>
                            @if ($currentLocale === $code)
                                <span class="material-symbols-outlined text-[16px] text-primary">check</span>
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
