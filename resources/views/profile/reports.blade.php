@extends('layouts.app')

@section('title', 'Laporan Keuangan | Bank Mitra Syariah Ponorogo')
@section('description', 'Laporan publikasi keuangan triwulanan resmi PT BPRS Mitra Mentari Sejahtera (Bank Mitra Syariah Ponorogo).')

@php
    $yearThemes = [
        ['bar' => 'from-blue-500 to-sky-400', 'badge' => 'bg-blue-50 text-blue-700 ring-blue-200/70', 'pill' => 'bg-blue-50 text-blue-700 group-hover:bg-blue-600 group-hover:text-white'],
        ['bar' => 'from-emerald-600 to-green-400', 'badge' => 'bg-emerald-50 text-emerald-700 ring-emerald-200/70', 'pill' => 'bg-emerald-50 text-emerald-700 group-hover:bg-emerald-600 group-hover:text-white'],
        ['bar' => 'from-teal-500 to-cyan-400', 'badge' => 'bg-teal-50 text-teal-700 ring-teal-200/70', 'pill' => 'bg-teal-50 text-teal-700 group-hover:bg-teal-600 group-hover:text-white'],
        ['bar' => 'from-amber-500 to-yellow-400', 'badge' => 'bg-amber-50 text-amber-800 ring-amber-200/70', 'pill' => 'bg-amber-50 text-amber-800 group-hover:bg-amber-600 group-hover:text-white'],
    ];
@endphp

@section('content')
    <section class="relative -mt-[56px] overflow-hidden bg-syariah-motif pt-20 pb-10 text-white md:-mt-[76px] md:pt-32 md:pb-14 lg:pt-36 lg:pb-16">
        <svg class="pointer-events-none absolute -right-16 top-12 h-[360px] w-[360px] opacity-25 motion-float" aria-hidden="true" viewBox="0 0 240 240" fill="none">
            <rect x="45" y="45" width="150" height="150" rx="8" stroke="#4ade80" stroke-width="1.2" class="svg-draw"/>
            <rect x="45" y="45" width="150" height="150" rx="8" transform="rotate(45 120 120)" stroke="#f59e0b" stroke-width="1.2" class="svg-draw-delay"/>
        </svg>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs text-white/75">
                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                <span class="mx-2">/</span>
                <a href="{{ route('profile') }}" class="hover:text-white transition">Profil</a>
                <span class="mx-2">/</span>
                <span class="font-medium text-white">Laporan Keuangan</span>
            </nav>
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <span class="inline-flex items-center rounded-full bg-teal-400/20 px-3.5 py-1 text-xs font-semibold text-teal-200 ring-1 ring-teal-300/30">
                        Transparansi Publikasi
                    </span>
                    <h1 class="mt-3 text-balance text-3xl font-bold tracking-[-0.025em] sm:text-5xl">Laporan Keuangan</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
                        Transparansi laporan publikasi triwulanan PT BPRS Mitra Mentari Sejahtera Ponorogo dalam format PDF resmi.
                    </p>
                </div>
                <span class="self-start rounded-full bg-white/10 px-4 py-1.5 text-xs font-semibold text-white ring-1 ring-white/15 lg:self-auto">
                    {{ count($reports) }} Tahun Publikasi
                </span>
            </div>

            @include('profile._subnav')
        </div>
    </section>

    <section class="bg-surface-warm py-14 lg:py-18">
        <div data-stagger class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            @foreach ($reports as $year => $items)
                @php $yt = $yearThemes[$loop->index % count($yearThemes)]; @endphp
                <div data-spotlight class="overflow-hidden rounded-3xl bg-white p-5 shadow-soft ring-1 ring-slate-200/70 sm:p-7">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <div class="h-1.5 w-14 rounded-full bg-gradient-to-r {{ $yt['bar'] }}"></div>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 {{ $yt['badge'] }}">
                            {{ count($items) }} Dokumen
                        </span>
                    </div>

                    <h2 class="text-xl font-bold text-brand-navy">Laporan Publikasi Tahun {{ $year }}</h2>
                    <ul class="mt-5 space-y-2.5">
                        @foreach ($items as $report)
                            <li>
                                <a href="{{ $report['url'] }}" target="_blank" rel="noopener"
                                   class="group flex items-center justify-between gap-4 rounded-2xl bg-surface-warm px-4 py-3 text-sm font-medium text-slate-700 ring-1 ring-slate-200/60 transition hover:bg-white hover:text-brand-navy hover:shadow-soft">
                                    <span>{{ $report['label'] }}</span>
                                    <span class="inline-flex shrink-0 items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold transition {{ $yt['pill'] }}">
                                        Unduh PDF
                                        <span aria-hidden="true">&#8599;</span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </section>
@endsection
