@extends('layouts.app')

@section('title', $article['title'] . ' | Bank Mitra Syariah Ponorogo')
@section('description', $article['excerpt'])

@section('content')
    {{-- Full-Bleed Hero Behind Floating Pill Header --}}
    <section class="relative -mt-[56px] overflow-hidden bg-syariah-motif pt-20 pb-10 text-white md:-mt-[76px] md:pt-32 md:pb-14 lg:pt-36 lg:pb-16">
        <svg class="pointer-events-none absolute -right-16 top-12 h-[320px] w-[320px] opacity-20 motion-float" aria-hidden="true" viewBox="0 0 240 240" fill="none">
            <rect x="45" y="45" width="150" height="150" rx="8" stroke="#4ade80" stroke-width="1.2" class="svg-draw"/>
            <circle cx="120" cy="120" r="90" stroke="#60a5fa" stroke-width="1" class="svg-draw-delay"/>
        </svg>

        <div class="relative mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-5 text-xs text-white/75">
                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                <span class="mx-2">/</span>
                <a href="{{ route('news.index') }}" class="hover:text-white transition">Berita</a>
                <span class="mx-2">/</span>
                <span class="text-white">Artikel</span>
            </nav>
            <time class="block text-sm font-medium tabular-nums text-emerald-300">{{ $article['date'] }}</time>
            <h1 class="mt-2 text-balance text-2xl font-bold leading-snug tracking-[-0.02em] sm:text-4xl">
                {{ $article['title'] }}
            </h1>
        </div>
    </section>

    {{-- Article Body --}}
    <article class="bg-white py-12 lg:py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div data-tilt-card class="overflow-hidden rounded-2xl bg-surface shadow-hero will-change-transform">
                <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}" width="495" height="400"
                     fetchpriority="high"
                     class="aspect-[16/9] w-full object-cover">
            </div>

            <div class="mx-auto mt-10 max-w-[68ch] space-y-5 text-base leading-relaxed text-slate-700">
                @foreach ($article['paragraphs'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="mx-auto mt-12 flex max-w-[68ch] flex-wrap items-center justify-between gap-4 border-t border-slate-200 pt-6">
                <a href="{{ route('news.index') }}"
                   class="inline-flex h-10 items-center rounded-full bg-surface px-5 text-sm font-semibold text-brand-navy hover:bg-slate-200/80 transition">
                    Kembali ke Berita
                </a>
                <a href="https://wa.me/{{ config('site.whatsapp_number') }}?text={{ rawurlencode("Assalamu'alaikum Bank Mitra Syariah, saya membaca berita: {$article['title']}") }}"
                   target="_blank" rel="noopener"
                   class="btn-shimmer inline-flex h-10 items-center rounded-full bg-gradient-to-r from-blue-600 to-emerald-600 px-5 text-sm font-semibold text-white shadow-soft">
                    Hubungi Humas / CS
                </a>
            </div>
        </div>
    </article>

    {{-- Other News --}}
    @if (count($otherNews) > 0)
        <section class="bg-surface-warm py-14 lg:py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold tracking-tight text-brand-navy">Berita Lainnya</h2>
                <div data-stagger class="mt-8 grid gap-6 md:grid-cols-3">
                    @foreach ($otherNews as $item)
                        <article data-spotlight data-spring-hover class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-soft">
                            <a href="{{ route('news.show', $item['slug']) }}" class="block overflow-hidden bg-surface">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" width="495" height="400"
                                     class="aspect-[5/4] w-full object-cover transition duration-300 group-hover:scale-105">
                            </a>
                            <div class="flex flex-1 flex-col p-5">
                                <time class="text-xs font-medium tabular-nums text-slate-500">{{ $item['date'] }}</time>
                                <h3 class="mt-1.5 line-clamp-2 text-base font-bold leading-snug text-brand-navy group-hover:text-blue-700 transition">
                                    <a href="{{ route('news.show', $item['slug']) }}">{{ $item['title'] }}</a>
                                </h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
