@extends('admin.layout')

@section('title', 'Ringkasan Admin | Bank Mitra Syariah Ponorogo')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-brand-navy">Ringkasan</h1>
            <p class="mt-1 text-sm text-slate-600">Kelola pesan nasabah dan artikel berita Bank Mitra Syariah Ponorogo.</p>
        </div>
        <a href="{{ route('admin.news.create') }}"
           class="inline-flex h-10 w-fit items-center rounded-xl bg-brand-green px-4 text-sm font-semibold text-white hover:bg-brand-green-hover transition">
            + Tambah Berita
        </a>
    </div>

    <div class="mt-8 grid gap-5 sm:grid-cols-3">
        <a href="{{ route('admin.messages') }}" class="rounded-2xl bg-white p-6 shadow-soft transition hover:-translate-y-0.5">
            <p class="text-sm font-medium text-slate-600">Pesan Masuk</p>
            <p class="mt-2 text-3xl font-bold tabular-nums text-brand-navy">{{ $messageCount }}</p>
        </a>
        <a href="{{ route('admin.news.index') }}" class="rounded-2xl bg-white p-6 shadow-soft transition hover:-translate-y-0.5">
            <p class="text-sm font-medium text-slate-600">Artikel Berita</p>
            <p class="mt-2 text-3xl font-bold tabular-nums text-brand-navy">{{ $newsCount }}</p>
        </a>
        <div class="rounded-2xl bg-white p-6 shadow-soft">
            <p class="text-sm font-medium text-slate-600">Kategori Produk</p>
            <p class="mt-2 text-3xl font-bold tabular-nums text-brand-navy">{{ $productCount }}</p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="rounded-2xl bg-white p-6 shadow-soft">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-brand-navy">Pesan Terbaru</h2>
                <a href="{{ route('admin.messages') }}" class="text-xs font-semibold text-brand-blue hover:underline">Lihat semua</a>
            </div>
            @if ($latestMessages->isEmpty())
                <p class="mt-6 rounded-xl bg-surface p-4 text-sm text-slate-600">Belum ada pesan masuk dari formulir kontak.</p>
            @else
                <ul class="mt-4 divide-y divide-slate-100">
                    @foreach ($latestMessages as $msg)
                        <li class="py-3">
                            <p class="text-sm font-semibold text-brand-navy">{{ $msg->subject }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $msg->name }} &middot; {{ $msg->email }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="rounded-2xl bg-white p-6 shadow-soft">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-lg font-bold text-brand-navy">Berita Terbaru</h2>
                <a href="{{ route('admin.news.index') }}" class="text-xs font-semibold text-brand-blue hover:underline">Kelola berita</a>
            </div>
            @if ($latestNews->isEmpty())
                <p class="mt-6 rounded-xl bg-surface p-4 text-sm text-slate-600">Belum ada artikel berita. Tambahkan berita pertama Anda.</p>
            @else
                <ul class="mt-4 divide-y divide-slate-100">
                    @foreach ($latestNews as $item)
                        <li class="flex items-center justify-between gap-4 py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-brand-navy">{{ $item->title }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $item->date_label }} &middot; {{ $item->is_published ? 'Tayang' : 'Draf' }}</p>
                            </div>
                            <a href="{{ route('admin.news.edit', $item) }}" class="shrink-0 text-xs font-semibold text-brand-blue hover:underline">Edit</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
