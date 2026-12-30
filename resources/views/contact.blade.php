@extends('layouts.app')

@section('title', 'Hubungi Kami | Bank Mitra Syariah Ponorogo')
@section('description', 'Alamat kantor pusat, nomor telepon, jam layanan, dan formulir pesan atau pengaduan nasabah Bank Mitra Syariah Ponorogo.')

@php
    $site = config('site');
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
                <span class="font-medium text-white">Kontak</span>
            </nav>
            <h1 class="text-balance text-3xl font-bold tracking-[-0.025em] sm:text-5xl">Hubungi Kami</h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
                Sampaikan pertanyaan produk, permohonan kerja sama, atau pengaduan nasabah melalui formulir di bawah ini, telepon, maupun WhatsApp resmi kami.
            </p>
        </div>
    </section>

    {{-- Contact Bento Grid --}}
    <section class="bg-surface-warm py-14 lg:py-18">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            {{-- Form --}}
            <div data-spotlight class="rounded-2xl bg-white p-5 shadow-soft sm:p-10 lg:col-span-7">
                <h2 class="text-2xl font-bold tracking-tight text-brand-navy sm:text-3xl">Kirim Pesan</h2>
                <p class="mt-1.5 text-sm text-slate-600">Kolom bertanda bintang (*) wajib diisi.</p>

                @if (session('success'))
                    <div role="status" class="mt-6 rounded-xl bg-emerald-50 px-4 py-3.5 text-sm font-medium text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" data-loading-text="Mengirim pesan..." class="mt-6 space-y-5" novalidate>
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-brand-navy">Nama *</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                                   placeholder="Nama lengkap Anda"
                                   class="mt-1.5 block h-11 w-full rounded-xl border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none">
                            @error('name')
                                <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-brand-navy">Email *</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                   placeholder="nama@email.com"
                                   class="mt-1.5 block h-11 w-full rounded-xl border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none">
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-semibold text-brand-navy">Alamat</label>
                        <input id="address" name="address" type="text" value="{{ old('address') }}"
                               placeholder="Kota atau alamat singkat (opsional)"
                               class="mt-1.5 block h-11 w-full rounded-xl border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none">
                        @error('address')
                            <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-semibold text-brand-navy">Subyek *</label>
                        <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required
                               placeholder="Contoh: Informasi Pembiayaan Mitra Usaha iB"
                               class="mt-1.5 block h-11 w-full rounded-xl border border-slate-300 bg-white px-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none">
                        @error('subject')
                            <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-semibold text-brand-navy">Pesan *</label>
                        <textarea id="message" name="message" rows="5" required
                                  placeholder="Tuliskan pertanyaan, kebutuhan layanan, atau pengaduan Anda..."
                                  class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <button type="submit"
                                class="btn-shimmer inline-flex h-11 items-center rounded-full bg-gradient-to-r from-blue-600 to-teal-600 px-6 text-sm font-semibold text-white shadow-soft">
                            Kirim Pesan
                        </button>
                        <a href="https://wa.me/{{ $site['whatsapp_number'] }}?text={{ rawurlencode("Assalamu'alaikum Bank Mitra Syariah, saya ingin menghubungi layanan nasabah.") }}"
                           target="_blank" rel="noopener"
                           class="inline-flex h-11 items-center rounded-full bg-emerald-50 px-5 text-sm font-semibold text-emerald-700 hover:bg-emerald-600 hover:text-white transition">
                            Chat WhatsApp
                        </a>
                    </div>
                </form>
            </div>

            {{-- Contact Info --}}
            <aside data-stagger class="space-y-6 lg:col-span-5">
                <div data-spotlight class="rounded-2xl bg-white p-7 shadow-soft">
                    <h2 class="text-xl font-bold text-brand-navy">Informasi Kantor Pusat</h2>
                    <p class="mt-1 text-sm font-medium text-slate-500">{{ $site['legal_name'] }}</p>

                    <dl class="mt-5 space-y-4 text-sm">
                        <div>
                            <dt class="font-semibold text-brand-navy">Alamat</dt>
                            <dd class="mt-1 leading-relaxed text-slate-600">{{ $site['address'] }}</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-brand-navy">Telepon &amp; Fax</dt>
                            <dd class="mt-1 tabular-nums text-slate-600">
                                <a href="{{ $site['phone_href'] }}" class="text-blue-700 underline underline-offset-4 hover:text-brand-navy">{{ $site['phone_display'] }}</a>
                                <span class="mx-2 text-slate-300">|</span>
                                Fax {{ $site['fax'] }}
                            </dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-brand-navy">Email</dt>
                            <dd class="mt-1">
                                <a href="mailto:{{ $site['email'] }}" class="text-blue-700 underline underline-offset-4 hover:text-brand-navy">{{ $site['email'] }}</a>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl bg-terracotta-surface p-7 text-white shadow-hero">
                    <h3 class="text-xl font-bold text-white">Jam Operasional</h3>
                    <dl class="mt-4 divide-y divide-white/15 text-sm">
                        @foreach ($site['hours'] as $row)
                            <div class="flex items-center justify-between py-2.5 first:pt-0 last:pb-0">
                                <dt class="font-medium text-white/90">{{ $row['day'] }}</dt>
                                <dd class="tabular-nums text-white">{{ $row['time'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </aside>
        </div>
    </section>
@endsection
