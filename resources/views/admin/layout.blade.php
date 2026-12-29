<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel | Bank Mitra Syariah Ponorogo')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bprs.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-warm font-sans text-slate-900 antialiased">

    @php
        $isDash = request()->routeIs('admin.dashboard');
        $isMessages = request()->routeIs('admin.messages*');
        $isNews = request()->routeIs('admin.news.*');
    @endphp

    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                    <img src="{{ asset('images/logo-bprs.png') }}" alt="Bank Mitra Syariah" width="300" height="212" class="h-9 w-auto object-contain">
                    <span class="text-sm font-bold text-brand-navy">Admin Panel</span>
                </a>

                <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi admin">
                    <a href="{{ route('admin.dashboard') }}"
                       class="rounded-lg px-3 py-2 text-sm transition {{ $isDash ? 'bg-surface font-semibold text-brand-navy' : 'font-medium text-slate-600 hover:bg-surface hover:text-brand-navy' }}">
                        Ringkasan
                    </a>
                    <a href="{{ route('admin.messages') }}"
                       class="rounded-lg px-3 py-2 text-sm transition {{ $isMessages ? 'bg-surface font-semibold text-brand-navy' : 'font-medium text-slate-600 hover:bg-surface hover:text-brand-navy' }}">
                        Pesan Masuk
                    </a>
                    <a href="{{ route('admin.news.index') }}"
                       class="rounded-lg px-3 py-2 text-sm transition {{ $isNews ? 'bg-surface font-semibold text-brand-navy' : 'font-medium text-slate-600 hover:bg-surface hover:text-brand-navy' }}">
                        Berita
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                   class="hidden sm:inline-flex h-9 items-center rounded-lg bg-surface px-3 text-xs font-semibold text-brand-navy hover:bg-slate-200/75 transition">
                    Lihat Situs
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex h-9 items-center rounded-lg border border-slate-300 bg-white px-3 text-xs font-semibold text-slate-700 hover:border-brand-navy hover:text-brand-navy transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        <nav class="flex gap-1 overflow-x-auto border-t border-slate-100 px-4 py-2 md:hidden" aria-label="Navigasi admin seluler">
            <a href="{{ route('admin.dashboard') }}" class="shrink-0 rounded-lg px-3 py-1.5 text-xs {{ $isDash ? 'bg-surface font-semibold text-brand-navy' : 'font-medium text-slate-600' }}">Ringkasan</a>
            <a href="{{ route('admin.messages') }}" class="shrink-0 rounded-lg px-3 py-1.5 text-xs {{ $isMessages ? 'bg-surface font-semibold text-brand-navy' : 'font-medium text-slate-600' }}">Pesan Masuk</a>
            <a href="{{ route('admin.news.index') }}" class="shrink-0 rounded-lg px-3 py-1.5 text-xs {{ $isNews ? 'bg-surface font-semibold text-brand-navy' : 'font-medium text-slate-600' }}">Berita</a>
        </nav>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
        @if (session('success'))
            <div role="status" class="mb-6 rounded-xl bg-brand-green/10 px-4 py-3 text-sm font-medium text-brand-green">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
