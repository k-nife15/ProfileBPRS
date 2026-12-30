@extends('layouts.app')

@section('title', $product['title'] . ' | Bank Mitra Syariah Ponorogo')
@section('description', $product['overview'])

@php
    $slug = $product['slug'];
    if (str_starts_with($slug, 'tabungan')) {
        $theme = [
            'label' => 'Simpanan Syariah',
            'bar' => 'from-blue-500 to-sky-400',
            'badge' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/70',
            'heroBadge' => 'bg-blue-400/20 text-sky-200 ring-1 ring-sky-300/30',
            'num' => 'bg-blue-50 text-blue-700',
            'btn' => 'from-blue-600 to-sky-500',
            'hoverText' => 'group-hover:text-blue-700',
            'pillCta' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/80 group-hover:bg-blue-600 group-hover:text-white group-hover:ring-blue-600',
        ];
    } elseif (str_starts_with($slug, 'deposito')) {
        $theme = [
            'label' => 'Investasi Bagi Hasil',
            'bar' => 'from-teal-500 to-cyan-400',
            'badge' => 'bg-teal-50 text-teal-700 ring-1 ring-teal-200/70',
            'heroBadge' => 'bg-teal-400/20 text-teal-200 ring-1 ring-teal-300/30',
            'num' => 'bg-teal-50 text-teal-700',
            'btn' => 'from-teal-600 to-cyan-500',
            'hoverText' => 'group-hover:text-teal-700',
            'pillCta' => 'bg-teal-50 text-teal-700 ring-1 ring-teal-200/80 group-hover:bg-teal-600 group-hover:text-white group-hover:ring-teal-600',
        ];
    } elseif (str_starts_with($slug, 'gadai')) {
        $theme = [
            'label' => 'Gadai Syariah',
            'bar' => 'from-amber-500 to-yellow-400',
            'badge' => 'bg-amber-50 text-amber-800 ring-1 ring-amber-200/70',
            'heroBadge' => 'bg-amber-400/20 text-amber-200 ring-1 ring-amber-300/30',
            'num' => 'bg-amber-50 text-amber-800',
            'btn' => 'from-amber-600 to-orange-500',
            'hoverText' => 'group-hover:text-amber-700',
            'pillCta' => 'bg-amber-50 text-amber-800 ring-1 ring-amber-200/80 group-hover:bg-amber-600 group-hover:text-white group-hover:ring-amber-600',
        ];
    } else {
        $theme = [
            'label' => 'Pembiayaan Syariah',
            'bar' => 'from-emerald-600 to-green-400',
            'badge' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/70',
            'heroBadge' => 'bg-emerald-400/20 text-emerald-200 ring-1 ring-emerald-300/30',
            'num' => 'bg-emerald-50 text-emerald-700',
            'btn' => 'from-emerald-600 to-green-500',
            'hoverText' => 'group-hover:text-emerald-700',
            'pillCta' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/80 group-hover:bg-emerald-600 group-hover:text-white group-hover:ring-emerald-600',
        ];
    }

    $productWaUrl = 'https://wa.me/' . config('site.whatsapp_number') . '?text=' . rawurlencode("Assalamu'alaikum Bank Mitra Syariah, saya berminat mengajukan produk {$product['title']}.");
@endphp

