@php
    $currentLocale = app()->getLocale();
    $siteMeta = \Illuminate\Support\Facades\Cache::remember('public.profile.identitas', 3600, function () {
        return \App\Models\SchoolProfile::where('key', 'identitas')->first()?->meta ?? [];
    });
    $siteMeta = is_array($siteMeta) ? $siteMeta : [];

    $rawFooterAccreditation = !empty($siteMeta['akreditasi']) ? trim((string) $siteMeta['akreditasi']) : '';
    if ($currentLocale === 'id' && $rawFooterAccreditation !== '') {
        $accreditationLabel = (str_contains(strtolower($rawFooterAccreditation), 'akreditasi') || str_contains(strtolower($rawFooterAccreditation), 'terakreditasi'))
            ? $rawFooterAccreditation
            : 'Terakreditasi ' . $rawFooterAccreditation;
    } elseif ($rawFooterAccreditation !== '' && strlen($rawFooterAccreditation) <= 3) {
        $accreditationPrefix = $currentLocale === 'en' ? 'Accredited' : ($currentLocale === 'ar' ? 'اعتماد' : 'Terakreditasi');
        $accreditationLabel = $accreditationPrefix . ' ' . $rawFooterAccreditation;
    } else {
        $accreditationLabel = __('footer_accreditation');
    }
    $npsnLabel = 'NPSN: ' . ($siteMeta['npsn'] ?? '69774631') . ' - ' . $accreditationLabel;
    $siteLogoUrl = !empty($siteMeta['logo_path']) ? asset('storage/' . $siteMeta['logo_path']) : asset('images/logo-smai.png');
    $siteSchoolName = ($currentLocale === 'id' && !empty($siteMeta['school_name'])) ? $siteMeta['school_name'] : __('school_name');
    $siteSchoolSubtitle = ($currentLocale === 'id' && !empty($siteMeta['school_subtitle'])) ? $siteMeta['school_subtitle'] : __('school_subtitle');
    $siteAddress = ($currentLocale === 'id' && !empty($siteMeta['address'])) ? $siteMeta['address'] : __('footer_address');
    $siteEmail = $siteMeta['email'] ?? 'smaitsbatiyahduba@gmail.com';
    $siteWhatsapp = $siteMeta['whatsapp'] ?? '0878-6192-0666';
    $siteWhatsappUrl = $siteMeta['whatsapp_url'] ?? 'https://wa.me/6287861920666';
    $siteHours = ($currentLocale === 'id' && !empty($siteMeta['hours'])) ? $siteMeta['hours'] : __('footer_hours');
    $siteMapsUrl = $siteMeta['maps_url'] ?? 'https://maps.google.com/?q=Pondok+Pesantren+Darul+Ulum+Banyuanyar+Pamekasan';

    $socialLinks = array_values(array_filter([
        [
            'name' => 'Instagram',
            'url' => $siteMeta['instagram_url'] ?? 'https://www.instagram.com/smaitsbatiyah.duba/',
            'svg' => '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
        ],
        [
            'name' => 'YouTube',
            'url' => $siteMeta['youtube_url'] ?? 'https://www.youtube.com/@smaitsbatiyahduba',
            'svg' => '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="currentColor" stroke="none"/></svg>',
        ],
        [
            'name' => 'TikTok',
            'url' => $siteMeta['tiktok_url'] ?? 'https://www.tiktok.com/@smaitsbatiyah.duba',
            'svg' => '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3.15 15a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.81a8.23 8.23 0 0 0 4.76 1.5V6.86a4.84 4.84 0 0 1-1-.17z"/></svg>',
        ],
        [
            'name' => 'Facebook',
            'url' => $siteMeta['facebook_url'] ?? 'https://www.facebook.com/smaitsbatiyah.duba',
            'svg' => '<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
        ],
    ], fn ($item) => ! empty($item['url'])));
@endphp

