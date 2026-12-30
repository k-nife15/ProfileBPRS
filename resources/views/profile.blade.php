@extends('layouts.app')

@section('title', 'Profil Perusahaan | Bank Mitra Syariah Ponorogo')
@section('description', 'Profil PT BPRS Mitra Mentari Sejahtera (Bank Mitra Syariah Ponorogo), Badan Usaha Milik Muhammadiyah yang berizin dan diawasi OJK serta peserta penjaminan LPS.')

@php
    $valueStyles = [
        'Mudah' => ['icon' => 'bg-blue-600 text-white', 'bar' => 'from-blue-500 to-sky-400'],
        'Murah' => ['icon' => 'bg-amber-500 text-white', 'bar' => 'from-amber-500 to-yellow-400'],
        'Berkah' => ['icon' => 'bg-emerald-600 text-white', 'bar' => 'from-emerald-600 to-green-400'],
        'Amanah' => ['icon' => 'bg-teal-600 text-white', 'bar' => 'from-teal-500 to-cyan-400'],
    ];

    $shareBarColors = [
        'from-blue-600 to-sky-400',
        'from-emerald-600 to-teal-400',
        'from-amber-500 to-yellow-400',
        'from-indigo-600 to-blue-400',
    ];

    $profileHub = [
        [
            'title' => 'Visi & Misi',
            'desc' => 'Arah strategis dan komitmen layanan perbankan syariah bagi umat.',
            'route' => 'profile.vision',
            'pill' => 'bg-blue-50 text-blue-700 ring-blue-200/80 group-hover:bg-blue-600 group-hover:text-white',
        ],
        [
            'title' => 'Penghargaan',
            'desc' => 'Rekam jejak apresiasi kinerja dan tata kelola BPRS terbaik.',
            'route' => 'profile.awards',
            'pill' => 'bg-amber-50 text-amber-800 ring-amber-200/80 group-hover:bg-amber-600 group-hover:text-white',
        ],
        [
            'title' => 'Struktur Organisasi',
            'desc' => 'Susunan pengurus, dewan pengawas syariah, dan jajaran manajemen.',
            'route' => 'profile.structure',
            'pill' => 'bg-emerald-50 text-emerald-700 ring-emerald-200/80 group-hover:bg-emerald-600 group-hover:text-white',
        ],
        [
            'title' => 'Laporan Keuangan',
            'desc' => 'Transparansi publikasi laporan keuangan berkala resmi.',
            'route' => 'profile.reports',
            'pill' => 'bg-teal-50 text-teal-700 ring-teal-200/80 group-hover:bg-teal-600 group-hover:text-white',
        ],
        [
            'title' => 'Program Internship',
            'desc' => 'Kesempatan magang dan pengembangan talenta perbankan syariah.',
            'route' => 'profile.internship',
            'pill' => 'bg-indigo-50 text-indigo-700 ring-indigo-200/80 group-hover:bg-indigo-600 group-hover:text-white',
        ],
    ];
@endphp

