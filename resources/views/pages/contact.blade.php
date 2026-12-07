@extends('layouts.app')

@php
    $currentLocale = app()->getLocale();
    $identitasMeta = is_array($identitas?->meta) ? $identitas->meta : [];
    $contactAddress = ($currentLocale === 'id' && !empty($identitasMeta['address']))
        ? $identitasMeta['address']
        : ($identitasMeta['alamat'] ?? __('footer_address'));
    $contactEmail = $identitasMeta['email'] ?? 'smaitsbatiyahduba@gmail.com';
    $contactWhatsapp = $identitasMeta['whatsapp'] ?? '0878-6192-0666';
    $contactWhatsappUrl = $identitasMeta['whatsapp_url'] ?? 'https://wa.me/6287861920666';
    $contactHours = ($currentLocale === 'id' && !empty($identitasMeta['hours'])) ? $identitasMeta['hours'] : __('spmb_schedule_value');
    $contactMapsUrl = $identitasMeta['maps_url'] ?? 'https://maps.google.com/?q=Pondok+Pesantren+Darul+Ulum+Banyuanyar+Pamekasan';
    $contactMapsEmbed = $identitasMeta['maps_embed'] ?? 'https://www.google.com/maps?q=Pondok+Pesantren+Darul+Ulum+Banyuanyar+Pamekasan&output=embed';

    $faqCategoryLabels = [
        'ppdb' => __('faq_cat_pendaftaran'),
        'pendaftaran' => __('faq_cat_pendaftaran'),
        'kepesantrenan' => __('faq_cat_kepesantrenan'),
        'akademik' => __('faq_cat_akademik'),
        'kurikulum' => __('faq_cat_kurikulum'),
        'fasilitas' => __('faq_cat_fasilitas'),
    ];

    $faqSchemaEntities = $faqs->map(fn ($faq) => [
        '@type' => 'Question',
        'name' => strip_tags((string) $faq->question),
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => strip_tags((string) $faq->answer),
        ],
    ])->values()->all();

    $faqPageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqSchemaEntities,
    ];

    $hasSurveyErrors = $errors->hasAny(['respondent_role', 'rating_teaching', 'rating_facility', 'rating_service', 'suggestion']);
    $defaultServiceTab = (session('active_service_tab') === 'survey' || $hasSurveyErrors) ? 'survey' : 'feedback';
@endphp

@section('title', __('contact_page_title') . ' | SMA Al-Itsbatiyah DUBA')
@section('meta_description', __('contact_hero_subtitle'))
@section('canonical', route('contact', ['locale' => $currentLocale]))

