@extends('layouts.app')

@section('title', 'Berita & Video | Bank Mitra Syariah Ponorogo')
@section('description', 'Kumpulan berita kegiatan, kolaborasi amal usaha Muhammadiyah, dan dokumentasi video resmi Bank Mitra Syariah Ponorogo.')

@php
    $getNewsMeta = function (array $item): array {
        $haystack = mb_strtolower(($item['title'] ?? '') . ' ' . ($item['excerpt'] ?? ''));

        if (str_contains($haystack, 'muhammadiyah') || str_contains($haystack, 'aisyiyah') || str_contains($haystack, 'sinergi') || str_contains($haystack, 'kerjasama')) {
            $topic = ['label' => 'Sinergi', 'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-200/70'];
        } elseif (str_contains($haystack, 'edukasi') || str_contains($haystack, 'literasi') || str_contains($haystack, 'sosialisasi')) {
            $topic = ['label' => 'Edukasi', 'class' => 'bg-amber-50 text-amber-800 ring-amber-200/70'];
        } elseif (str_contains($haystack, 'layanan') || str_contains($haystack, 'tabungan') || str_contains($haystack, 'pembiayaan')) {
            $topic = ['label' => 'Layanan', 'class' => 'bg-teal-50 text-teal-700 ring-teal-200/70'];
        } else {
            $topic = ['label' => 'Kegiatan', 'class' => 'bg-blue-50 text-blue-700 ring-blue-200/70'];
        }

        $bodyText = is_array($item['content'] ?? null)
            ? implode(' ', $item['content'])
            : ($item['excerpt'] ?? '');
        $wordCount = str_word_count(strip_tags($bodyText));
        $readMinutes = max(1, (int) ceil($wordCount / 160));

        return [
            'topic' => $topic,
            'readTime' => $readMinutes . ' mnt baca',
        ];
    };
@endphp