@section('content')
    {{-- Full-Bleed Hero Behind Floating Pill Header --}}
    <section class="relative -mt-[56px] overflow-hidden bg-syariah-motif pt-20 pb-10 text-white md:-mt-[76px] md:pt-32 md:pb-14 lg:pt-36 lg:pb-16">
        <svg class="pointer-events-none absolute -right-16 top-12 h-[360px] w-[360px] opacity-25 motion-float" aria-hidden="true" viewBox="0 0 240 240" fill="none">
            <rect x="45" y="45" width="150" height="150" rx="8" stroke="#4ade80" stroke-width="1.2" class="svg-draw"/>
            <rect x="45" y="45" width="150" height="150" rx="8" transform="rotate(45 120 120)" stroke="#f59e0b" stroke-width="1.2" class="svg-draw-delay"/>
        </svg>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs text-white/75">
                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                <span class="mx-2">/</span>
                <span class="font-medium text-white">Profil</span>
            </nav>

            <span class="inline-flex items-center rounded-full bg-emerald-400/20 px-3.5 py-1 text-xs font-semibold text-emerald-200 ring-1 ring-emerald-300/30">
                Badan Usaha Milik Muhammadiyah
            </span>
            <h1 class="mt-3 text-balance text-3xl font-bold tracking-[-0.025em] sm:text-5xl">{{ $profile['headline'] }}</h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
                {{ $profile['subtitle'] }}
            </p>

            {{-- Quick Links to Profile Sub-Pages --}}
            <div class="mt-7 flex flex-wrap gap-2">
                @foreach ($profileHub as $sub)
                    <a href="{{ route($sub['route']) }}"
                       class="inline-flex h-10 items-center rounded-full bg-white/12 px-4 text-xs font-semibold text-white ring-1 ring-white/15 hover:bg-white hover:text-brand-navy transition">
                        {{ $sub['title'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Corporate Bento: Tentang, Kepemilikan Saham & OJK/LPS --}}
    <section class="bg-white py-14 lg:py-18">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-stretch gap-6 lg:grid-cols-12">
                {{-- Left: Narrative Bento Card (7 cols) --}}
                <div data-reveal class="flex flex-col justify-between rounded-3xl bg-surface-warm p-7 ring-1 ring-slate-200/70 sm:p-9 lg:col-span-7">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Identitas Perusahaan</span>
                        <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">Tentang Bank Mitra Syariah</h2>
                        <div class="mt-5 space-y-4">
                            @foreach ($profile['overview'] as $paragraph)
                                <p class="text-sm leading-relaxed text-slate-700 sm:text-base">{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-8 grid gap-3 border-t border-slate-200/80 pt-6 sm:grid-cols-3">
                        <div class="rounded-2xl bg-white p-4 shadow-soft">
                            <p class="text-xs font-semibold text-slate-500">Kepemilikan</p>
                            <p class="mt-1 text-base font-bold text-brand-navy">100% Muhammadiyah</p>
                        </div>
                        <div class="rounded-2xl bg-white p-4 shadow-soft">
                            <p class="text-xs font-semibold text-slate-500">Regulator</p>
                            <p class="mt-1 text-base font-bold text-emerald-700">Berizin &amp; Diawasi OJK</p>
                        </div>
                        <div class="rounded-2xl bg-white p-4 shadow-soft">
                            <p class="text-xs font-semibold text-slate-500">Penjaminan</p>
                            <p class="mt-1 text-base font-bold text-blue-700">Peserta LPS</p>
                        </div>
                    </div>
                </div>

                {{-- Right: Ownership Visual Bars & OJK/LPS Card (5 cols) --}}
                <div data-stagger class="flex flex-col gap-5 lg:col-span-5">
                    <div data-spotlight class="flex-1 rounded-3xl bg-white p-7 shadow-soft ring-1 ring-slate-200/80">
                        <span class="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-700">Struktur Modal</span>
                        <h3 class="mt-1 text-lg font-bold text-brand-navy">Komposisi Kepemilikan Saham</h3>
                        <p class="mt-1 text-xs text-slate-600">Sesuai Pedoman PP Muhammadiyah No. 04/PED/I.0/B/2017.</p>

                        <dl class="mt-5 space-y-4">
                            @foreach ($profile['ownership'] as $row)
                                @php
                                    $pct = (float) str_replace([',', '%', ' '], ['.', '', ''], $row['share']);
                                    $pctWidth = max(4, min(100, $pct));
                                    $barColor = $shareBarColors[$loop->index % count($shareBarColors)];
                                @endphp
                                <div>
                                    <div class="flex items-center justify-between gap-3 text-sm">
                                        <dt class="font-medium text-slate-700">{{ $row['label'] }}</dt>
                                        <dd class="font-bold tabular-nums text-brand-navy">{{ $row['share'] }}</dd>
                                    </div>
                                    <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full bg-gradient-to-r {{ $barColor }}" style="width: {{ $pctWidth }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </dl>
                    </div>

                    <div data-tilt-card class="rounded-3xl bg-terracotta-surface p-6 text-white shadow-hero will-change-transform">
                        <img src="{{ asset('images/logo-lps-putih.png') }}" alt="Lembaga Penjamin Simpanan" width="1030" height="275" class="h-10 w-auto object-contain">
                        <p class="mt-3 text-sm leading-relaxed text-white/90">
                            Terdaftar dan diawasi oleh <strong class="text-white">OJK</strong> serta merupakan peserta penjaminan <strong class="text-white">LPS</strong> dengan batas maksimum Rp2 miliar per nasabah per bank.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Connected Legalitas Timeline --}}
    <section id="legalitas" class="scroll-mt-28 bg-surface-warm py-14 lg:py-18">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                <div class="max-w-2xl">
                    <span class="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-700">Jejak Pendirian</span>
                    <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">Perjalanan &amp; Legalitas Pendirian</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Tahapan perizinan resmi hingga operasional perdana PT BPRS Mitra Mentari Sejahtera di Ponorogo.
                    </p>
                </div>
                <span class="self-start rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-brand-navy ring-1 ring-slate-200/80 shadow-soft sm:self-auto">
                    {{ count($profile['milestones']) }} Tonggak Sejarah
                </span>
            </div>

            <div class="relative mt-10">
                <div class="pointer-events-none absolute left-0 right-0 top-5 hidden h-0.5 bg-gradient-to-r from-blue-200 via-emerald-300 to-teal-200 lg:block" aria-hidden="true"></div>
                <ol data-stagger class="relative grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($profile['milestones'] as $item)
                        <li data-spotlight data-spring-hover class="flex flex-col rounded-2xl bg-white p-6 shadow-soft ring-1 ring-slate-200/70">
                            <div class="flex items-center justify-between gap-3">
                                <span class="relative z-10 inline-flex h-10 w-10 items-center justify-center rounded-full bg-brand-navy text-xs font-bold text-white shadow-soft">
                                    {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <time class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/70">
                                    {{ $item['date'] }}
                                </time>
                            </div>
                            <h3 class="mt-4 text-base font-bold text-brand-navy">{{ $item['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['description'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- Sinergi Amal Usaha Muhammadiyah --}}
    <section id="sinergi" class="scroll-mt-28 bg-white py-14 lg:py-18">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div data-reveal class="lg:col-span-5">
                    <span class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Ekosistem Persyarikatan</span>
                    <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">Sinergi Amal Usaha Muhammadiyah</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                        Dalam menjalankan peran sebagai lembaga intermediasi syariah, Bank Mitra Syariah menjalin kerja sama erat dengan berbagai Amal Usaha Muhammadiyah dan ekosistem persyarikatan di Ponorogo.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('products.index') }}"
                           class="btn-shimmer inline-flex h-11 items-center rounded-full bg-gradient-to-r from-blue-600 to-emerald-600 px-6 text-sm font-semibold text-white shadow-soft">
                            Lihat Produk Kami
                        </a>
                        <a href="{{ route('contact') }}"
                           class="inline-flex h-11 items-center rounded-full bg-surface px-5 text-sm font-semibold text-brand-navy hover:bg-slate-200/80 transition">
                            Hubungi Kami
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <ul data-stagger class="grid gap-3 sm:grid-cols-2">
                        @foreach ($profile['partners'] as $partner)
                            <li data-spotlight class="flex items-start gap-3 rounded-2xl bg-surface-warm px-4 py-3.5 text-sm font-medium text-brand-navy ring-1 ring-slate-200/60">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white" aria-hidden="true">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m5 12 5 5L20 7"/></svg>
                                </span>
                                <span>{{ $partner }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Nilai Layanan Bento --}}
    <section class="bg-surface-warm py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8" data-reveal>
                <span class="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-700">Budaya Kerja</span>
                <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">Nilai Layanan</h2>
            </div>

            <div data-stagger class="grid grid-cols-2 gap-3.5 sm:gap-5 lg:grid-cols-4">
                @foreach ($values as $item)
                    @php
                        $vs = $valueStyles[$item['title']] ?? ['icon' => 'bg-blue-600 text-white', 'bar' => 'from-blue-500 to-sky-400'];
                    @endphp
                    <div data-spotlight data-spring-hover class="overflow-hidden rounded-2xl bg-white p-6 shadow-soft ring-1 ring-slate-200/70">
                        <div class="mb-4 h-1 w-12 rounded-full bg-gradient-to-r {{ $vs['bar'] }}"></div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl {{ $vs['icon'] }} shadow-soft" aria-hidden="true">
                            @switch($item['icon'])
                                @case('paper-plane')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4 20-7z"/></svg>
                                    @break
                                @case('tag')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2H2v10l9.3 9.3a1 1 0 0 0 1.4 0l8.6-8.6a1 1 0 0 0 0-1.4L12 2z"/><path d="M7 7h.01"/></svg>
                                    @break
                                @case('leaf')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
                                    @break
                                @default
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                            @endswitch
                        </span>
                        <h3 class="mt-4 text-lg font-bold text-brand-navy">{{ $item['title'] }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $item['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Hub 5 Sub-Halaman Profil --}}
    <section class="bg-white py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                <div>
                    <span class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Direktori Profil</span>
                    <h2 class="mt-1.5 text-2xl font-bold tracking-tight text-brand-navy">Informasi Perusahaan Lainnya</h2>
                </div>
            </div>

            <div data-stagger class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3">
                @foreach ($profileHub as $sub)
                    <a href="{{ route($sub['route']) }}"
                       data-spotlight data-spring-hover
                       class="group flex flex-col justify-between rounded-2xl bg-surface-warm p-6 ring-1 ring-slate-200/70 transition hover:bg-white hover:shadow-soft">
                        <div>
                            <h3 class="text-base font-bold text-brand-navy group-hover:text-blue-700 transition">{{ $sub['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $sub['desc'] }}</p>
                        </div>
                        <div class="mt-5">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold ring-1 transition {{ $sub['pill'] }}">
                                Selengkapnya
                                <span class="transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true">&rarr;</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
