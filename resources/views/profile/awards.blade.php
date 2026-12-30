@extends('layouts.app')

@section('title', 'Penghargaan | Bank Mitra Syariah Ponorogo')
@section('description', 'Daftar penghargaan kinerja keuangan syariah yang diraih oleh PT BPRS Mitra Mentari Sejahtera (Bank Mitra Syariah Ponorogo).')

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
                <span class="font-medium text-white">Penghargaan</span>
            </nav>
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <span class="inline-flex items-center rounded-full bg-amber-400/20 px-3.5 py-1 text-xs font-semibold text-amber-200 ring-1 ring-amber-300/30">
                        Apresiasi &amp; Prestasi
                    </span>
                    <h1 class="mt-3 text-balance text-3xl font-bold tracking-[-0.025em] sm:text-5xl">Penghargaan</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
                        Apresiasi kinerja keuangan syariah yang telah diraih oleh PT BPRS Mitra Mentari Sejahtera Ponorogo.
                    </p>
                </div>
                <span class="self-start rounded-full bg-white/10 px-4 py-1.5 text-xs font-semibold text-white ring-1 ring-white/15 lg:self-auto">
                    {{ count($awards) }} Penghargaan Resmi
                </span>
            </div>

            @include('profile._subnav')
        </div>
    </section>

    <section class="bg-surface-warm py-14 lg:py-18">
        <div data-stagger class="mx-auto grid max-w-7xl gap-6 px-4 sm:grid-cols-2 lg:grid-cols-3 lg:px-8">
            @foreach ($awards as $index => $award)
                <article data-spotlight data-spring-hover class="group flex flex-col justify-between overflow-hidden rounded-3xl bg-white p-5 shadow-soft ring-1 ring-slate-200/70 transition duration-300 hover:shadow-soft-lg">
                    <div>
                        <div class="mb-4 flex items-center justify-between gap-2">
                            <div class="h-1 w-12 rounded-full bg-gradient-to-r from-amber-500 to-yellow-400"></div>
                            <span class="rounded-full bg-amber-50 px-3 py-1 text-[11px] font-semibold text-amber-800 ring-1 ring-amber-200/70">
                                #{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>
                        <div class="overflow-hidden rounded-2xl bg-surface p-2">
                            <img src="{{ asset($award['image']) }}" alt="{{ $award['title'] }}" width="1030" height="749"
                                 @if($index === 0) fetchpriority="high" @endif
                                 class="aspect-[4/3] w-full rounded-xl object-cover transition duration-500 ease-brand group-hover:scale-[1.03]">
                        </div>
                        <h2 class="mt-4 text-base font-bold leading-snug text-brand-navy">{{ $award['title'] }}</h2>
                    </div>

                    <div class="mt-4 border-t border-slate-100 pt-3">
                        <a href="{{ asset($award['image']) }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3.5 py-1.5 text-xs font-semibold text-amber-800 ring-1 ring-amber-200/80 transition group-hover:bg-amber-600 group-hover:text-white group-hover:ring-amber-600">
                            Lihat Sertifikat
                            <span aria-hidden="true">&#8599;</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
