@extends('layouts.app')

@section('title', 'Bank Mitra Syariah Ponorogo: Menebar Manfaat Sesuai Syariat')

@php
    $productThemes = [
        'tabungan' => 'from-blue-500/20 to-sky-500/10 ring-blue-400/30',
        'deposito-ib-mudharabah' => 'from-teal-500/20 to-cyan-500/10 ring-teal-400/30',
        'pembiayaan' => 'from-emerald-500/20 to-green-500/10 ring-emerald-400/30',
        'gadai-syariah' => 'from-amber-500/20 to-yellow-500/10 ring-amber-400/30',
    ];
    $valueColors = [
        'Mudah' => 'bg-blue-600 text-white',
        'Murah' => 'bg-amber-500 text-white',
        'Berkah' => 'bg-emerald-600 text-white',
        'Amanah' => 'bg-teal-600 text-white',
    ];
@endphp

@section('content')
    {{-- Full-Bleed Centered Cinematic Hero + Floating 4-Product Dock --}}
    <section class="relative -mt-[56px] overflow-hidden bg-syariah-motif pt-20 pb-10 text-white md:-mt-[76px] md:pt-32 md:pb-16 lg:pt-36 lg:pb-20">
        {{-- Animated Geometric Syariah Linework --}}
        <svg class="pointer-events-none absolute -right-20 top-10 h-[460px] w-[460px] opacity-25 motion-float" aria-hidden="true" viewBox="0 0 240 240" fill="none">
            <rect x="45" y="45" width="150" height="150" rx="8" stroke="#4ade80" stroke-width="1.2" class="svg-draw"/>
            <rect x="45" y="45" width="150" height="150" rx="8" transform="rotate(45 120 120)" stroke="#f59e0b" stroke-width="1.2" class="svg-draw-delay"/>
            <circle cx="120" cy="120" r="92" stroke="#60a5fa" stroke-width="1" class="svg-draw"/>
        </svg>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <h1 class="text-balance text-[30px] font-bold leading-[1.12] tracking-[-0.03em] sm:text-5xl lg:text-6xl lg:leading-[1.08]">
                    Amanah menjaga <span class="text-sky-300">harta</span>, menebar <span class="text-emerald-300">manfaat</span> sesuai syariat.
                </h1>
                <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-white/80 sm:text-lg">
                    PT BPRS Mitra Mentari Sejahtera (Bank Mitra Syariah Ponorogo), Badan Usaha Milik Muhammadiyah yang berizin OJK dan dijamin LPS hingga Rp2 miliar.
                </p>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('products.index') }}"
                       class="btn-shimmer inline-flex h-12 items-center rounded-full bg-gradient-to-r from-blue-500 via-teal-500 to-emerald-500 px-7 text-sm font-semibold text-white shadow-hero transition hover:-translate-y-0.5">
                        Jelajahi Produk
                    </a>
                    <a href="{{ route('profile') }}"
                       class="inline-flex h-12 items-center rounded-full bg-white/12 px-7 text-sm font-semibold text-white ring-1 ring-white/20 transition hover:bg-white/20">
                        Profil Perusahaan
                    </a>
                </div>
            </div>

            {{-- Floating Interactive 4-Product Dock (2x2 Grid on Mobile, 4-Col Grid on Desktop) --}}
            <div id="produk" data-stagger class="mt-9 grid grid-cols-2 gap-3 sm:mt-14 sm:gap-4 lg:grid-cols-4">
                @foreach ($products as $product)
                    @php
                        $theme = $productThemes[$product['slug']] ?? 'from-blue-500/20 to-teal-500/10 ring-white/20';
                    @endphp
                    <a href="{{ route('products.show', $product['slug']) }}"
                       data-tilt-card
                       data-spotlight
                       class="group flex flex-col justify-between rounded-2xl bg-gradient-to-br {{ $theme }} p-3.5 text-left ring-1 backdrop-blur-sm transition duration-300 hover:ring-white/45 will-change-transform sm:p-5">
                        <div>
                            <div class="flex h-24 items-center justify-center rounded-xl bg-white/95 p-2.5 sm:h-36 sm:p-3">
                                <img src="{{ asset($product['image']) }}" alt="{{ $product['title'] }}" width="234" height="300"
                                     @if($loop->first) fetchpriority="high" @endif
                                     class="max-h-full w-auto object-contain transition duration-300 group-hover:scale-105">
                            </div>
                            <h2 class="mt-3 text-sm font-bold text-white group-hover:text-amber-300 transition sm:mt-4 sm:text-lg">{{ $product['title'] }}</h2>
                            <p class="mt-1 line-clamp-2 text-[11px] leading-relaxed text-white/80 sm:mt-1.5 sm:line-clamp-none sm:text-xs">{{ $product['summary'] }}</p>
                        </div>
                        <span class="mt-3 inline-block text-[11px] font-semibold text-emerald-300 underline underline-offset-4 group-hover:text-white sm:mt-4 sm:text-xs">
                            Lihat {{ $product['title'] }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Marquee Credentials & Real Muhammadiyah Partners --}}
    <section aria-label="Legalitas dan mitra Amal Usaha Muhammadiyah" class="marquee-wrap overflow-hidden border-b border-rule bg-white py-4">
        <div class="marquee-track items-center gap-8 text-xs font-semibold text-slate-700">
            @for ($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                <div class="flex items-center gap-8 pr-8" @if($loopCopy === 1) aria-hidden="true" @endif>
                    <span class="text-blue-700">Berizin &amp; Diawasi OJK</span>
                    <span class="text-slate-300">&bull;</span>
                    <span class="text-emerald-700">Dijamin LPS s.d. Rp2 Miliar</span>
                    <span class="text-slate-300">&bull;</span>
                    <span>Badan Usaha Milik Muhammadiyah</span>
                    <span class="text-slate-300">&bull;</span>
                    <span>Mitra UMPO Ponorogo</span>
                    <span class="text-slate-300">&bull;</span>
                    <span>Mitra RSU Muhammadiyah Ponorogo</span>
                    <span class="text-slate-300">&bull;</span>
                    <span>Mitra RSU Aisyiyah Ponorogo</span>
                    <span class="text-slate-300">&bull;</span>
                    <span>Mitra SuryaMart Ponorogo</span>
                    <span class="text-slate-300">&bull;</span>
                </div>
            @endfor
        </div>
    </section>

    {{-- Open Values Strip (No Heavy Box Grid) --}}
    <section class="bg-surface-warm py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-stagger class="grid grid-cols-2 gap-6 sm:gap-10 lg:grid-cols-4">
                @foreach ($values as $item)
                    @php
                        $iconClass = $valueColors[$item['title']] ?? 'bg-blue-600 text-white';
                    @endphp
                    <div class="flex flex-col items-start">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl {{ $iconClass }} shadow-soft" aria-hidden="true">
                            @switch($item['icon'])
                                @case('paper-plane')
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4 20-7z"/></svg>
                                    @break
                                @case('tag')
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2H2v10l9.3 9.3a1 1 0 0 0 1.4 0l8.6-8.6a1 1 0 0 0 0-1.4L12 2z"/><path d="M7 7h.01"/></svg>
                                    @break
                                @case('leaf')
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                                    @break
                                @default
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                            @endswitch
                        </span>
                        <h2 class="mt-4 text-xl font-bold text-brand-navy">{{ $item['title'] }}</h2>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Wide Promo Showcase + OJK/LPS Seal --}}
    <section data-reveal class="bg-terracotta-surface py-16 text-white lg:py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Promo &amp; Program Terkini</h2>
                    <p class="mt-1.5 text-sm text-white/80">Informasi layanan terbaru Bank Mitra Syariah Ponorogo.</p>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <span data-carousel-counter class="tabular-nums font-semibold text-amber-300">1 / {{ count($banners) }}</span>
                    <button type="button" data-carousel-pause aria-pressed="false"
                            class="rounded-full bg-white/15 px-3.5 py-1.5 font-medium text-white hover:bg-white/25 transition">
                        Jeda
                    </button>
                </div>
            </div>

            <div data-carousel-region class="relative mt-6 overflow-hidden rounded-2xl bg-white shadow-hero">
                <div class="relative aspect-[1220/432] w-full">
                    @foreach ($banners as $index => $banner)
                        <div data-carousel-slide aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
                             class="absolute inset-0 transition-opacity duration-500 ease-brand {{ $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' }}">
                            <img src="{{ asset($banner['image']) }}"
                                 alt="{{ $banner['alt'] }}"
                                 width="1220" height="432"
                                 class="h-full w-full object-cover">
                        </div>
                    @endforeach
                </div>

                <button type="button" data-carousel-prev aria-label="Banner sebelumnya"
                        class="absolute left-2 top-1/2 z-20 -translate-y-1/2 flex h-8 w-8 items-center justify-center rounded-full bg-brand-navy/80 text-white hover:bg-brand-navy transition sm:left-3 sm:h-10 sm:w-10">
                    <svg class="h-4 w-4 sm:h-5 sm:w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <button type="button" data-carousel-next aria-label="Banner berikutnya"
                        class="absolute right-2 top-1/2 z-20 -translate-y-1/2 flex h-8 w-8 items-center justify-center rounded-full bg-brand-navy/80 text-white hover:bg-brand-navy transition sm:right-3 sm:h-10 sm:w-10">
                    <svg class="h-4 w-4 sm:h-5 sm:w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m9 18 6-6-6-6"/></svg>
                </button>

                <div class="h-1.5 w-full bg-slate-200">
                    <div data-carousel-progress class="h-full w-0 bg-gradient-to-r from-amber-400 via-emerald-500 to-blue-600"></div>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-lps-putih.png') }}" alt="Lembaga Penjamin Simpanan" width="1030" height="275" class="h-8 w-auto object-contain">
                    <p class="text-xs text-white/85">Terdaftar &amp; diawasi OJK · Penjaminan LPS hingga Rp2 miliar</p>
                </div>
                <div class="flex items-center gap-1.5">
                    @foreach ($banners as $index => $banner)
                        <button type="button" data-carousel-dot aria-label="Tampilkan banner {{ $index + 1 }}"
                                class="h-2 rounded-full transition-all ease-brand {{ $index === 0 ? 'w-7 bg-brand-gold' : 'w-2 bg-white/35' }}"></button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Editorial Photo-First Berita & Video --}}
    <section id="berita" class="bg-white py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-3xl font-bold tracking-tight text-brand-navy">Berita &amp; Video</h2>
                    <p class="mt-1 text-sm text-slate-600">Kabar kegiatan dan dokumentasi video resmi Bank Mitra Syariah Ponorogo.</p>
                </div>
                <div class="flex items-center gap-5 text-sm">
                    <a href="{{ route('gallery') }}" class="font-medium text-teal-700 underline underline-offset-4 hover:text-brand-navy">Galeri Foto</a>
                    <a href="{{ route('news.index') }}" class="font-semibold text-blue-700 underline underline-offset-4 hover:text-brand-navy">Arsip Berita</a>
                </div>
            </div>

            @php
                $featuredNews = $news[0] ?? null;
                $otherNews = array_slice($news, 1);
            @endphp

            @if ($featuredNews)
                <div data-reveal class="mt-10 grid gap-8 lg:grid-cols-12 lg:items-center">
                    <a href="{{ route('news.show', $featuredNews['slug']) }}" class="group block overflow-hidden rounded-2xl bg-surface lg:col-span-7">
                        <img src="{{ asset($featuredNews['image']) }}" alt="{{ $featuredNews['title'] }}" width="495" height="400"
                             class="aspect-[16/9] w-full object-cover transition duration-500 ease-brand group-hover:scale-[1.03]">
                    </a>
                    <div class="lg:col-span-5">
                        <time class="text-xs font-medium tabular-nums text-slate-500">{{ $featuredNews['date'] }}</time>
                        <h3 class="mt-2 text-2xl font-bold leading-snug text-brand-navy">
                            <a href="{{ route('news.show', $featuredNews['slug']) }}" class="hover:text-blue-700 transition">
                                {{ $featuredNews['title'] }}
                            </a>
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $featuredNews['excerpt'] }}</p>
                        <a href="{{ route('news.show', $featuredNews['slug']) }}"
                           class="mt-5 inline-flex h-10 items-center rounded-full bg-brand-navy px-5 text-xs font-semibold text-white hover:bg-blue-700 transition">
                            Baca selengkapnya
                        </a>
                    </div>
                </div>

                @if (count($otherNews) > 0)
                    <div data-stagger class="mt-8 grid gap-4 sm:mt-10 md:grid-cols-3 md:gap-6">
                        @foreach ($otherNews as $item)
                            <article data-spring-hover class="group flex items-center gap-3.5 rounded-2xl bg-surface-warm p-3 md:block md:bg-transparent md:p-0">
                                <a href="{{ route('news.show', $item['slug']) }}" class="block h-20 w-24 shrink-0 overflow-hidden rounded-xl bg-surface md:h-auto md:w-full md:rounded-2xl">
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" width="495" height="400"
                                         class="h-full w-full object-cover transition duration-300 group-hover:scale-105 md:aspect-[5/4]">
                                </a>
                                <div class="min-w-0 flex-1 md:mt-3">
                                    <time class="block text-[11px] font-medium tabular-nums text-slate-500 sm:text-xs">{{ $item['date'] }}</time>
                                    <h3 class="mt-1 line-clamp-2 text-sm font-bold leading-snug text-brand-navy group-hover:text-blue-700 transition sm:text-base">
                                        <a href="{{ route('news.show', $item['slug']) }}">{{ $item['title'] }}</a>
                                    </h3>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="mt-8 rounded-2xl bg-surface p-8 text-sm text-slate-600">
                    Belum ada berita yang ditayangkan saat ini.
                </div>
            @endif

            {{-- Videos --}}
            <div data-stagger class="mt-12 grid gap-6 md:grid-cols-2">
                @foreach ($videos as $video)
                    <div class="group overflow-hidden rounded-2xl bg-surface-warm shadow-soft transition duration-300 ease-brand hover:-translate-y-1">
                        <button type="button"
                                data-youtube-id="{{ $video['id'] }}"
                                data-youtube-start="{{ $video['start'] }}"
                                data-youtube-title="{{ $video['title'] }}"
                                aria-label="Putar video: {{ $video['title'] }}"
                                class="relative block aspect-video w-full overflow-hidden bg-brand-navy">
                            <img src="{{ asset('images/videos/' . $video['id'] . '.jpg') }}"
                                 alt="{{ $video['title'] }}"
                                 width="480" height="360"
                                 class="h-full w-full object-cover transition duration-500 ease-brand group-hover:scale-105">
                            <span class="absolute left-1/2 top-1/2 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-brand-navy shadow-lg transition ease-brand group-hover:scale-110">
                                <svg class="ml-0.5 h-6 w-6" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                        </button>
                        <div class="flex items-center justify-between gap-3 px-5 py-4">
                            <p class="text-sm font-bold text-brand-navy">{{ $video['title'] }}</p>
                            <span class="shrink-0 text-xs font-medium text-slate-500">Putar</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Pre-Footer Callout --}}
    <section class="bg-surface-warm py-14">
        <div class="mx-auto max-w-5xl px-4 text-center sm:px-6 lg:px-8">
            <h2 class="text-balance text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">
                Siap bertransaksi sesuai syariat bersama kami?
            </h2>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">
                Kunjungi kantor pusat kami di Ponorogo atau hubungi tim layanan nasabah melalui pesan dan WhatsApp.
            </p>
            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('contact') }}"
                   class="inline-flex h-11 items-center rounded-full bg-brand-navy px-6 text-sm font-semibold text-white hover:bg-blue-700 transition">
                    Kirim Pesan
                </a>
                <a href="https://wa.me/{{ config('site.whatsapp_number') }}?text={{ rawurlencode("Assalamu'alaikum Bank Mitra Syariah, saya ingin berkonsultasi mengenai layanan.") }}"
                   target="_blank" rel="noopener"
                   class="inline-flex h-11 items-center rounded-full bg-emerald-600 px-6 text-sm font-semibold text-white hover:bg-emerald-700 transition">
                    Chat WhatsApp
                </a>
            </div>
        </div>
    </section>
@endsection