<footer class="bg-footer-forest text-on-footer krawangan-dark border-t border-gold-accent/20">
    {{-- Main 4-Column Footer Grid & Unified Copyright --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg lg:px-gutter-xl py-6 md:py-7">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 md:gap-6 lg:gap-7">

            {{-- Col 1: Brand Identity, Address & Official Social Media --}}
            <div class="md:col-span-4 flex flex-col gap-2.5 text-start">
                <div class="flex items-center gap-2.5">
                    <img src="{{ $siteLogoUrl }}" alt="{{ $siteSchoolName }}" class="w-8 h-8 object-contain shrink-0">
                    <div class="flex flex-col">
                        <span class="text-xs font-bold text-on-footer uppercase tracking-wide leading-tight">{{ $siteSchoolName }}</span>
                        <span class="text-[11px] text-on-footer-muted leading-tight">{{ $siteSchoolSubtitle }}</span>
                    </div>
                </div>

                <p class="text-[11px] text-on-footer-muted leading-relaxed max-w-sm">
                    {{ $siteAddress }}
                </p>

                {{-- Official Social Media --}}
                <div class="pt-0.5 flex flex-col items-start gap-1.5">
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-gold-accent">{{ __('footer_social_title') }}</span>
                    <div class="flex items-center gap-1.5">
                        @foreach($socialLinks as $social)
                            <a href="{{ $social['url'] }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="{{ $social['name'] }} {{ __('school_name') }}"
                               title="{{ $social['name'] }}"
                               class="w-7 h-7 rounded-lg bg-on-footer/8 border border-on-footer/15 flex items-center justify-center text-on-footer-muted hover:text-gold-accent hover:border-gold-accent/60 hover:bg-gold-accent/10 transition-all duration-150">
                                {!! $social['svg'] !!}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Col 2: Quick Navigation (Desktop / Tablet) --}}
            <div class="hidden md:flex md:col-span-2 flex-col gap-2 text-start">
                <h3 class="text-[11px] font-bold uppercase tracking-wider text-on-footer">{{ __('footer_nav_title') }}</h3>
                <ul class="flex flex-col gap-1.5">
                    <li>
                        <a href="{{ route('profile', ['locale' => $currentLocale]) }}"
                           class="text-xs text-on-footer-muted hover:text-gold-accent transition-colors">
                            {{ __('footer_nav_profile') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('programs', ['locale' => $currentLocale]) }}"
                           class="text-xs text-on-footer-muted hover:text-gold-accent transition-colors">
                            {{ __('nav_programs_featured') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('achievements', ['locale' => $currentLocale]) }}"
                           class="text-xs text-on-footer-muted hover:text-gold-accent transition-colors">
                            {{ __('footer_nav_achievements') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('alumni.index', ['locale' => $currentLocale]) }}"
                           class="text-xs text-on-footer-muted hover:text-gold-accent transition-colors">
                            {{ __('nav_alumni') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('articles.index', ['locale' => $currentLocale]) }}"
                           class="text-xs text-on-footer-muted hover:text-gold-accent transition-colors">
                            {{ __('footer_nav_articles') }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Col 3: Official Contact & Public Service Links --}}
            <div class="md:col-span-3 flex flex-col gap-2 text-start">
                <h3 class="text-[11px] font-bold uppercase tracking-wider text-on-footer">{{ __('footer_contact_title') }}</h3>
                <div class="flex flex-col gap-1.5">
                    <a href="mailto:{{ $siteEmail }}"
                       class="text-xs text-on-footer-muted hover:text-on-footer transition-colors truncate">
                        {{ $siteEmail }}
                    </a>

                    <a href="{{ $siteWhatsappUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="text-xs text-on-footer-muted hover:text-on-footer transition-colors tabular-nums">
                        {{ $siteWhatsapp }}
                    </a>

                    <span class="text-[11px] text-on-footer-muted">
                        {{ $siteHours }}
                    </span>

                    {{-- Sub-section: Layanan (Desktop / Tablet) --}}
                    <div class="hidden md:flex flex-col gap-1.5 pt-2 border-t border-on-footer/10">
                        <h4 class="text-[11px] font-bold uppercase tracking-wider text-on-footer">{{ __('footer_services_heading') }}</h4>
                        <ul class="flex flex-col gap-1 text-xs text-on-footer-muted">
                            <li>
                                <a href="{{ route('contact', ['locale' => $currentLocale]) }}#faq" class="hover:text-gold-accent transition-colors">{{ __('footer_service_faq') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('contact', ['locale' => $currentLocale]) }}#survei" class="hover:text-gold-accent transition-colors">{{ __('footer_service_survey') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('contact', ['locale' => $currentLocale]) }}#layanan-publik" class="hover:text-gold-accent transition-colors">{{ __('footer_service_feedback') }}</a>
                            </li>
                        </ul>
                    </div>

                    {{-- Compact Map Link on Mobile --}}
                    <a href="{{ $siteMapsUrl }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="md:hidden inline-flex items-center gap-2 text-xs text-gold-accent hover:underline pt-0.5">
                        <span class="material-symbols-outlined text-[15px] leading-none shrink-0">location_on</span>
                        <span>{{ __('footer_map_open') }}</span>
                    </a>
                </div>
            </div>

            {{-- Col 4: Sleek Location Card (Desktop / Tablet) --}}
            <div class="hidden md:flex md:col-span-3 flex-col gap-2 text-start">
                <h3 class="text-[11px] font-bold uppercase tracking-wider text-on-footer">{{ __('footer_location_title') }}</h3>
                <a href="{{ $siteMapsUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="group relative block rounded-xl overflow-hidden border border-on-footer/15 bg-primary/40 hover:border-gold-accent/60 transition-all duration-200 p-3.5">
                    {{-- Stylized Coordinate Grid Background --}}
                    <svg class="absolute inset-0 w-full h-full opacity-15 pointer-events-none" viewBox="0 0 240 100" fill="none" aria-hidden="true">
                        <path d="M0 25 H240 M0 55 H240 M0 80 H240 M45 0 V100 M115 0 V100 M185 0 V100" stroke="currentColor" stroke-width="0.7" stroke-dasharray="3 3"/>
                        <path d="M15 85 Q 85 45, 165 55 T 235 20" stroke="#C9A227" stroke-width="1.4" fill="none"/>
                    </svg>

                    <div class="relative z-10 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-8 h-8 rounded-full bg-gold-accent text-on-surface flex items-center justify-center shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                                <span class="material-symbols-outlined text-[17px] leading-none">location_on</span>
                            </span>
                            <div class="flex flex-col min-w-0">
                                <span class="text-xs font-semibold text-on-footer truncate">{{ __('footer_location_name') }}</span>
                                <span class="text-[10px] text-on-footer-muted truncate">{{ __('footer_location_city') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 mt-3 pt-2 border-t border-on-footer/10 flex items-center justify-between text-[11px] text-gold-accent font-medium">
                        <span>{{ __('footer_map_open') }}</span>
                        <span class="material-symbols-outlined text-[14px] leading-none group-hover:translate-x-0.5 rtl:group-hover:-translate-x-0.5 transition-transform">open_in_new</span>
                    </div>
                </a>
            </div>
        </div>

        {{-- Unified Copyright Bar inside Footer --}}
        <div class="mt-5 pt-3 border-t border-on-footer/12 flex flex-col sm:flex-row items-center justify-between gap-1 sm:gap-2 text-center sm:text-start">
            <p class="text-[10px] sm:text-[11px] text-on-footer-muted leading-snug">
                &copy; {{ date('Y') }} {{ __('school_name') }} {{ __('school_subtitle') }}. {{ __('footer_rights') }}
            </p>
            <span class="text-[9px] sm:text-[10px] font-medium tracking-wider text-gold-accent/80 uppercase">
                {{ $npsnLabel }}
            </span>
        </div>
    </div>
</footer>