@section('content')
    {{-- Full-Bleed Hero Behind Floating Pill Header --}}
    <section class="relative -mt-[76px] overflow-hidden bg-syariah-motif pt-24 pb-10 text-white sm:pt-32 sm:pb-14 lg:pt-36 lg:pb-16">
        <svg class="pointer-events-none absolute -right-16 top-12 h-[360px] w-[360px] opacity-25 motion-float" aria-hidden="true" viewBox="0 0 240 240" fill="none">
            <rect x="45" y="45" width="150" height="150" rx="8" stroke="#4ade80" stroke-width="1.2" class="svg-draw"/>
            <rect x="45" y="45" width="150" height="150" rx="8" transform="rotate(45 120 120)" stroke="#f59e0b" stroke-width="1.2" class="svg-draw-delay"/>
        </svg>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs text-white/75">
                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                <span class="mx-2">/</span>
                <span class="font-medium text-white">Berita &amp; Video</span>
            </nav>

            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <span class="inline-flex items-center rounded-full bg-emerald-400/20 px-3.5 py-1 text-xs font-semibold text-emerald-200 ring-1 ring-emerald-300/30">
                        Publikasi Resmi
                    </span>
                    <h1 class="mt-3 text-balance text-3xl font-bold tracking-[-0.025em] sm:text-5xl">Berita &amp; Video</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
                        Kabar kegiatan, sinergi amal usaha Muhammadiyah, serta dokumentasi video resmi PT BPRS Mitra Mentari Sejahtera Ponorogo.
                    </p>
                </div>

                <div class="flex gap-2 text-xs font-semibold text-white/85">
                    <span class="rounded-full bg-white/10 px-3.5 py-1.5 ring-1 ring-white/15">{{ count($news) }} Artikel</span>
                    <span class="rounded-full bg-white/10 px-3.5 py-1.5 ring-1 ring-white/15">{{ count($videos) }} Video</span>
                </div>
            </div>

            {{-- Interactive Filter & Search Bar --}}
            <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter tampilan berita dan video">
                    <button type="button" data-news-filter="all" aria-pressed="true"
                            class="inline-flex h-10 items-center rounded-full bg-white px-4 text-xs font-semibold text-brand-navy transition">
                        Semua
                    </button>
                    <button type="button" data-news-filter="articles" aria-pressed="false"
                            class="inline-flex h-10 items-center rounded-full bg-white/12 px-4 text-xs font-semibold text-white ring-1 ring-white/15 hover:bg-white/20 transition">
                        Berita ({{ count($news) }})
                    </button>
                    <button type="button" data-news-filter="videos" aria-pressed="false"
                            class="inline-flex h-10 items-center rounded-full bg-white/12 px-4 text-xs font-semibold text-white ring-1 ring-white/15 hover:bg-white/20 transition">
                        Video ({{ count($videos) }})
                    </button>
                </div>

                <div class="w-full sm:max-w-xs">
                    <label for="news-search-input" class="sr-only">Cari judul berita</label>
                    <input id="news-search-input" type="search" placeholder="Cari judul berita..."
                           class="h-10 w-full rounded-full border border-white/20 bg-white/10 px-4 text-xs text-white placeholder:text-white/65 focus:border-white focus:bg-white/15 focus:outline-none">
                </div>
            </div>
        </div>
    </section>

    @php
        $featured = $news[0] ?? null;
        $featuredMeta = $featured ? $getNewsMeta($featured) : null;
        $sideArticles = array_slice($news, 1, 3);
        $moreArticles = array_slice($news, 4);
    @endphp

    {{-- Editorial Magazine Bento --}}
    <section id="news-articles-section" class="bg-surface-warm py-14 lg:py-18">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if ($featured)
                <div class="grid items-stretch gap-6 lg:grid-cols-12">
                    {{-- Left: Full-Bleed Overlay Featured Headline Card (7 cols) --}}
                    <article data-news-item data-news-title="{{ $featured['title'] }}"
                             data-spotlight
                             class="group relative flex min-h-[360px] min-w-0 flex-col justify-between overflow-hidden rounded-3xl bg-brand-navy text-white shadow-soft-lg ring-1 ring-slate-900/10 sm:min-h-[430px] lg:col-span-7 lg:min-h-[500px]">
                        <img src="{{ asset($featured['image']) }}" alt="{{ $featured['title'] }}" width="495" height="400"
                             fetchpriority="high"
                             class="absolute inset-0 h-full w-full object-cover transition duration-700 ease-brand group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-navy via-brand-navy/80 to-brand-navy/15"></div>

                        <div class="relative z-10 flex flex-wrap items-center justify-between gap-2 p-6 sm:p-8">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-emerald-500 px-3 py-1 text-[11px] font-semibold text-white shadow-sm">
                                    Sorotan Utama
                                </span>
                                <span class="rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold text-white backdrop-blur-md ring-1 ring-white/20">
                                    {{ $featuredMeta['topic']['label'] }}
                                </span>
                            </div>
                            <span class="rounded-full bg-black/35 px-3 py-1 text-[11px] font-medium text-white/90 backdrop-blur-md">
                                {{ $featuredMeta['readTime'] }}
                            </span>
                        </div>

                        <div class="relative z-10 mt-auto p-6 sm:p-8">
                            <time class="text-xs font-medium tabular-nums text-emerald-300">{{ $featured['date'] }}</time>
                            <h2 class="mt-2 text-2xl font-bold leading-snug tracking-tight text-white sm:text-3xl">
                                <a href="{{ route('news.show', $featured['slug']) }}" class="hover:text-emerald-200 transition">
                                    {{ $featured['title'] }}
                                </a>
                            </h2>
                            <p class="mt-3 line-clamp-2 max-w-2xl text-sm leading-relaxed text-white/85 sm:text-base">{{ $featured['excerpt'] }}</p>
                            <div class="mt-6">
                                <a href="{{ route('news.show', $featured['slug']) }}"
                                   class="btn-shimmer inline-flex h-11 items-center gap-2 rounded-full bg-gradient-to-r from-blue-500 to-emerald-500 px-6 text-sm font-semibold text-white shadow-hero">
                                    Baca Artikel
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </article>

                    {{-- Right: Stacked Latest News Bento (5 cols, Swipeable on Mobile) --}}
                    @if (count($sideArticles) > 0)
                        <div class="flex min-w-0 flex-col gap-3 lg:col-span-5" data-stagger>
                            <div class="flex items-center justify-between px-1">
                                <span class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Kabar Terbaru</span>
                                <span class="text-xs font-medium text-slate-500">{{ count($sideArticles) }} Sorotan</span>
                            </div>

                            <div class="no-scrollbar -mx-4 flex snap-x snap-mandatory gap-3 overflow-x-auto px-4 pb-2 lg:mx-0 lg:flex-col lg:gap-4 lg:overflow-visible lg:px-0 lg:pb-0">
                                @foreach ($sideArticles as $item)
                                    @php $meta = $getNewsMeta($item); @endphp
                                    <article data-news-item data-news-title="{{ $item['title'] }}"
                                             data-spotlight data-spring-hover
                                             class="group flex w-[82vw] max-w-[330px] shrink-0 snap-center items-center gap-3.5 rounded-2xl bg-white p-4 shadow-soft ring-1 ring-slate-200/70 transition duration-300 hover:ring-blue-200 hover:shadow-soft-lg lg:w-auto lg:max-w-none lg:flex-1 lg:gap-4">
                                    <a href="{{ route('news.show', $item['slug']) }}" class="h-20 w-20 shrink-0 overflow-hidden rounded-xl bg-surface sm:h-28 sm:w-32">
                                        <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" width="495" height="400"
                                             class="h-full w-full object-cover transition duration-500 ease-brand group-hover:scale-105">
                                    </a>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded-full px-2.5 py-0.5 text-[10px] font-semibold ring-1 {{ $meta['topic']['class'] }}">
                                                {{ $meta['topic']['label'] }}
                                            </span>
                                            <time class="text-[11px] font-medium tabular-nums text-slate-500">{{ $item['date'] }}</time>
                                            <span class="text-[11px] text-slate-400">&bull; {{ $meta['readTime'] }}</span>
                                        </div>
                                        <h3 class="mt-1.5 line-clamp-2 text-base font-bold leading-snug tracking-tight text-brand-navy group-hover:text-blue-700 transition">
                                            <a href="{{ route('news.show', $item['slug']) }}">{{ $item['title'] }}</a>
                                        </h3>
                                        <div class="mt-2.5">
                                            <a href="{{ route('news.show', $item['slug']) }}"
                                               class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-3 py-1 text-[11px] font-semibold text-blue-700 ring-1 ring-blue-200/70 transition group-hover:bg-blue-600 group-hover:text-white group-hover:ring-blue-600">
                                                Baca Artikel
                                                <span class="transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true">&rarr;</span>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Additional Articles Grid (if more than 4 articles exist) --}}
            @if (count($moreArticles) > 0)
                <div id="daftar-artikel" data-stagger class="mt-8 grid gap-6 md:grid-cols-3">
                    @foreach ($moreArticles as $item)
                        @php $meta = $getNewsMeta($item); @endphp
                        <article data-news-item data-news-title="{{ $item['title'] }}"
                                 data-spotlight data-spring-hover
                                 class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-soft ring-1 ring-slate-200/70 transition hover:shadow-soft-lg">
                            <a href="{{ route('news.show', $item['slug']) }}" class="relative block overflow-hidden bg-surface">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" width="495" height="400"
                                     class="aspect-[5/4] w-full object-cover transition duration-500 ease-brand group-hover:scale-[1.04]">
                                <span class="absolute left-3 top-3 rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-semibold text-brand-navy backdrop-blur-sm">
                                    {{ $meta['topic']['label'] }}
                                </span>
                            </a>
                            <div class="flex flex-1 flex-col p-6">
                                <div class="flex items-center gap-2 text-xs text-slate-500">
                                    <time class="font-medium tabular-nums">{{ $item['date'] }}</time>
                                    <span>&bull;</span>
                                    <span>{{ $meta['readTime'] }}</span>
                                </div>
                                <h3 class="mt-2 line-clamp-3 text-lg font-bold leading-snug tracking-tight text-brand-navy group-hover:text-blue-700 transition">
                                    <a href="{{ route('news.show', $item['slug']) }}">{{ $item['title'] }}</a>
                                </h3>
                                <p class="mt-2 flex-1 line-clamp-3 text-sm leading-relaxed text-slate-600">{{ $item['excerpt'] }}</p>
                                <div class="mt-5">
                                    <a href="{{ route('news.show', $item['slug']) }}"
                                       class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3.5 py-1.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80 transition group-hover:bg-emerald-600 group-hover:text-white group-hover:ring-emerald-600">
                                        Baca Artikel
                                        <span class="transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @elseif (!$featured)
                <div class="rounded-2xl bg-white p-8 text-center text-sm text-slate-600 shadow-soft">
                    Belum ada artikel berita yang diterbitkan saat ini.
                </div>
            @endif

            <div id="news-empty-search" class="mt-8 hidden rounded-2xl bg-white p-8 text-center text-sm text-slate-600 shadow-soft">
                Tidak ada berita yang cocok dengan kata kunci pencarian Anda.
            </div>
        </div>
    </section>

    {{-- Cinema Video Strip --}}
    <section id="video" class="scroll-mt-28 bg-brand-navy py-14 text-white lg:py-18">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end" data-reveal>
                <div>
                    <span class="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-300">Galeri Audio Visual</span>
                    <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-white sm:text-3xl">Dokumentasi Video</h2>
                    <p class="mt-1.5 text-sm text-white/75">Video profil dan animasi layanan Bank Mitra Syariah Ponorogo.</p>
                </div>
                <a href="https://www.youtube.com/channel/UCxfFlqnN_yNzjfC36jb86mQ" target="_blank" rel="noopener"
                   class="inline-flex h-10 items-center gap-2 self-start rounded-full bg-white/12 px-5 text-xs font-semibold text-white ring-1 ring-white/20 hover:bg-white/20 transition sm:self-auto">
                    Kanal YouTube Resmi
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div data-stagger class="mt-8 grid gap-6 md:grid-cols-2">
                @foreach ($videos as $video)
                    <div data-spring-hover class="group overflow-hidden rounded-3xl bg-white/6 ring-1 ring-white/12 backdrop-blur-sm transition hover:bg-white/10">
                        <button type="button"
                                data-youtube-id="{{ $video['id'] }}"
                                data-youtube-start="{{ $video['start'] }}"
                                data-youtube-title="{{ $video['title'] }}"
                                aria-label="Putar video: {{ $video['title'] }}"
                                class="relative block aspect-video w-full overflow-hidden bg-slate-900">
                            <img src="{{ asset('images/videos/' . $video['id'] . '.jpg') }}"
                                 alt="{{ $video['title'] }}"
                                 width="480" height="360"
                                 class="h-full w-full object-cover transition duration-500 ease-brand group-hover:scale-105">
                            <span class="absolute inset-0 bg-gradient-to-t from-brand-navy/70 via-transparent to-transparent"></span>
                            <span class="absolute bottom-3 left-4 rounded-full bg-black/45 px-3 py-1 text-[10px] font-semibold uppercase tracking-wider text-white/90 backdrop-blur-md">
                                Video Resmi
                            </span>
                            <span class="absolute left-1/2 top-1/2 flex h-16 w-16 -translate-x-1/2 -translate-y-1/2 items-center justify-center">
                                <span class="absolute inset-0 rounded-full bg-white/30 transition duration-300 group-hover:animate-ping"></span>
                                <span class="relative flex h-14 w-14 items-center justify-center rounded-full bg-white text-brand-navy shadow-lg transition ease-brand group-hover:scale-110">
                                    <svg class="ml-0.5 h-6 w-6" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                                </span>
                            </span>
                        </button>
                        <div class="flex items-center justify-between gap-3 px-6 py-4">
                            <p class="text-sm font-bold text-white sm:text-base">{{ $video['title'] }}</p>
                            <span class="shrink-0 rounded-full bg-emerald-400/20 px-3 py-1 text-[11px] font-semibold text-emerald-200 ring-1 ring-emerald-300/30">
                                Putar Video
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
