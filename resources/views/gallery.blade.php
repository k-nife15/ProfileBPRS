@extends('layouts.app')

@section('title', 'Galeri Kegiatan | Bank Mitra Syariah Ponorogo')
@section('description', 'Dokumentasi foto kegiatan dan video resmi PT BPRS Mitra Mentari Sejahtera (Bank Mitra Syariah Ponorogo).')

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
                <span class="font-medium text-white">Galeri</span>
            </nav>
            <h1 class="text-balance text-3xl font-bold tracking-[-0.025em] sm:text-5xl">Galeri Kegiatan</h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
                Dokumentasi aktivitas pelayanan, sinergi Amal Usaha Muhammadiyah, dan kebersamaan keluarga besar Bank Mitra Syariah Ponorogo.
            </p>
        </div>
    </section>

    {{-- Photo Grid --}}
    <section class="bg-surface-warm py-14 lg:py-18">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-stagger class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-3">
                @foreach ($gallery as $index => $item)
                    <button type="button"
                            data-lightbox-src="{{ asset($item['image']) }}"
                            data-lightbox-alt="{{ $item['alt'] }}"
                            data-spotlight
                            data-spring-hover
                            aria-label="Perbesar foto: {{ $item['alt'] }}"
                            class="group overflow-hidden rounded-2xl bg-white p-2.5 shadow-soft">
                        <div class="overflow-hidden rounded-xl bg-surface">
                            <img src="{{ asset($item['image']) }}"
                                 alt="{{ $item['alt'] }}"
                                 width="705" height="471"
                                 @if($index < 3) fetchpriority="high" @endif
                                 class="aspect-[4/3] w-full object-cover transition duration-500 ease-brand group-hover:scale-[1.04]">
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Video Documentation --}}
    <section class="bg-white py-14 lg:py-18">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">Video Resmi</h2>
                    <p class="mt-1 text-sm text-slate-600">Video profil dan informasi layanan Bank Mitra Syariah Ponorogo.</p>
                </div>
                <a href="https://www.youtube.com/channel/UCxfFlqnN_yNzjfC36jb86mQ" target="_blank" rel="noopener"
                   class="text-sm font-semibold text-blue-700 underline underline-offset-4 hover:text-brand-navy transition">
                    Kanal YouTube resmi
                </a>
            </div>

            <div data-stagger class="mt-8 grid gap-6 md:grid-cols-2">
                @foreach ($videos as $video)
                    <div data-spring-hover class="group overflow-hidden rounded-2xl bg-surface-warm shadow-soft">
                        <button type="button"
                                data-youtube-id="{{ $video['id'] }}"
                                data-youtube-start="{{ $video['start'] }}"
                                data-youtube-title="{{ $video['title'] }}"
                                aria-label="Putar video: {{ $video['title'] }}"
                                class="relative block aspect-video w-full overflow-hidden bg-brand-navy">
                            <img src="{{ asset('images/videos/' . $video['id'] . '.jpg') }}"
                                 alt="{{ $video['title'] }}"
                                 width="480" height="360"
                                 class="h-full w-full object-cover transition duration-500 ease-brand group-hover:scale-105">
                            <span class="absolute left-1/2 top-1/2 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-brand-navy shadow-lg transition ease-brand group-hover:scale-110">
                                <svg class="ml-0.5 h-6 w-6" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                        </button>
                        <div class="flex items-center justify-between gap-3 px-5 py-4">
                            <p class="text-sm font-bold text-brand-navy">{{ $video['title'] }}</p>
                            <span class="shrink-0 text-xs font-medium text-slate-500">Putar</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Accessible Lightbox Dialog --}}
    <dialog id="gallery-lightbox" class="m-auto w-[calc(100vw-1.5rem)] max-w-4xl rounded-2xl bg-brand-navy p-2 text-white backdrop:bg-slate-950/80">
        <div class="relative">
            <button id="gallery-lightbox-close" type="button" aria-label="Tutup foto"
                    class="absolute right-3 top-3 flex h-10 w-10 items-center justify-center rounded-full bg-slate-950/75 text-white hover:bg-slate-950 transition">
                <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
            <img id="gallery-lightbox-img" alt="" class="max-h-[82vh] w-auto rounded-xl object-contain">
        </div>
    </dialog>
@endsection