@push('head')
    @if ($faqs->isNotEmpty())
        <script type="application/ld+json">{!! json_encode($faqPageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
@endpush

@section('content')
    {{-- 1. Editorial Header --}}
    <section class="relative overflow-hidden bg-primary krawangan-dark py-10 text-white lg:py-12">
        <div class="relative mx-auto flex max-w-7xl flex-col gap-3 px-4 text-start sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-emerald-100/80">
                <a href="{{ route('home', ['locale' => $currentLocale]) }}" class="transition hover:text-white">{{ __('nav_home') }}</a>
                <span aria-hidden="true">/</span>
                <span class="text-gold-accent">{{ __('nav_contact') }}</span>
            </nav>

            <h1 class="max-w-3xl text-2xl md:text-3xl lg:text-4xl font-bold leading-tight tracking-tight text-white text-balance">
                {{ __('contact_hero_title') }}
            </h1>
            <p class="max-w-2xl text-body-lg text-emerald-100/90">
                {{ __('contact_hero_subtitle') }}
            </p>
        </div>
    </section>

    {{-- 2. Section Info Pendaftaran (SPMB/PPDB) 4 Langkah & Persyaratan Berkas --}}
    <section id="spmb" class="scroll-mt-28 border-b border-border-subtle bg-white py-14 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-12">
                {{-- Left Column: 4-Step Admission Timeline + Required Documents --}}
                <div class="flex flex-col justify-between gap-7 rounded-2xl border-2 border-gold-accent/60 bg-surface p-7 text-start shadow-sm lg:col-span-7 lg:p-9">
                    <div class="flex flex-col gap-6">
                        <div class="flex flex-col gap-2">
                            <span class="inline-flex self-start rounded-full bg-primary-container px-3.5 py-1 text-label-md uppercase tracking-wider text-on-primary-container">
                                {{ __('spmb_section_badge') }}
                            </span>
                            <h2 class="text-headline-md text-on-surface">
                                {{ __('spmb_section_title') }}
                            </h2>
                        </div>

                        {{-- 4-Step Visual Timeline --}}
                        <ol class="flex flex-col gap-5">
                            @foreach ([1, 2, 3, 4] as $step)
                                <li class="flex items-start gap-4">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary text-sm font-bold text-white tabular-nums">
                                        {{ $step }}
                                    </span>
                                    <div class="flex flex-col gap-1">
                                        <h3 class="text-base font-bold text-on-surface">{{ __("spmb_step_{$step}_title") }}</h3>
                                        <p class="text-sm leading-relaxed text-on-surface-muted">{{ __("spmb_step_{$step}_desc") }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    {{-- Required Documents Box --}}
                    <div class="rounded-xl border border-border-subtle bg-surface-alabaster p-5">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-terracotta">
                            {{ __('spmb_docs_title') }}
                        </h3>
                        <ul class="mt-3 grid grid-cols-1 gap-2.5 text-sm text-slate-700 sm:grid-cols-2">
                            @foreach ([1, 2, 3, 4, 5, 6] as $docIdx)
                                <li class="flex items-start gap-2">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>{{ __("spmb_doc_{$docIdx}") }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Right Column: Warm Terracotta Schedule & Panitia Contact Card --}}
                <div class="flex flex-col justify-between gap-6 rounded-2xl border-2 border-gold-accent bg-terracotta p-7 text-start text-on-terracotta shadow-md lg:col-span-5 lg:p-9">
                    <div class="flex flex-col gap-5">
                        <div class="flex items-center gap-3 border-b border-on-terracotta/20 pb-4">
                            <span class="material-symbols-outlined text-[24px] text-gold-accent shrink-0" aria-hidden="true">event_available</span>
                            <h2 class="text-headline-md text-on-terracotta">
                                {{ __('spmb_card_title') }}
                            </h2>
                        </div>

                        <div class="flex flex-col gap-4">
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-[20px] text-gold-accent shrink-0 mt-0.5" aria-hidden="true">calendar_month</span>
                                <div class="flex flex-col">
                                    <span class="text-label-md text-terracotta-soft">{{ __('spmb_wave_label') }}</span>
                                    <span class="text-body-md text-on-terracotta">{{ __('spmb_wave_value') }}</span>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-[20px] text-gold-accent shrink-0 mt-0.5" aria-hidden="true">schedule</span>
                                <div class="flex flex-col">
                                    <span class="text-label-md text-terracotta-soft">{{ __('spmb_schedule_label') }}</span>
                                    <span class="text-body-md text-on-terracotta">{{ __('spmb_schedule_value') }}</span>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-[20px] text-gold-accent shrink-0 mt-0.5" aria-hidden="true">location_on</span>
                                <div class="flex flex-col">
                                    <span class="text-label-md text-terracotta-soft">{{ __('spmb_secretariat_label') }}</span>
                                    <span class="text-body-md text-on-terracotta">{{ __('spmb_secretariat_value') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 pt-2">
                        <a href="{{ $contactWhatsappUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2 rounded-lg bg-gold-accent px-5 py-3 text-label-lg text-on-surface transition-opacity hover:opacity-90">
                            <span>{{ __('spmb_btn_whatsapp') }} &#8599;</span>
                        </a>
                        <a href="mailto:{{ $contactEmail }}"
                           class="inline-flex items-center justify-center gap-2 rounded-lg border-2 border-on-terracotta px-5 py-3 text-label-lg text-on-terracotta transition-colors hover:bg-on-surface/10">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
                            <span>{{ __('spmb_btn_email') }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Interactive FAQ Accordion --}}
    <section
        id="faq"
        x-data="{ activeCat: 'all', openIndex: 0 }"
        class="scroll-mt-28 border-b border-border-subtle bg-surface-alabaster py-14 lg:py-20"
    >
        <div class="mx-auto flex max-w-5xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center gap-2 text-center">
                <span class="text-xs font-bold uppercase tracking-wider text-terracotta">{{ __('section_faq_badge') }}</span>
                <h2 class="text-2xl font-bold text-on-surface sm:text-3xl">{{ __('section_faq_title') }}</h2>
                <p class="max-w-2xl text-sm leading-relaxed text-on-surface-muted sm:text-base">
                    {{ __('faq_section_subtitle') }}
                </p>
            </div>

            {{-- Category Filter Pills --}}
            @if ($faqCategories->isNotEmpty())
                <div class="flex flex-wrap items-center justify-center gap-2" role="group" aria-label="{{ __('section_faq_badge') }}">
                    <button
                        type="button"
                        @click="activeCat = 'all'"
                        :class="activeCat === 'all' ? 'bg-primary text-white shadow-xs' : 'bg-white border border-border-subtle text-on-surface-muted hover:text-primary'"
                        class="rounded-full px-4 py-1.5 text-xs font-bold transition"
                    >
                        {{ __('faq_cat_all') }}
                    </button>
                    @foreach ($faqCategories as $cat)
                        <button
                            type="button"
                            @click="activeCat = @js($cat)"
                            :class="activeCat === @js($cat) ? 'bg-primary text-white shadow-xs' : 'bg-white border border-border-subtle text-on-surface-muted hover:text-primary'"
                            class="rounded-full px-4 py-1.5 text-xs font-bold transition"
                        >
                            {{ $faqCategoryLabels[$cat] ?? ucfirst($cat) }}
                        </button>
                    @endforeach
                </div>
            @endif

            {{-- Accordion Items --}}
            <div class="flex flex-col gap-4">
                @forelse ($faqs as $idx => $faq)
                    <div
                        x-show="activeCat === 'all' || activeCat === @js($faq->category)"
                        x-transition
                        class="overflow-hidden rounded-2xl border border-border-subtle bg-white text-start shadow-xs"
                    >
                        <button
                            type="button"
                            @click="openIndex = (openIndex === {{ $idx }} ? null : {{ $idx }})"
                            :aria-expanded="openIndex === {{ $idx }}"
                            class="flex w-full items-center justify-between gap-4 px-6 py-5 text-start"
                        >
                            <span class="text-base font-bold text-on-surface">{{ $faq->question }}</span>
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                                <svg x-show="openIndex !== {{ $idx }}" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                <svg x-cloak x-show="openIndex === {{ $idx }}" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15" />
                                </svg>
                            </span>
                        </button>

                        <div
                            x-show="openIndex === {{ $idx }}"
                            x-transition
                            class="border-t border-slate-100 px-6 pb-5 pt-4 text-sm leading-relaxed text-on-surface-muted"
                        >
                            {{ $faq->answer }}
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                        {{ __('faq_empty') }}
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 4. Layanan Aspirasi & Survei Mutu (2-Column Interactive Split) --}}
    <section id="layanan-publik" class="scroll-mt-28 border-b border-border-subtle bg-surface py-14 lg:py-20">
        <div class="mx-auto max-w-7xl px-gutter-lg lg:px-gutter-xl">
            <div class="mb-10 flex flex-col items-center gap-2 text-center">
                <span class="text-label-md uppercase tracking-widest text-primary">{{ __('service_section_badge') }}</span>
                <h2 class="text-headline-lg-mobile md:text-headline-lg text-on-surface">{{ __('service_section_title') }}</h2>
                <p class="max-w-2xl text-body-lg text-on-surface-muted">
                    {{ __('service_section_subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-12">
                {{-- Left Card: Kotak Keluhan, Aspirasi & Saran --}}
                <div id="keluhan" class="flex flex-col gap-6 rounded-2xl border border-border-subtle border-t-4 border-t-primary bg-surface p-7 text-start shadow-sm lg:col-span-6 lg:p-8">
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[24px] text-primary" aria-hidden="true">feedback</span>
                            <h3 class="text-headline-md text-on-surface">{{ __('feedback_card_title') }}</h3>
                        </div>
                        <p class="text-body-md text-on-surface-muted">{{ __('feedback_card_desc') }}</p>
                    </div>

                    @if (session('feedback_success'))
                        <div role="alert" class="flex items-start gap-3 rounded-xl border border-primary/30 bg-primary-container p-4 text-sm font-medium text-on-primary-container">
                            <span class="material-symbols-outlined text-[20px] text-primary shrink-0" aria-hidden="true">check_circle</span>
                            <span>{{ session('feedback_success') }}</span>
                        </div>
                    @endif

                    @if ($errors->any() && !$hasSurveyErrors)
                        <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                            <p class="font-bold">{{ __('form_error_heading') }}</p>
                            <ul class="mt-1.5 list-disc space-y-1 ps-5 text-xs">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        action="{{ route('contact.feedback', ['locale' => $currentLocale]) }}"
                        method="POST"
                        x-data="{ anonymous: {{ old('is_anonymous') ? 'true' : 'false' }} }"
                        class="flex flex-1 flex-col justify-between gap-5"
                    >
                        @csrf
                        <div class="hidden" aria-hidden="true">
                            <label for="fb_website_url">Website</label>
                            <input type="text" id="fb_website_url" name="website_url" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="flex flex-col gap-4">
                            <div class="flex flex-col gap-3 rounded-xl border border-border-subtle bg-surface-alabaster p-4">
                                <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm font-semibold text-on-surface">
                                    <input
                                        type="checkbox"
                                        name="is_anonymous"
                                        value="1"
                                        x-model="anonymous"
                                        class="h-4 w-4 rounded border-border-subtle text-primary focus:ring-primary"
                                    >
                                    <span>{{ __('feedback_anonymous_toggle') }}</span>
                                </label>

                                <div x-show="!anonymous" x-transition class="flex flex-col gap-1.5">
                                    <label for="sender_name" class="text-label-md text-on-surface-muted">{{ __('feedback_field_name') }}</label>
                                    <input
                                        type="text"
                                        id="sender_name"
                                        name="sender_name"
                                        value="{{ old('sender_name') }}"
                                        maxlength="100"
                                        class="w-full rounded-lg border border-border-subtle bg-surface px-4 py-2.5 text-body-md text-on-surface focus:border-primary focus:outline-none"
                                    >
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div class="flex flex-col gap-1.5">
                                    <label for="sender_role" class="text-label-lg text-on-surface">
                                        {{ __('feedback_field_role') }} <span class="text-red-600">*</span>
                                    </label>
                                    <select
                                        id="sender_role"
                                        name="sender_role"
                                        required
                                        class="w-full rounded-lg border border-border-subtle bg-surface-alabaster px-3.5 py-2.5 text-body-md text-on-surface focus:border-primary focus:bg-surface focus:outline-none"
                                    >
                                        <option value="wali_murid" @selected(old('sender_role') === 'wali_murid')>{{ __('role_wali_murid') }}</option>
                                        <option value="siswa" @selected(old('sender_role') === 'siswa')>{{ __('role_siswa') }}</option>
                                        <option value="alumni" @selected(old('sender_role') === 'alumni')>{{ __('role_alumni') }}</option>
                                        <option value="umum" @selected(old('sender_role') === 'umum')>{{ __('role_umum') }}</option>
                                    </select>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label for="fb_category" class="text-label-lg text-on-surface">
                                        {{ __('feedback_field_category') }} <span class="text-red-600">*</span>
                                    </label>
                                    <select
                                        id="fb_category"
                                        name="category"
                                        required
                                        class="w-full rounded-lg border border-border-subtle bg-surface-alabaster px-3.5 py-2.5 text-body-md text-on-surface focus:border-primary focus:bg-surface focus:outline-none"
                                    >
                                        <option value="akademik" @selected(old('category') === 'akademik')>{{ __('fb_cat_akademik') }}</option>
                                        <option value="fasilitas" @selected(old('category') === 'fasilitas')>{{ __('fb_cat_fasilitas') }}</option>
                                        <option value="pelayanan" @selected(old('category') === 'pelayanan')>{{ __('fb_cat_pelayanan') }}</option>
                                        <option value="kepesantrenan" @selected(old('category') === 'kepesantrenan')>{{ __('fb_cat_kepesantrenan') }}</option>
                                        <option value="lainnya" @selected(old('category') === 'lainnya')>{{ __('fb_cat_lainnya') }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="fb_message" class="text-label-lg text-on-surface">
                                    {{ __('feedback_field_message') }} <span class="text-red-600">*</span>
                                </label>
                                <textarea
                                    id="fb_message"
                                    name="message"
                                    rows="4"
                                    required
                                    minlength="10"
                                    maxlength="2000"
                                    class="w-full rounded-lg border border-border-subtle bg-surface-alabaster px-4 py-2.5 text-body-md text-on-surface focus:border-primary focus:bg-surface focus:outline-none"
                                >{{ old('message') }}</textarea>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-6 py-3 text-label-lg text-on-primary transition-opacity hover:opacity-90">
                                <span>{{ __('feedback_submit_btn') }}</span>
                                <span class="material-symbols-outlined text-[18px] rtl:rotate-180" aria-hidden="true">send</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Right Card: Survei Kepuasan Layanan & Fasilitas --}}
                <div id="survei" class="scroll-mt-28 flex flex-col justify-between gap-6 rounded-2xl border border-border-subtle border-t-4 border-t-gold-accent bg-surface-alabaster p-7 text-start shadow-sm lg:col-span-6 lg:p-8">
                    <div class="flex flex-col gap-5">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                            <div class="flex flex-col gap-2">
                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-[24px] text-terracotta" aria-hidden="true">rate_review</span>
                                    <h3 class="text-headline-md text-on-surface">{{ __('survey_card_title') }}</h3>
                                </div>
                                <p class="text-body-md text-on-surface-muted">{{ __('survey_card_desc') }}</p>
                            </div>
                            @if ($surveyStats['count'] > 0)
                                <div class="shrink-0 rounded-full border border-gold-accent/40 bg-surface px-3.5 py-1 text-label-md text-on-surface">
                                    {{ __('survey_respondents_count') }}: <strong class="text-primary tabular-nums">{{ $surveyStats['count'] }}</strong>
                                </div>
                            @endif
                        </div>

                        @if (session('survey_success'))
                            <div role="alert" class="flex items-start gap-3 rounded-xl border border-primary/30 bg-primary-container p-4 text-sm font-medium text-on-primary-container">
                                <span class="material-symbols-outlined text-[20px] text-primary shrink-0" aria-hidden="true">check_circle</span>
                                <span>{{ session('survey_success') }}</span>
                            </div>
                        @endif

                        @if ($hasSurveyErrors)
                            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                                <p class="font-bold">{{ __('form_error_heading') }}</p>
                                <ul class="mt-1.5 list-disc space-y-1 ps-5 text-xs">
                                    @foreach ($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form
                            action="{{ route('contact.survey', ['locale' => $currentLocale]) }}"
                            method="POST"
                            x-data="{
                                teaching: {{ (int) old('rating_teaching', 5) }},
                                facility: {{ (int) old('rating_facility', 5) }},
                                service: {{ (int) old('rating_service', 5) }}
                            }"
                            class="flex flex-col gap-4"
                        >
                            @csrf
                            <div class="hidden" aria-hidden="true">
                                <label for="sv_website_url">Website</label>
                                <input type="text" id="sv_website_url" name="website_url" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="respondent_role" class="text-label-lg text-on-surface">
                                    {{ __('survey_field_role') }} <span class="text-red-600">*</span>
                                </label>
                                <select
                                    id="respondent_role"
                                    name="respondent_role"
                                    required
                                    class="w-full rounded-lg border border-border-subtle bg-surface px-3.5 py-2.5 text-body-md text-on-surface focus:border-primary focus:outline-none"
                                >
                                    <option value="wali_murid" @selected(old('respondent_role') === 'wali_murid')>{{ __('role_wali_murid') }}</option>
                                    <option value="siswa" @selected(old('respondent_role') === 'siswa')>{{ __('role_siswa') }}</option>
                                    <option value="alumni" @selected(old('respondent_role') === 'alumni')>{{ __('role_alumni') }}</option>
                                    <option value="umum" @selected(old('respondent_role') === 'umum')>{{ __('role_umum') }}</option>
                                </select>
                            </div>

                            {{-- 3 Rating Aspects (1-5 Interactive Stars) --}}
                            <div class="flex flex-col gap-3">
                                @foreach ([
                                    ['field' => 'rating_teaching', 'model' => 'teaching', 'label' => __('survey_field_teaching')],
                                    ['field' => 'rating_facility', 'model' => 'facility', 'label' => __('survey_field_facility')],
                                    ['field' => 'rating_service', 'model' => 'service', 'label' => __('survey_field_service')],
                                ] as $aspect)
                                    <div class="flex flex-col justify-between gap-2 rounded-xl border border-border-subtle bg-surface px-4 py-3.5 sm:flex-row sm:items-center">
                                        <span class="text-label-lg text-on-surface">{{ $aspect['label'] }}</span>

                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <input type="hidden" name="{{ $aspect['field'] }}" :value="{{ $aspect['model'] }}">
                                            <div class="flex items-center gap-0.5" role="radiogroup" aria-label="{{ $aspect['label'] }}">
                                                @for ($score = 1; $score <= 5; $score++)
                                                    <button
                                                        type="button"
                                                        @click="{{ $aspect['model'] }} = {{ $score }}"
                                                        :aria-label="'{{ $score }} / 5'"
                                                        :class="{{ $aspect['model'] }} >= {{ $score }} ? 'text-gold-accent' : 'text-on-surface-subtle/40'"
                                                        class="p-0.5 transition-colors focus:outline-none"
                                                    >
                                                        <span class="material-symbols-outlined text-[20px]" :style="{{ $aspect['model'] }} >= {{ $score }} ? 'font-variation-settings: \'FILL\' 1;' : ''">star</span>
                                                    </button>
                                                @endfor
                                            </div>
                                            <span class="ms-1 text-label-md text-on-surface-subtle tabular-nums" x-text="{{ $aspect['model'] }} + '/5'">5/5</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="suggestion" class="text-label-lg text-on-surface">
                                    {{ __('survey_field_suggestion') }}
                                </label>
                                <input
                                    type="text"
                                    id="suggestion"
                                    name="suggestion"
                                    value="{{ old('suggestion') }}"
                                    maxlength="1500"
                                    class="w-full rounded-lg border border-border-subtle bg-surface px-4 py-2.5 text-body-md text-on-surface focus:border-primary focus:outline-none"
                                >
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-terracotta px-6 py-3 text-label-lg text-on-terracotta transition-opacity hover:opacity-90">
                                    <span>{{ __('survey_submit_btn') }} &#8599;</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Informasi Kontak Resmi & Google Maps Embed --}}
    <section id="lokasi" class="scroll-mt-28 bg-surface-alabaster py-14 lg:py-20">
        <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-2 text-start">
                <span class="text-xs font-bold uppercase tracking-wider text-terracotta">{{ __('contact_info_badge') }}</span>
                <h2 class="text-2xl font-bold text-on-surface sm:text-3xl">{{ __('contact_info_title') }}</h2>
                <p class="max-w-2xl text-sm leading-relaxed text-on-surface-muted sm:text-base">
                    {{ __('contact_info_subtitle') }}
                </p>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-12">
                {{-- Contact Info Cards --}}
                <div class="grid grid-cols-1 gap-4 lg:col-span-5">
                    <div class="flex items-start gap-4 rounded-2xl border border-border-subtle bg-white p-5 text-start shadow-xs">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                            </svg>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-on-surface">{{ __('contact_label_address') }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-on-surface-muted">
                                {{ $contactAddress }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 rounded-2xl border border-border-subtle bg-white p-5 text-start shadow-xs">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-on-surface">{{ __('contact_label_email') }}</h3>
                            <a href="mailto:{{ $contactEmail }}" class="mt-1 inline-block text-sm font-semibold text-primary hover:underline">
                                {{ $contactEmail }}
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 rounded-2xl border border-border-subtle bg-white p-5 text-start shadow-xs">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                            </svg>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-on-surface">{{ __('contact_label_social') }}</h3>
                            <a href="{{ $contactWhatsappUrl }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-block text-sm font-semibold text-primary hover:underline tabular-nums">
                                {{ $contactWhatsapp }}
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 rounded-2xl border border-border-subtle bg-white p-5 text-start shadow-xs">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-on-surface">{{ __('contact_label_hours') }}</h3>
                            <p class="mt-1 text-sm text-on-surface-muted">{{ $contactHours }}</p>
                        </div>
                    </div>
                </div>

                {{-- Google Maps Embed Card --}}
                <div class="flex flex-col overflow-hidden rounded-2xl border border-border-subtle bg-white shadow-xs lg:col-span-7">
                    <div class="relative min-h-[280px] flex-1">
                        <iframe
                            title="{{ __('contact_map_title') }}"
                            src="{{ $contactMapsEmbed }}"
                            width="100%"
                            height="100%"
                            style="border:0; min-height: 340px;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            class="h-full w-full"
                        ></iframe>
                    </div>
                    <div class="flex flex-col items-start justify-between gap-3 border-t border-slate-100 bg-white p-4 sm:flex-row sm:items-center sm:px-6">
                        <span class="text-xs font-semibold text-on-surface-muted">
                            {{ $contactAddress }}
                        </span>
                        <a
                            href="{{ $contactMapsUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:underline"
                        >
                            <span>{{ __('contact_open_maps') }}</span>
                            <svg class="h-3.5 w-3.5 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
