@extends('layouts.app')

@section('title', 'Produk & Layanan | Bank Mitra Syariah Ponorogo')
@section('description', 'Katalog lengkap produk Bank Mitra Syariah Ponorogo: Tabungan, Deposito iB Mudharabah, Pembiayaan, dan Gadai Syariah Mitra iB.')

@php
    $productColors = [
        'tabungan' => [
            'bar' => 'from-blue-500 to-sky-400',
            'tint' => 'from-blue-50/90 via-white to-sky-50/40',
            'badge' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/70',
            'pill' => 'bg-white text-blue-700 ring-1 ring-blue-200 hover:bg-blue-600 hover:text-white hover:ring-blue-600',
            'btn' => 'bg-blue-600 hover:bg-blue-700',
            'span' => 'lg:col-span-7',
        ],
        'deposito-ib-mudharabah' => [
            'bar' => 'from-teal-500 to-cyan-400',
            'tint' => 'from-teal-50/90 via-white to-cyan-50/40',
            'badge' => 'bg-teal-50 text-teal-700 ring-1 ring-teal-200/70',
            'pill' => 'bg-white text-teal-700 ring-1 ring-teal-200 hover:bg-teal-600 hover:text-white hover:ring-teal-600',
            'btn' => 'bg-teal-600 hover:bg-teal-700',
            'span' => 'lg:col-span-5',
        ],
        'gadai-syariah' => [
            'bar' => 'from-amber-500 to-yellow-400',
            'tint' => 'from-amber-50/90 via-white to-yellow-50/40',
            'badge' => 'bg-amber-50 text-amber-800 ring-1 ring-amber-200/70',
            'pill' => 'bg-white text-amber-800 ring-1 ring-amber-200 hover:bg-amber-600 hover:text-white hover:ring-amber-600',
            'btn' => 'bg-amber-600 hover:bg-amber-700',
            'span' => 'lg:col-span-5',
        ],
        'pembiayaan' => [
            'bar' => 'from-emerald-600 to-green-400',
            'tint' => 'from-emerald-50/90 via-white to-green-50/40',
            'badge' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/70',
            'pill' => 'bg-white text-emerald-700 ring-1 ring-emerald-200 hover:bg-emerald-600 hover:text-white hover:ring-emerald-600',
            'btn' => 'bg-emerald-600 hover:bg-emerald-700',
            'span' => 'lg:col-span-7',
        ],
    ];

    $bentoOrder = ['tabungan', 'deposito-ib-mudharabah', 'gadai-syariah', 'pembiayaan'];
    $orderedCategories = [];
    foreach ($bentoOrder as $slug) {
        if (isset($products[$slug])) {
            $orderedCategories[$slug] = $products[$slug];
        }
    }
    foreach ($products as $slug => $product) {
        if (!isset($orderedCategories[$slug])) {
            $orderedCategories[$slug] = $product;
        }
    }

    $tabunganCount = count(array_filter($subProducts, fn (array $s) => $s['parent_category'] === 'tabungan'));
    $pembiayaanCount = count(array_filter($subProducts, fn (array $s) => $s['parent_category'] === 'pembiayaan'));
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
                <span class="font-medium text-white">Produk</span>
            </nav>

            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <h1 class="text-balance text-3xl font-bold tracking-[-0.025em] sm:text-5xl">Produk &amp; Layanan Syariah</h1>
                    <p class="mt-3 text-sm leading-relaxed text-white/80 sm:text-base">
                        Solusi simpanan, deposito bagi hasil, pembiayaan produktif maupun konsumtif, serta gadai syariah untuk masyarakat dan pelaku usaha di Ponorogo.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    @foreach ($orderedCategories as $cat)
                        <a href="#{{ $cat['slug'] }}"
                           class="inline-flex h-10 items-center rounded-full bg-white/12 px-4 text-xs font-semibold text-white ring-1 ring-white/15 hover:bg-white/20 transition">
                            {{ $cat['title'] }}
                        </a>
                    @endforeach
                    <a href="#katalog-subproduk"
                       class="inline-flex h-10 items-center rounded-full bg-white px-4 text-xs font-semibold text-brand-navy shadow-soft hover:bg-slate-100 transition">
                        {{ count($subProducts) }} Sub-Produk Lengkap
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Bento Showcase: 4 Main Categories --}}
    <section id="bento-kategori" class="bg-white py-14 lg:py-18">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                <div>
                    <span class="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-700">Lini Layanan Utama</span>
                    <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">4 Pilar Produk Syariah</h2>
                </div>
                <p class="max-w-md text-sm text-slate-600">
                    Pilih kategori utama di bawah ini atau jelajahi seluruh {{ count($subProducts) }} sub-produk secara langsung.
                </p>
            </div>

            <div data-stagger class="no-scrollbar -mx-4 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-3 sm:mx-0 sm:grid sm:gap-5 sm:overflow-visible sm:px-0 sm:pb-0 lg:grid-cols-12">
                @foreach ($orderedCategories as $product)
                    @php
                        $pc = $productColors[$product['slug']] ?? [
                            'bar' => 'from-blue-500 to-teal-400',
                            'tint' => 'from-slate-50 via-white to-slate-50',
                            'badge' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/70',
                            'pill' => 'bg-white text-blue-700 ring-1 ring-blue-200 hover:bg-blue-600 hover:text-white',
                            'btn' => 'bg-brand-navy hover:bg-blue-700',
                            'span' => 'lg:col-span-6',
                        ];
                        $isWide = $pc['span'] === 'lg:col-span-7';
                        $productWaUrl = 'https://wa.me/' . config('site.whatsapp_number') . '?text=' . rawurlencode("Assalamu'alaikum Bank Mitra Syariah, saya berminat dengan produk {$product['title']}.");
                    @endphp

                    <article id="{{ $product['slug'] }}"
                             data-spotlight
                             data-spring-hover
                             class="{{ $pc['span'] }} group relative flex w-[84vw] max-w-[340px] shrink-0 snap-center scroll-mt-24 flex-col justify-between overflow-hidden rounded-3xl bg-gradient-to-br {{ $pc['tint'] }} p-6 ring-1 ring-slate-200/80 shadow-soft transition duration-300 hover:shadow-soft-lg sm:w-auto sm:max-w-none sm:p-8">
                        <div>
                            <div class="mb-5 flex items-center justify-between gap-4">
                                <div class="h-1.5 w-16 rounded-full bg-gradient-to-r {{ $pc['bar'] }}"></div>
                                <span class="rounded-full px-3 py-1 text-[11px] font-semibold {{ $pc['badge'] }}">
                                    {{ !empty($product['subproducts']) && count($product['subproducts']) > 1 ? count($product['subproducts']) . ' Varian Produk' : 'Layanan Unggulan' }}
                                </span>
                            </div>

                            <div class="grid items-center gap-6 {{ $isWide ? 'sm:grid-cols-12' : '' }}">
                                <div class="{{ $isWide ? 'sm:col-span-8' : '' }}">
                                    <h3 class="text-2xl font-bold tracking-tight text-brand-navy sm:text-[26px]">{{ $product['title'] }}</h3>
                                    <p class="mt-2.5 text-sm leading-relaxed text-slate-600">{{ $product['overview'] }}</p>

                                    @if (!empty($product['subproducts']) && count($product['subproducts']) > 1)
                                        <div class="mt-5 flex flex-wrap gap-2">
                                            @foreach ($product['subproducts'] as $sub)
                                                @if (!empty($sub['slug']))
                                                    <a href="{{ route('products.show', $sub['slug']) }}"
                                                       class="rounded-full px-3 py-1.5 text-xs font-semibold transition {{ $pc['pill'] }}">
                                                        {{ $sub['name'] }}
                                                    </a>
                                                @else
                                                    <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $pc['badge'] }}">
                                                        {{ $sub['name'] }}
                                                    </span>
                                                @endif
                                            @endforeach
                                        </div>
                                    @elseif (!empty($product['tenors']))
                                        <div class="mt-5 flex flex-wrap items-center gap-2">
                                            <span class="text-xs font-medium text-slate-500">Tenor:</span>
                                            @foreach ($product['tenors'] as $tenor)
                                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $pc['badge'] }}">{{ $tenor }}</span>
                                            @endforeach
                                        </div>
                                    @elseif (!empty($product['benefits']))
                                        <p class="mt-4 text-xs font-medium text-slate-500">
                                            ✓ {{ $product['benefits'][0] }}
                                        </p>
                                    @endif
                                </div>

                                <div class="flex justify-center {{ $isWide ? 'sm:col-span-4' : 'mt-2' }}">
                                    <img src="{{ asset($product['image']) }}" alt="{{ $product['title'] }}" width="234" height="300"
                                         class="{{ $isWide ? 'max-h-44' : 'max-h-36' }} w-auto rounded-2xl object-contain shadow-soft transition duration-300 group-hover:scale-105">
                                </div>
                            </div>
                        </div>

                        <div class="mt-7 flex flex-wrap items-center gap-3 border-t border-slate-200/70 pt-5">
                            <a href="{{ route('products.show', $product['slug']) }}"
                               class="inline-flex h-10 items-center rounded-full {{ $pc['btn'] }} px-5 text-xs font-semibold text-white transition ease-brand sm:text-sm">
                                Pelajari {{ $product['title'] }}
                            </a>
                            <a href="{{ $productWaUrl }}" target="_blank" rel="noopener"
                               class="inline-flex h-10 items-center rounded-full bg-white px-4 text-xs font-semibold text-brand-navy ring-1 ring-slate-200 hover:bg-slate-50 transition ease-brand sm:text-sm">
                                Konsultasi WA
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Interactive 8 Sub-Products Catalog --}}
    <section id="katalog-subproduk" class="scroll-mt-24 bg-surface-warm py-14 lg:py-18">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between" data-reveal>
                <div>
                    <span class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Katalog Sub-Produk</span>
                    <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">Semua Pilihan Tabungan &amp; Pembiayaan</h2>
                    <p class="mt-2 max-w-xl text-sm text-slate-600">
                        Saring berdasarkan kebutuhan Anda untuk melihat ringkasan fitur, persyaratan, dan detail akad masing-masing produk.
                    </p>
                </div>

                {{-- Light-Theme Interactive Filter Pills --}}
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter sub-produk">
                    <button type="button" data-product-filter="all" data-filter-theme="light" aria-pressed="true"
                            class="inline-flex h-10 items-center rounded-full bg-brand-navy px-4 text-xs font-semibold text-white shadow-soft transition">
                        Semua ({{ count($subProducts) }})
                    </button>
                    <button type="button" data-product-filter="tabungan" data-filter-theme="light" aria-pressed="false"
                            class="inline-flex h-10 items-center rounded-full bg-white px-4 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 hover:text-brand-navy transition">
                        Tabungan ({{ $tabunganCount }})
                    </button>
                    <button type="button" data-product-filter="pembiayaan" data-filter-theme="light" aria-pressed="false"
                            class="inline-flex h-10 items-center rounded-full bg-white px-4 text-xs font-semibold text-slate-600 ring-1 ring-slate-200 hover:text-brand-navy transition">
                        Pembiayaan ({{ $pembiayaanCount }})
                    </button>
                </div>
            </div>

            <div data-stagger class="grid gap-5 md:grid-cols-2">
                @foreach ($subProducts as $sub)
                    @php
                        $isTabungan = $sub['parent_category'] === 'tabungan';
                        $accentBar = $isTabungan ? 'from-blue-500 to-sky-400' : 'from-emerald-600 to-green-400';
                        $catBadge = $isTabungan ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700';
                        $catLabel = $isTabungan ? 'Tabungan' : 'Pembiayaan';
                        $ctaBtn = $isTabungan ? 'bg-blue-600 hover:bg-blue-700' : 'bg-emerald-600 hover:bg-emerald-700';
                        $highlights = !empty($sub['features'])
                            ? array_slice($sub['features'], 0, 3)
                            : array_slice($sub['benefits'] ?? [], 0, 3);
                        $subWaUrl = 'https://wa.me/' . config('site.whatsapp_number') . '?text=' . rawurlencode("Assalamu'alaikum Bank Mitra Syariah, saya ingin bertanya tentang {$sub['title']}.");
                    @endphp

                    <article data-product-card="{{ $sub['parent_category'] }}"
                             data-spotlight
                             class="flex flex-col justify-between rounded-2xl bg-white p-6 shadow-soft ring-1 ring-slate-200/70 transition duration-300 hover:shadow-soft-lg sm:p-7">
                        <div>
                            <div class="mb-4 flex items-center justify-between gap-3">
                                <div class="h-1 w-12 rounded-full bg-gradient-to-r {{ $accentBar }}"></div>
                                <span class="rounded-full px-3 py-1 text-[11px] font-semibold {{ $catBadge }}">
                                    {{ $catLabel }}
                                </span>
                            </div>

                            <h3 class="text-xl font-bold tracking-tight text-brand-navy">{{ $sub['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $sub['summary'] }}</p>

                            @if (!empty($highlights))
                                <ul class="mt-4 space-y-2 border-t border-slate-100 pt-4 text-xs leading-relaxed text-slate-600 sm:text-sm">
                                    @foreach ($highlights as $point)
                                        <li class="flex items-start gap-2">
                                            <span class="mt-0.5 font-bold {{ $isTabungan ? 'text-blue-600' : 'text-emerald-600' }}">•</span>
                                            <span>{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="mt-6 flex flex-wrap items-center gap-3 pt-2">
                            <a href="{{ route('products.show', $sub['slug']) }}"
                               class="inline-flex h-10 items-center rounded-full {{ $ctaBtn }} px-5 text-xs font-semibold text-white transition ease-brand">
                                Lihat Detail
                            </a>
                            <a href="{{ $subWaUrl }}" target="_blank" rel="noopener"
                               class="inline-flex h-10 items-center rounded-full bg-surface px-4 text-xs font-semibold text-brand-navy hover:bg-slate-200/80 transition ease-brand">
                                Tanya via WA
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Open Pre-Footer Callout --}}
    <section class="bg-white py-14">
        <div class="mx-auto max-w-5xl px-4 text-center sm:px-6 lg:px-8">
            <h2 class="text-balance text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">
                Butuh bantuan memilih produk yang tepat?
            </h2>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-slate-600 sm:text-base">
                Hubungi tim Bank Mitra Syariah Ponorogo untuk penjelasan akad, persyaratan dokumen, serta informasi bagi hasil atau angsuran.
            </p>
            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                <a href="https://wa.me/{{ config('site.whatsapp_number') }}?text={{ rawurlencode("Assalamu'alaikum Bank Mitra Syariah, saya ingin berkonsultasi mengenai produk yang sesuai.") }}"
                   target="_blank" rel="noopener"
                   class="btn-shimmer inline-flex h-11 items-center rounded-full bg-gradient-to-r from-blue-600 to-emerald-600 px-6 text-sm font-semibold text-white shadow-soft">
                    Hubungi via WhatsApp
                </a>
                <a href="{{ route('contact') }}"
                   class="inline-flex h-11 items-center rounded-full bg-surface px-6 text-sm font-semibold text-brand-navy hover:bg-slate-200/80 transition ease-brand">
                    Lokasi Kantor
                </a>
            </div>
        </div>
    </section>
@endsection
