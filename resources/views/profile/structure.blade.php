@extends('layouts.app')

@section('title', 'Struktur Organisasi | Bank Mitra Syariah Ponorogo')
@section('description', 'Bagan struktur organisasi kantor pusat PT BPRS Mitra Mentari Sejahtera (Bank Mitra Syariah Ponorogo).')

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
                <span class="font-medium text-white">Struktur Organisasi</span>
            </nav>
            <span class="inline-flex items-center rounded-full bg-emerald-400/20 px-3.5 py-1 text-xs font-semibold text-emerald-200 ring-1 ring-emerald-300/30">
                Tata Kelola Perusahaan
            </span>
            <h1 class="mt-3 text-balance text-3xl font-bold tracking-[-0.025em] sm:text-5xl">Struktur Organisasi</h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
                {{ $chart['title'] }}
            </p>

            @include('profile._subnav')
        </div>
    </section>

    <section class="bg-surface-warm py-14 lg:py-18">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-spotlight class="overflow-hidden rounded-3xl bg-white shadow-hero ring-1 ring-slate-200/80">
                <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:px-8">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-[0.14em] text-emerald-700">Bagan Resmi</span>
                        <h2 class="mt-0.5 text-lg font-bold text-brand-navy">{{ $chart['title'] }}</h2>
                    </div>
                    <a href="{{ asset($chart['image']) }}" target="_blank" rel="noopener"
                       class="inline-flex h-10 items-center gap-2 self-start rounded-full bg-emerald-50 px-4 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/80 hover:bg-emerald-600 hover:text-white transition sm:self-auto">
                        Buka Gambar Penuh
                        <span aria-hidden="true">&#8599;</span>
                    </a>
                </div>

                <div class="bg-surface p-4 sm:p-8">
                    <img src="{{ asset($chart['image']) }}" alt="{{ $chart['title'] }}" width="1500" height="882"
                         fetchpriority="high"
                         class="mx-auto h-auto w-full rounded-2xl bg-white object-contain shadow-soft">
                </div>
            </div>
        </div>
    </section>
@endsection
