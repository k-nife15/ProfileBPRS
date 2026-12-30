@extends('layouts.app')

@section('title', 'Mitra Internship Development Program | Bank Mitra Syariah Ponorogo')
@section('description', 'Program magang dan pengembangan kompetensi perbankan syariah di PT BPRS Mitra Mentari Sejahtera Ponorogo.')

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
                <span class="font-medium text-white">Mitra Internship Program</span>
            </nav>
            <span class="inline-flex items-center rounded-full bg-blue-400/20 px-3.5 py-1 text-xs font-semibold text-sky-200 ring-1 ring-sky-300/30">
                Pengembangan Talenta Syariah
            </span>
            <h1 class="mt-3 text-balance text-3xl font-bold tracking-[-0.025em] sm:text-5xl">{{ $internship['title'] }}</h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
                {{ $internship['description'] }}
            </p>

            @include('profile._subnav')
        </div>
    </section>

    <section class="bg-surface-warm py-14 lg:py-18">
        <div class="mx-auto grid max-w-7xl items-start gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-5">
                <div data-tilt-card class="overflow-hidden rounded-3xl bg-white p-4 shadow-hero ring-1 ring-slate-200/80 will-change-transform">
                    <img src="{{ asset($internship['image']) }}" alt="{{ $internship['title'] }}" width="800" height="800"
                         fetchpriority="high"
                         class="h-auto w-full rounded-2xl object-contain">
                </div>
            </div>

            <div class="space-y-6 lg:col-span-7">
                <div data-spotlight class="rounded-3xl bg-white p-7 shadow-soft ring-1 ring-slate-200/70 sm:p-9">
                    <span class="text-xs font-semibold uppercase tracking-[0.14em] text-blue-700">Tentang Program</span>
                    <h2 class="mt-1.5 text-2xl font-bold text-brand-navy">Informasi Program Magang (MIDP)</h2>
                    <p class="mt-3 text-base leading-relaxed text-slate-700">
                        {{ $internship['description'] }} Peserta memperoleh pengalaman praktik operasional perbankan syariah, layanan nasabah, serta pembinaan nilai-nilai amanah di lingkungan kerja Bank Mitra Syariah Ponorogo.
                    </p>

                    <div class="mt-6 grid gap-3.5 sm:grid-cols-3">
                        <div class="rounded-2xl bg-surface-warm p-4 ring-1 ring-slate-200/60">
                            <span class="text-xs font-bold text-blue-700">01</span>
                            <h3 class="mt-1 text-sm font-bold text-brand-navy">Praktik Langsung</h3>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">Terlibat dalam operasional &amp; layanan perbankan syariah.</p>
                        </div>
                        <div class="rounded-2xl bg-surface-warm p-4 ring-1 ring-slate-200/60">
                            <span class="text-xs font-bold text-emerald-700">02</span>
                            <h3 class="mt-1 text-sm font-bold text-brand-navy">Budaya Amanah</h3>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">Pembinaan etos kerja Mudah, Murah, Berkah, dan Amanah.</p>
                        </div>
                        <div class="rounded-2xl bg-surface-warm p-4 ring-1 ring-slate-200/60">
                            <span class="text-xs font-bold text-teal-700">03</span>
                            <h3 class="mt-1 text-sm font-bold text-brand-navy">Mentoring Tim</h3>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">Pendampingan langsung dari praktisi BPRS berpengalaman.</p>
                        </div>
                    </div>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="https://wa.me/{{ config('site.whatsapp_number') }}?text={{ rawurlencode("Assalamu'alaikum Bank Mitra Syariah, saya ingin menanyakan informasi Mitra Internship Development Program (MIDP).") }}"
                           target="_blank" rel="noopener"
                           class="btn-shimmer inline-flex h-11 items-center rounded-full bg-gradient-to-r from-blue-600 to-emerald-600 px-6 text-sm font-semibold text-white shadow-soft">
                            Tanya Pendaftaran Magang (WA)
                        </a>
                        <a href="{{ route('contact') }}"
                           class="inline-flex h-11 items-center rounded-full bg-surface px-5 text-sm font-semibold text-brand-navy hover:bg-slate-200/80 transition">
                            Hubungi Kantor Pusat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
