<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bank Mitra Syariah Ponorogo: Menebar Manfaat Sesuai Syariat')</title>
    <meta name="description" content="@yield('description', 'PT BPRS Mitra Mentari Sejahtera (Bank Mitra Syariah Ponorogo), Badan Usaha Milik Muhammadiyah. Berizin dan diawasi OJK serta peserta penjaminan LPS.')">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bprs.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-warm font-sans text-ink antialiased">
    {{-- Top Loading Progress Bar --}}
    <div id="page-load-bar" aria-hidden="true"
         class="pointer-events-none fixed left-0 top-0 z-50 h-[3px] w-0 bg-gradient-to-r from-blue-500 via-teal-400 to-emerald-500 opacity-0 shadow-[0_0_10px_rgba(16,185,129,0.55)] transition-[width,opacity] duration-300 ease-brand"></div>

    {{-- Branded Page Loader Overlay --}}
    <div id="page-loader" aria-hidden="true"
         class="fixed inset-0 z-50 flex items-center justify-center bg-surface-warm/90 backdrop-blur-sm transition-opacity duration-300 ease-brand">
        <div class="flex flex-col items-center gap-3 rounded-3xl bg-white px-7 py-5 shadow-hero ring-1 ring-slate-200/80">
            <div class="relative flex h-12 w-12 items-center justify-center">
                <span class="absolute inset-0 rounded-full border-2 border-slate-100"></span>
                <span class="page-loader-ring absolute inset-0 rounded-full border-2 border-transparent border-t-blue-600 border-r-emerald-500"></span>
                <img src="{{ asset('images/logo-bprs.png') }}" alt="" width="300" height="212" class="h-6 w-auto object-contain">
            </div>
            <span class="text-xs font-semibold tracking-wide text-brand-navy">Memuat halaman...</span>
        </div>
    </div>

    <a href="#beranda" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-brand-navy focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Lewati ke konten utama
    </a>

    @php
        $site = config('site');
        $isHome = request()->routeIs('home');
        $isProducts = request()->routeIs('products.*');
        $isNews = request()->routeIs('news.*');
        $isProfile = request()->routeIs('profile*');
        $isGallery = request()->routeIs('gallery');
        $isContact = request()->routeIs('contact*');
        $waUrl = 'https://wa.me/' . $site['whatsapp_number'] . '?text=' . rawurlencode("Assalamu'alaikum Bank Mitra Syariah, saya ingin berkonsultasi mengenai layanan.");
    @endphp

    {{-- 21st.dev-style Floating Pill Header --}}
    <div class="sticky top-0 z-40 px-4 pt-3 sm:px-6 lg:px-8 pointer-events-none">
        <header id="site-header" class="pointer-events-auto mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 rounded-full bg-white/90 px-4 shadow-soft ring-1 ring-slate-900/10 backdrop-blur-md transition-shadow duration-200 sm:px-6">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5" aria-label="Beranda Bank Mitra Syariah Ponorogo">
                <img src="{{ asset('images/logo-bprs.png') }}" alt="Bank Mitra Syariah Ponorogo" width="300" height="212" class="h-8 w-auto shrink-0 object-contain sm:h-9">
                <span class="truncate text-xs font-bold tracking-tight text-brand-navy sm:text-sm md:hidden lg:block">{{ $site['name'] }}</span>
            </a>

            <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi utama">
                <a href="{{ route('home') }}"
                   class="rounded-full px-3.5 py-1.5 text-sm transition ease-brand {{ $isHome ? 'bg-brand-navy font-semibold text-white' : 'font-medium text-slate-600 hover:bg-surface hover:text-brand-navy' }}">
                    Beranda
                </a>

                {{-- Produk Dropdown --}}
                <div class="relative" data-nav-dropdown>
                    <a href="{{ route('products.index') }}"
                       class="inline-flex items-center gap-1 rounded-full px-3.5 py-1.5 text-sm transition ease-brand {{ $isProducts ? 'bg-brand-navy font-semibold text-white' : 'font-medium text-slate-600 hover:bg-surface hover:text-brand-navy' }}">
                        <span>Produk</span>
                        <svg class="h-3.5 w-3.5 opacity-70" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
                    </a>
                    <div data-dropdown-panel class="absolute left-0 top-full hidden w-[540px] pt-2">
                        <div class="rounded-2xl bg-white p-4 shadow-hero ring-1 ring-slate-900/10">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                                <a href="{{ route('products.index') }}" class="text-xs font-bold text-brand-navy hover:text-blue-700 transition">Semua Produk &amp; Layanan</a>
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('products.show', 'deposito-ib-mudharabah') }}" class="rounded-full bg-teal-50 px-3 py-1 text-[11px] font-semibold text-teal-700 hover:bg-teal-100 transition">Deposito iB Mudharabah</a>
                                    <a href="{{ route('products.show', 'gadai-syariah') }}" class="rounded-full bg-amber-50 px-3 py-1 text-[11px] font-semibold text-amber-800 hover:bg-amber-100 transition">Gadai Syariah Mitra iB</a>
                                </div>
                            </div>
                            <div class="mt-3 grid grid-cols-2 gap-4">
                                <div>
                                    <a href="{{ route('products.show', 'tabungan') }}" class="flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-xs font-bold text-blue-700 hover:bg-blue-50 transition">
                                        <span class="h-2 w-2 rounded-full bg-blue-600" aria-hidden="true"></span>
                                        Tabungan
                                    </a>
                                    <div class="mt-1 space-y-0.5 pl-3">
                                        <a href="{{ route('products.show', 'tabungan-mitra') }}" class="block rounded-lg px-2.5 py-1.5 text-xs text-slate-600 hover:bg-surface hover:text-brand-navy transition">Tabungan Mitra iB</a>
                                        <a href="{{ route('products.show', 'tabungan-mitra-ekspres') }}" class="block rounded-lg px-2.5 py-1.5 text-xs text-slate-600 hover:bg-surface hover:text-brand-navy transition">Tabungan Mitra Ekspres iB</a>
                                        <a href="{{ route('products.show', 'tabungan-simpel') }}" class="block rounded-lg px-2.5 py-1.5 text-xs text-slate-600 hover:bg-surface hover:text-brand-navy transition">Tabungan SimPel iB</a>
                                        <a href="{{ route('products.show', 'tabungan-at-tamami') }}" class="block rounded-lg px-2.5 py-1.5 text-xs text-slate-600 hover:bg-surface hover:text-brand-navy transition">Tabungan At-Tamami iB</a>
                                    </div>
                                </div>
                                <div>
                                    <a href="{{ route('products.show', 'pembiayaan') }}" class="flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-xs font-bold text-emerald-700 hover:bg-emerald-50 transition">
                                        <span class="h-2 w-2 rounded-full bg-emerald-600" aria-hidden="true"></span>
                                        Pembiayaan
                                    </a>
                                    <div class="mt-1 space-y-0.5 pl-3">
                                        <a href="{{ route('products.show', 'pembiayaan-mitra-usaha') }}" class="block rounded-lg px-2.5 py-1.5 text-xs text-slate-600 hover:bg-surface hover:text-brand-navy transition">Pembiayaan Mitra Usaha iB</a>
                                        <a href="{{ route('products.show', 'pembiayaan-mitra-karya-ib') }}" class="block rounded-lg px-2.5 py-1.5 text-xs text-slate-600 hover:bg-surface hover:text-brand-navy transition">Pembiayaan Mitra Karya iB</a>
                                        <a href="{{ route('products.show', 'pembiayaan-mikro-ekspres-ib') }}" class="block rounded-lg px-2.5 py-1.5 text-xs text-slate-600 hover:bg-surface hover:text-brand-navy transition">Pembiayaan Mikro Ekspres iB</a>
                                        <a href="{{ route('products.show', 'pembiayaan-kepemilikan-emas') }}" class="block rounded-lg px-2.5 py-1.5 text-xs text-slate-600 hover:bg-surface hover:text-brand-navy transition">Pembiayaan Kepemilikan Emas</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Berita & Video Dropdown --}}
                <div class="relative" data-nav-dropdown>
                    <a href="{{ route('news.index') }}"
                       class="inline-flex items-center gap-1 rounded-full px-3.5 py-1.5 text-sm transition ease-brand {{ $isNews ? 'bg-brand-navy font-semibold text-white' : 'font-medium text-slate-600 hover:bg-surface hover:text-brand-navy' }}">
                        <span>Berita &amp; Video</span>
                        <svg class="h-3.5 w-3.5 opacity-70" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
                    </a>
                    <div data-dropdown-panel class="absolute left-0 top-full hidden w-52 pt-2">
                        <div class="rounded-2xl bg-white p-2 shadow-hero ring-1 ring-slate-900/10">
                            <a href="{{ route('news.index') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-surface hover:text-brand-navy transition">Semua Berita</a>
                            <a href="{{ route('news.index') }}#video" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-surface hover:text-brand-navy transition">Dokumentasi Video</a>
                        </div>
                    </div>
                </div>

                {{-- Profil Dropdown --}}
                <div class="relative" data-nav-dropdown>
                    <a href="{{ route('profile') }}"
                       class="inline-flex items-center gap-1 rounded-full px-3.5 py-1.5 text-sm transition ease-brand {{ $isProfile ? 'bg-brand-navy font-semibold text-white' : 'font-medium text-slate-600 hover:bg-surface hover:text-brand-navy' }}">
                        <span>Profil</span>
                        <svg class="h-3.5 w-3.5 opacity-70" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
                    </a>
                    <div data-dropdown-panel class="absolute left-0 top-full hidden w-72 pt-2">
                        <div class="rounded-2xl bg-white p-2 shadow-hero ring-1 ring-slate-900/10">
                            <a href="{{ route('profile') }}" class="block rounded-xl px-3.5 py-2 text-xs font-semibold text-brand-navy hover:bg-surface transition">Profil Perusahaan</a>
                            <div class="my-1 border-t border-slate-100"></div>
                            <a href="{{ route('profile.vision') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-surface hover:text-brand-navy transition">Motto, Visi Misi dan Tujuan</a>
                            <a href="{{ route('profile.awards') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-surface hover:text-brand-navy transition">Penghargaan</a>
                            <a href="{{ route('profile.structure') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-surface hover:text-brand-navy transition">Struktur Organisasi</a>
                            <a href="{{ route('profile.reports') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-surface hover:text-brand-navy transition">Laporan Keuangan</a>
                            <a href="{{ route('profile.internship') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-surface hover:text-brand-navy transition">Mitra Internship Development Program</a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('gallery') }}"
                   class="rounded-full px-3.5 py-1.5 text-sm transition ease-brand {{ $isGallery ? 'bg-brand-navy font-semibold text-white' : 'font-medium text-slate-600 hover:bg-surface hover:text-brand-navy' }}">
                    Galeri
                </a>
                <a href="{{ route('contact') }}"
                   class="rounded-full px-3.5 py-1.5 text-sm transition ease-brand {{ $isContact ? 'bg-brand-navy font-semibold text-white' : 'font-medium text-slate-600 hover:bg-surface hover:text-brand-navy' }}">
                    Kontak
                </a>
            </nav>

            <div class="hidden md:flex items-center gap-3">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                   class="inline-flex h-10 items-center rounded-full bg-gradient-to-r from-blue-600 to-emerald-600 px-5 text-xs font-semibold text-white shadow-soft transition hover:from-blue-700 hover:to-emerald-700">
                    Konsultasi WA
                </a>
            </div>

            <button id="mobile-menu-button" type="button" aria-label="Buka menu navigasi" aria-expanded="false"
                    class="md:hidden inline-flex h-10 w-10 items-center justify-center rounded-full bg-surface text-brand-navy hover:bg-slate-200/70 transition">
                <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </header>

        <div id="mobile-menu" class="pointer-events-auto mx-auto mt-2 hidden max-h-[calc(100dvh-6rem)] max-w-6xl overflow-y-auto rounded-2xl bg-white p-3 shadow-hero ring-1 ring-slate-900/10 md:hidden">
            <nav class="flex flex-col gap-1" aria-label="Navigasi seluler">
                <a href="{{ route('home') }}" class="flex min-h-[44px] items-center rounded-xl px-3.5 text-sm {{ $isHome ? 'font-semibold text-white bg-brand-navy' : 'font-medium text-slate-700 hover:bg-surface' }}">Beranda</a>
                <details class="rounded-xl">
                    <summary class="flex min-h-[44px] items-center justify-between rounded-xl px-3.5 text-sm {{ $isProducts ? 'font-semibold text-white bg-brand-navy' : 'font-medium text-slate-700 hover:bg-surface' }}">
                        <span>Produk</span>
                        <svg class="h-4 w-4 opacity-70" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <div class="mt-1 flex flex-col gap-1 pl-4">
                        <a href="{{ route('products.index') }}" class="flex min-h-[38px] items-center rounded-lg px-3 text-xs font-semibold text-brand-navy hover:bg-surface">Semua Produk</a>
                        <a href="{{ route('products.show', 'tabungan') }}" class="flex min-h-[38px] items-center rounded-lg px-3 text-xs font-semibold text-blue-700 hover:bg-surface">Tabungan</a>
                        <a href="{{ route('products.show', 'tabungan-mitra') }}" class="flex min-h-[36px] items-center rounded-lg pl-6 pr-3 text-xs text-slate-600 hover:bg-surface">Tabungan Mitra iB</a>
                        <a href="{{ route('products.show', 'tabungan-mitra-ekspres') }}" class="flex min-h-[36px] items-center rounded-lg pl-6 pr-3 text-xs text-slate-600 hover:bg-surface">Tabungan Mitra Ekspres iB</a>
                        <a href="{{ route('products.show', 'tabungan-simpel') }}" class="flex min-h-[36px] items-center rounded-lg pl-6 pr-3 text-xs text-slate-600 hover:bg-surface">Tabungan SimPel iB</a>
                        <a href="{{ route('products.show', 'tabungan-at-tamami') }}" class="flex min-h-[36px] items-center rounded-lg pl-6 pr-3 text-xs text-slate-600 hover:bg-surface">Tabungan At-Tamami iB</a>
                        <a href="{{ route('products.show', 'pembiayaan') }}" class="flex min-h-[38px] items-center rounded-lg px-3 text-xs font-semibold text-emerald-700 hover:bg-surface">Pembiayaan</a>
                        <a href="{{ route('products.show', 'pembiayaan-mitra-usaha') }}" class="flex min-h-[36px] items-center rounded-lg pl-6 pr-3 text-xs text-slate-600 hover:bg-surface">Pembiayaan Mitra Usaha iB</a>
                        <a href="{{ route('products.show', 'pembiayaan-mitra-karya-ib') }}" class="flex min-h-[36px] items-center rounded-lg pl-6 pr-3 text-xs text-slate-600 hover:bg-surface">Pembiayaan Mitra Karya iB</a>
                        <a href="{{ route('products.show', 'pembiayaan-mikro-ekspres-ib') }}" class="flex min-h-[36px] items-center rounded-lg pl-6 pr-3 text-xs text-slate-600 hover:bg-surface">Pembiayaan Mikro Ekspres iB</a>
                        <a href="{{ route('products.show', 'pembiayaan-kepemilikan-emas') }}" class="flex min-h-[36px] items-center rounded-lg pl-6 pr-3 text-xs text-slate-600 hover:bg-surface">Pembiayaan Kepemilikan Emas</a>
                        <a href="{{ route('products.show', 'deposito-ib-mudharabah') }}" class="flex min-h-[38px] items-center rounded-lg px-3 text-xs text-slate-600 hover:bg-surface">Deposito iB Mudharabah</a>
                        <a href="{{ route('products.show', 'gadai-syariah') }}" class="flex min-h-[38px] items-center rounded-lg px-3 text-xs text-slate-600 hover:bg-surface">Gadai Syariah Mitra iB</a>
                    </div>
                </details>
                <a href="{{ route('news.index') }}" class="flex min-h-[44px] items-center rounded-xl px-3.5 text-sm {{ $isNews ? 'font-semibold text-white bg-brand-navy' : 'font-medium text-slate-700 hover:bg-surface' }}">Berita &amp; Video</a>
                <details class="rounded-xl">
                    <summary class="flex min-h-[44px] items-center justify-between rounded-xl px-3.5 text-sm {{ $isProfile ? 'font-semibold text-white bg-brand-navy' : 'font-medium text-slate-700 hover:bg-surface' }}">
                        <span>Profil</span>
                        <svg class="h-4 w-4 opacity-70" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                    </summary>
                    <div class="mt-1 flex flex-col gap-1 pl-4">
                        <a href="{{ route('profile') }}" class="flex min-h-[40px] items-center rounded-lg px-3 text-xs font-semibold text-brand-navy hover:bg-surface">Profil Perusahaan</a>
                        <a href="{{ route('profile.vision') }}" class="flex min-h-[40px] items-center rounded-lg px-3 text-xs text-slate-600 hover:bg-surface">Motto, Visi Misi dan Tujuan</a>
                        <a href="{{ route('profile.awards') }}" class="flex min-h-[40px] items-center rounded-lg px-3 text-xs text-slate-600 hover:bg-surface">Penghargaan</a>
                        <a href="{{ route('profile.structure') }}" class="flex min-h-[40px] items-center rounded-lg px-3 text-xs text-slate-600 hover:bg-surface">Struktur Organisasi</a>
                        <a href="{{ route('profile.reports') }}" class="flex min-h-[40px] items-center rounded-lg px-3 text-xs text-slate-600 hover:bg-surface">Laporan Keuangan</a>
                        <a href="{{ route('profile.internship') }}" class="flex min-h-[40px] items-center rounded-lg px-3 text-xs text-slate-600 hover:bg-surface">Mitra Internship Program</a>
                    </div>
                </details>
                <a href="{{ route('gallery') }}" class="flex min-h-[44px] items-center rounded-xl px-3.5 text-sm {{ $isGallery ? 'font-semibold text-white bg-brand-navy' : 'font-medium text-slate-700 hover:bg-surface' }}">Galeri</a>
                <a href="{{ route('contact') }}" class="flex min-h-[44px] items-center rounded-xl px-3.5 text-sm {{ $isContact ? 'font-semibold text-white bg-brand-navy' : 'font-medium text-slate-700 hover:bg-surface' }}">Kontak</a>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                   class="mt-2 inline-flex min-h-[44px] items-center justify-center rounded-xl bg-gradient-to-r from-blue-600 to-emerald-600 px-4 text-sm font-semibold text-white">
                    Konsultasi via WhatsApp
                </a>
            </nav>
        </div>
    </div>

    <main id="beranda">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer id="kontak" class="bg-syariah-motif-deep text-white">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12">
                <div class="space-y-4 lg:col-span-4">
                    <div class="flex items-center gap-3">
                        <div class="rounded-lg bg-white p-1.5">
                            <img src="{{ asset('images/logo-bprs.png') }}" alt="Bank Mitra Syariah Ponorogo" width="300" height="212" class="h-8 w-auto object-contain">
                        </div>
                        <span class="text-base font-bold text-white">{{ $site['name'] }}</span>
                    </div>
                    <p class="max-w-sm text-sm leading-relaxed text-white/80">
                        {{ $site['address'] }}
                    </p>
                    <dl class="space-y-1.5 text-sm text-white/85">
                        <div>Telepon: <a href="{{ $site['phone_href'] }}" class="tabular-nums text-white underline underline-offset-4 hover:text-white/80">{{ $site['phone_display'] }}</a></div>
                        <div>Fax: <span class="tabular-nums">{{ $site['fax'] }}</span></div>
                        <div>Email: <a href="mailto:{{ $site['email'] }}" class="text-white underline underline-offset-4 hover:text-white/80">{{ $site['email'] }}</a></div>
                    </dl>
                </div>

                <div class="lg:col-span-3">
                    <h3 class="mb-3 text-sm font-bold text-white">Jam Layanan</h3>
                    <dl class="space-y-2 text-sm">
                        @foreach ($site['hours'] as $row)
                            <div class="flex items-center justify-between gap-2 text-white/80">
                                <dt>{{ $row['day'] }}</dt>
                                <dd class="tabular-nums text-white/95">{{ $row['time'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div class="lg:col-span-5">
                    <h3 class="mb-3 text-sm font-bold text-white">Lokasi Kantor</h3>
                    <div class="overflow-hidden rounded-2xl bg-white/10 ring-1 ring-white/15">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.2334370220906!2d111.48516651540544!3d-7.870624480440387!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e79a18426554e85%3A0xa21864fd7ce8880a!2sPT.%20BPRS%20MITRA%20MENTARI%20SEJAHTERA!5e0!3m2!1sid!2sid!4v1665024042034!5m2!1sid!2sid"
                            title="Peta lokasi PT BPRS Mitra Mentari Sejahtera Ponorogo"
                            width="600" height="240"
                            class="h-56 w-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-white/10 pb-20 md:pb-0">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-5 text-xs text-white/75 sm:flex-row sm:px-6 lg:px-8">
                <p>© {{ date('Y') }} {{ $site['legal_name'] }} (Bank Mitra Syariah Ponorogo)</p>
                <div class="flex items-center gap-5">
                    <a href="{{ route('gallery') }}" class="hover:text-white transition">Galeri</a>
                    <a href="{{ route('contact') }}" class="hover:text-white transition">Kontak</a>
                    <a href="https://instagram.com/mitrasyariahbank/" target="_blank" rel="noopener" class="hover:text-white transition">Instagram</a>
                    <a href="https://www.facebook.com/bankmitrasyariah/" target="_blank" rel="noopener" class="hover:text-white transition">Facebook</a>
                    <a href="https://www.youtube.com/channel/UCxfFlqnN_yNzjfC36jb86mQ" target="_blank" rel="noopener" class="hover:text-white transition">YouTube</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Mobile App Bottom Navigation Bar --}}
    <nav aria-label="Navigasi cepat seluler"
         class="fixed inset-x-3 bottom-3 z-40 rounded-2xl bg-white/95 p-1.5 shadow-hero ring-1 ring-slate-900/10 backdrop-blur-md md:hidden">
        <div class="grid grid-cols-5 gap-1">
            <a href="{{ route('home') }}"
               class="flex flex-col items-center justify-center gap-0.5 rounded-xl py-2 text-[11px] transition {{ $isHome ? 'bg-brand-navy font-semibold text-white' : 'font-medium text-slate-600 hover:bg-surface' }}">
                <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span>Beranda</span>
            </a>
            <a href="{{ route('products.index') }}"
               class="flex flex-col items-center justify-center gap-0.5 rounded-xl py-2 text-[11px] transition {{ $isProducts ? 'bg-brand-navy font-semibold text-white' : 'font-medium text-slate-600 hover:bg-surface' }}">
                <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                <span>Produk</span>
            </a>
            <a href="{{ route('news.index') }}"
               class="flex flex-col items-center justify-center gap-0.5 rounded-xl py-2 text-[11px] transition {{ $isNews ? 'bg-brand-navy font-semibold text-white' : 'font-medium text-slate-600 hover:bg-surface' }}">
                <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                <span>Berita</span>
            </a>
            <a href="{{ route('profile') }}"
               class="flex flex-col items-center justify-center gap-0.5 rounded-xl py-2 text-[11px] transition {{ $isProfile ? 'bg-brand-navy font-semibold text-white' : 'font-medium text-slate-600 hover:bg-surface' }}">
                <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/></svg>
                <span>Profil</span>
            </a>
            <a href="{{ $waUrl }}" target="_blank" rel="noopener"
               class="flex flex-col items-center justify-center gap-0.5 rounded-xl bg-emerald-50 py-2 text-[11px] font-semibold text-emerald-700 hover:bg-emerald-100 transition">
                <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                <span>WA</span>
            </a>
        </div>
    </nav>
</body>
</html>
