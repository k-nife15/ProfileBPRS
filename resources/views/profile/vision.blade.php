@extends('layouts.app')

@section('title', 'Motto, Visi, Misi & Tujuan | Bank Mitra Syariah Ponorogo')
@section('description', 'Motto, Visi, Misi, dan Tujuan PT BPRS Mitra Mentari Sejahtera (Bank Mitra Syariah Ponorogo).')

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
                <span class="font-medium text-white">Motto, Visi Misi &amp; Tujuan</span>
            </nav>
            <span class="inline-flex items-center rounded-full bg-emerald-400/20 px-3.5 py-1 text-xs font-semibold text-emerald-200 ring-1 ring-emerald-300/30">
                Arah &amp; Komitmen
            </span>
            <h1 class="mt-3 text-balance text-3xl font-bold tracking-[-0.025em] sm:text-5xl">Motto, Visi, Misi &amp; Tujuan</h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
                Arah dan komitmen pelayanan PT BPRS Mitra Mentari Sejahtera Ponorogo dalam membangun ekonomi umat.
            </p>

            @include('profile._subnav')
        </div>
    </section>

    <section class="bg-surface-warm py-14 lg:py-18">
        <div data-stagger class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            {{-- Motto (5 cols) --}}
            <article data-spotlight data-spring-hover class="flex flex-col justify-between overflow-hidden rounded-3xl bg-gradient-to-br from-blue-50/90 via-white to-sky-50/50 p-6 shadow-soft ring-1 ring-slate-200/80 sm:p-8 lg:col-span-5">
                <div>
                    <div class="mb-5 flex items-center justify-between">
                        <div class="h-1.5 w-14 rounded-full bg-gradient-to-r from-blue-500 to-sky-400"></div>
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-blue-200/70">01 &bull; Motto</span>
                    </div>
                    <p class="text-xl font-bold leading-snug tracking-tight text-brand-navy sm:text-3xl">“{{ $visionMission['motto'] }}”</p>
                </div>
                <p class="mt-6 text-xs font-medium text-slate-500">Semangat layanan cepat, bersahabat, dan transparan.</p>
            </article>

            {{-- Visi (7 cols) --}}
            <article data-spotlight data-spring-hover class="flex flex-col justify-between overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-50/90 via-white to-green-50/50 p-6 shadow-soft ring-1 ring-slate-200/80 sm:p-8 lg:col-span-7">
                <div>
                    <div class="mb-5 flex items-center justify-between">
                        <div class="h-1.5 w-14 rounded-full bg-gradient-to-r from-emerald-600 to-green-400"></div>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200/70">02 &bull; Visi</span>
                    </div>
                    <p class="text-xl font-bold leading-snug tracking-tight text-brand-navy sm:text-3xl">“{{ $visionMission['vision'] }}”</p>
                </div>
                <p class="mt-6 text-xs font-medium text-slate-500">Menjadi lembaga keuangan syariah yang sehat, terpercaya, dan berdampak.</p>
            </article>

            {{-- Misi (7 cols) --}}
            <article data-spotlight data-spring-hover class="flex flex-col justify-between overflow-hidden rounded-3xl bg-gradient-to-br from-teal-50/90 via-white to-cyan-50/50 p-8 shadow-soft ring-1 ring-slate-200/80 lg:col-span-7">
                <div>
                    <div class="mb-5 flex items-center justify-between">
                        <div class="h-1.5 w-14 rounded-full bg-gradient-to-r from-teal-500 to-cyan-400"></div>
                        <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-700 ring-1 ring-teal-200/70">03 &bull; Misi</span>
                    </div>
                    <p class="text-xl font-bold leading-relaxed text-brand-navy sm:text-2xl">“{{ $visionMission['mission'] }}”</p>
                </div>
                <p class="mt-6 text-xs font-medium text-slate-500">Sinergi bersama masyarakat dan ekosistem persyarikatan Muhammadiyah.</p>
            </article>

            {{-- Tujuan (5 cols) --}}
            <article data-spotlight data-spring-hover class="flex flex-col justify-between overflow-hidden rounded-3xl bg-gradient-to-br from-amber-50/90 via-white to-yellow-50/50 p-8 shadow-soft ring-1 ring-slate-200/80 lg:col-span-5">
                <div>
                    <div class="mb-5 flex items-center justify-between">
                        <div class="h-1.5 w-14 rounded-full bg-gradient-to-r from-amber-500 to-yellow-400"></div>
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800 ring-1 ring-amber-200/70">04 &bull; Tujuan</span>
                    </div>
                    <p class="text-base font-medium leading-relaxed text-slate-700 sm:text-lg">“{{ $visionMission['purpose'] }}”</p>
                </div>
                <p class="mt-6 text-xs font-medium text-slate-500">Mendorong kemandirian ekonomi umat sesuai prinsip syariah.</p>
            </article>
        </div>
    </section>
@endsection