@section('content')
    {{-- Full-Bleed Hero Behind Floating Pill Header --}}
    <section class="relative -mt-[56px] overflow-hidden bg-syariah-motif pt-20 pb-10 text-white md:-mt-[76px] md:pt-32 md:pb-14 lg:pt-36 lg:pb-16">
        <svg class="pointer-events-none absolute -right-16 top-12 h-[360px] w-[360px] opacity-25 motion-float" aria-hidden="true" viewBox="0 0 240 240" fill="none">
            <rect x="45" y="45" width="150" height="150" rx="8" stroke="#4ade80" stroke-width="1.2" class="svg-draw"/>
            <rect x="45" y="45" width="150" height="150" rx="8" transform="rotate(45 120 120)" stroke="#f59e0b" stroke-width="1.2" class="svg-draw-delay"/>
        </svg>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-5 text-xs text-white/75">
                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                <span class="mx-2">/</span>
                <a href="{{ route('products.index') }}" class="hover:text-white transition">Produk</a>
                <span class="mx-2">/</span>
                <span class="font-medium text-white">{{ $product['title'] }}</span>
            </nav>

            <div class="max-w-3xl">
                <span class="inline-flex items-center rounded-full px-3.5 py-1 text-xs font-semibold {{ $theme['heroBadge'] }}">
                    {{ $theme['label'] }}
                </span>
                <h1 class="mt-4 text-balance text-3xl font-bold tracking-[-0.025em] sm:text-5xl">{{ $product['title'] }}</h1>
                <p class="mt-2.5 text-lg font-medium text-emerald-300">{{ $product['headline'] }}</p>
                <p class="mt-4 text-sm leading-relaxed text-white/80 sm:text-base">{{ $product['overview'] }}</p>

                <div class="mt-7 flex flex-wrap gap-2.5">
                    @if (!empty($product['subproducts']) || !empty($product['features']) || !empty($product['tenors']))
                        <a href="#fitur-program"
                           class="inline-flex h-10 items-center rounded-full bg-white/12 px-4 text-xs font-semibold text-white ring-1 ring-white/15 hover:bg-white/20 transition">
                            {{ !empty($product['subproducts']) ? 'Pilihan Program' : (!empty($product['tenors']) ? 'Pilihan Tenor' : 'Fitur & Biaya') }}
                        </a>
                    @endif
                    <a href="#manfaat"
                       class="inline-flex h-10 items-center rounded-full bg-white/12 px-4 text-xs font-semibold text-white ring-1 ring-white/15 hover:bg-white/20 transition">
                        Manfaat &amp; Keunggulan
                    </a>
                    <a href="#persyaratan"
                       class="inline-flex h-10 items-center rounded-full bg-white/12 px-4 text-xs font-semibold text-white ring-1 ring-white/15 hover:bg-white/20 transition">
                        Persyaratan
                    </a>
                    <a href="{{ route('products.index') }}"
                       class="inline-flex h-10 items-center rounded-full bg-white px-4 text-xs font-semibold text-brand-navy shadow-soft hover:bg-slate-100 transition">
                        Semua Produk
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Split Sticky Action Card + Bento Detail --}}
    <section class="bg-surface-warm py-14 lg:py-18">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-start gap-8 lg:grid-cols-12">
                {{-- Left Column: Structured Bento Details (8 cols) --}}
                <div class="space-y-6 lg:col-span-8">
                    {{-- Sub-programs, Features, or Tenors --}}
                    @if (!empty($product['subproducts']))
                        <div id="fitur-program" class="scroll-mt-24 rounded-3xl bg-white p-6 shadow-soft ring-1 ring-slate-200/70 sm:p-8" data-reveal>
                            <div class="mb-6 flex items-center justify-between gap-4">
                                <div>
                                    <span class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Varian Layanan</span>
                                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-brand-navy">Pilihan Program {{ $product['title'] }}</h2>
                                </div>
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $theme['badge'] }}">
                                    {{ count($product['subproducts']) }} Program
                                </span>
                            </div>

                            <div data-stagger class="grid gap-4 sm:grid-cols-2">
                                @foreach ($product['subproducts'] as $sub)
                                    @if (!empty($sub['slug']))
                                        <a href="{{ route('products.show', $sub['slug']) }}"
                                           data-spotlight
                                           data-spring-hover
                                           class="group flex flex-col justify-between rounded-2xl bg-surface-warm p-5 ring-1 ring-slate-200/60 transition hover:bg-white hover:shadow-soft">
                                            <div>
                                                <span class="mb-3 inline-flex h-7 w-7 items-center justify-center rounded-lg text-xs font-bold {{ $theme['num'] }}">
                                                    {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                                </span>
                                                <h3 class="text-base font-bold text-brand-navy {{ $theme['hoverText'] }} transition">{{ $sub['name'] }}</h3>
                                                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $sub['description'] }}</p>
                                            </div>
                                            <div class="mt-5">
                                                <span class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $theme['pillCta'] }}">
                                                    Selengkapnya
                                                    <span class="transition-transform duration-200 group-hover:translate-x-0.5">&rarr;</span>
                                                </span>
                                            </div>
                                        </a>
                                    @else
                                        <div data-spotlight class="rounded-2xl bg-surface-warm p-5 ring-1 ring-slate-200/60">
                                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg text-xs font-bold {{ $theme['num'] }}">
                                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                            </span>
                                            <h3 class="mt-3 text-base font-bold text-brand-navy">{{ $sub['name'] }}</h3>
                                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $sub['description'] }}</p>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @elseif (!empty($product['features']))
                        <div id="fitur-program" class="scroll-mt-24 rounded-3xl bg-white p-6 shadow-soft ring-1 ring-slate-200/70 sm:p-8" data-reveal>
                            <div class="mb-6 flex items-center justify-between gap-4">
                                <div>
                                    <span class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Ketentuan Produk</span>
                                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-brand-navy">Fitur &amp; Biaya</h2>
                                </div>
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $theme['badge'] }}">
                                    {{ count($product['features']) }} Poin
                                </span>
                            </div>

                            <div data-stagger class="grid gap-3.5 sm:grid-cols-2">
                                @foreach ($product['features'] as $feature)
                                    <div data-spotlight class="flex items-start gap-3.5 rounded-2xl bg-surface-warm p-4 ring-1 ring-slate-200/60">
                                        <span class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-xs font-bold {{ $theme['num'] }}">
                                            {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <p class="text-sm font-medium leading-relaxed text-brand-navy">{{ $feature }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif (!empty($product['tenors']))
                        <div id="fitur-program" class="scroll-mt-24 rounded-3xl bg-white p-6 shadow-soft ring-1 ring-slate-200/70 sm:p-8" data-reveal>
                            <div class="mb-6 flex items-center justify-between gap-4">
                                <div>
                                    <span class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Fleksibilitas Investasi</span>
                                    <h2 class="mt-1 text-2xl font-bold tracking-tight text-brand-navy">Pilihan Jangka Waktu (Tenor)</h2>
                                </div>
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $theme['badge'] }}">
                                    Akad Mudharabah
                                </span>
                            </div>

                            <div data-stagger class="grid gap-3.5 sm:grid-cols-4">
                                @foreach ($product['tenors'] as $tenor)
                                    <div data-spotlight class="rounded-2xl bg-surface-warm p-4 text-center ring-1 ring-slate-200/60">
                                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tenor</span>
                                        <p class="mt-1 text-lg font-bold text-brand-navy">{{ $tenor }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Manfaat & Keunggulan --}}
                    <div id="manfaat" class="scroll-mt-24 rounded-3xl bg-white p-6 shadow-soft ring-1 ring-slate-200/70 sm:p-8" data-reveal>
                        <span class="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-700">Nilai Tambah</span>
                        <h2 class="mt-1 text-2xl font-bold tracking-tight text-brand-navy">Manfaat &amp; Keunggulan</h2>

                        <div data-stagger class="mt-6 grid gap-3.5 sm:grid-cols-2">
                            @foreach ($product['benefits'] as $benefit)
                                <div class="flex items-start gap-3 rounded-2xl bg-surface-warm p-4 ring-1 ring-slate-200/50">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white" aria-hidden="true">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m5 12 5 5L20 7"/></svg>
                                    </span>
                                    <span class="text-sm leading-relaxed text-slate-700">{{ $benefit }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Persyaratan Umum --}}
                    <div id="persyaratan" class="scroll-mt-24 rounded-3xl bg-white p-6 shadow-soft ring-1 ring-slate-200/70 sm:p-8" data-reveal>
                        <span class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Dokumen &amp; Ketentuan</span>
                        <h2 class="mt-1 text-2xl font-bold tracking-tight text-brand-navy">Persyaratan Umum</h2>

                        <ul class="mt-6 space-y-3 text-sm leading-relaxed text-slate-700">
                            @foreach ($product['requirements'] as $req)
                                <li class="flex items-start gap-3.5 rounded-2xl bg-surface-warm p-4 ring-1 ring-slate-200/50">
                                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-600 text-[11px] font-bold text-white">
                                        {{ $loop->iteration }}
                                    </span>
                                    <span>{{ $req }}</span>
                                </li>
                            @endforeach
                        </ul>

                        @if (!empty($product['note']))
                            <p class="mt-6 rounded-2xl bg-blue-50/70 px-4 py-3.5 text-xs leading-relaxed text-slate-700 ring-1 ring-blue-200/60">
                                <strong class="font-semibold text-brand-navy">Catatan:</strong> {{ $product['note'] }}
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Right Column: Sticky Summary & Action Card (4 cols, shown first on mobile) --}}
                <aside class="order-first lg:order-none lg:sticky lg:top-24 lg:col-span-4">
                    <div data-spotlight class="overflow-hidden rounded-3xl bg-white shadow-soft-lg ring-1 ring-slate-200/80">
                        <div class="h-1.5 w-full bg-gradient-to-r {{ $theme['bar'] }}"></div>

                        <div class="p-6 sm:p-7">
                            <div data-tilt-card class="flex aspect-[4/3] items-center justify-center rounded-2xl bg-surface p-5 will-change-transform">
                                <img src="{{ asset($product['image']) }}" alt="{{ $product['title'] }}" width="234" height="300"
                                     fetchpriority="high"
                                     class="max-h-52 w-auto rounded-xl object-contain shadow-soft">
                            </div>

                            <div class="mt-5">
                                <span class="inline-flex rounded-full px-3 py-1 text-[11px] font-semibold {{ $theme['badge'] }}">
                                    {{ $theme['label'] }}
                                </span>
                                <h3 class="mt-2.5 text-xl font-bold tracking-tight text-brand-navy">{{ $product['title'] }}</h3>
                                <p class="mt-2 text-xs leading-relaxed text-slate-600 sm:text-sm">{{ $product['summary'] }}</p>
                            </div>

                            <div class="mt-6 space-y-2.5">
                                <a href="{{ $productWaUrl }}" target="_blank" rel="noopener"
                                   class="btn-shimmer inline-flex h-11 w-full items-center justify-center rounded-full bg-gradient-to-r {{ $theme['btn'] }} px-6 text-sm font-semibold text-white shadow-soft">
                                    Ajukan via WhatsApp
                                </a>
                                <a href="{{ route('contact') }}"
                                   class="inline-flex h-11 w-full items-center justify-center rounded-full bg-surface px-5 text-sm font-semibold text-brand-navy hover:bg-slate-200/80 transition ease-brand">
                                    Lokasi Kantor &amp; Layanan
                                </a>
                            </div>

                            <p class="mt-5 border-t border-slate-100 pt-4 text-center text-[11px] font-medium text-slate-500">
                                Dikelola sesuai prinsip syariah &bull; Berizin &amp; diawasi OJK
                            </p>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- Other Product Categories --}}
    <section class="bg-white py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <h2 class="text-2xl font-bold tracking-tight text-brand-navy">Produk Lainnya</h2>
                <a href="{{ route('products.index') }}" class="text-xs font-semibold text-blue-700 hover:underline">
                    Lihat seluruh katalog &rarr;
                </a>
            </div>
            <div data-stagger class="mt-6 grid gap-5 sm:grid-cols-3">
                @foreach ($otherProducts as $other)
                    <a href="{{ route('products.show', $other['slug']) }}"
                       data-spring-hover
                       class="group flex items-center gap-4 rounded-2xl bg-surface-warm p-4 ring-1 ring-slate-200/60 transition hover:bg-white hover:shadow-soft">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl bg-white p-2 shadow-soft">
                            <img src="{{ asset($other['image']) }}" alt="{{ $other['title'] }}" width="234" height="300" class="max-h-full w-auto object-contain">
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-base font-bold text-brand-navy group-hover:text-blue-700 transition">{{ $other['title'] }}</h3>
                            <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-600">{{ $other['summary'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
