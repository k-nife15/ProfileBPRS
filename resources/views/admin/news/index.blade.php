@extends('admin.layout')

@section('title', 'Kelola Berita | Admin Bank Mitra Syariah')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-brand-navy">Kelola Berita</h1>
            <p class="mt-1 text-sm text-slate-600">Berita berstatus Tayang otomatis tampil di Beranda dan halaman /berita.</p>
        </div>
        <a href="{{ route('admin.news.create') }}"
           class="inline-flex h-10 w-fit items-center rounded-xl bg-brand-green px-4 text-sm font-semibold text-white hover:bg-brand-green-hover transition">
            + Tambah Berita
        </a>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-soft">
        @if ($articles->isEmpty())
            <p class="p-8 text-center text-sm text-slate-600">Belum ada berita. Klik <strong>+ Tambah Berita</strong> untuk membuat artikel pertama.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-surface text-xs font-semibold text-slate-600">
                        <tr>
                            <th class="px-5 py-3.5">Artikel</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($articles as $article)
                            <tr>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ asset($article->image) }}" alt="" width="80" height="60" class="h-12 w-16 shrink-0 rounded-lg object-cover bg-surface">
                                        <div class="min-w-0">
                                            <p class="line-clamp-2 font-semibold text-brand-navy">{{ $article->title }}</p>
                                            <a href="{{ route('news.show', $article->slug) }}" target="_blank" rel="noopener" class="text-xs text-slate-500 hover:text-brand-blue hover:underline">/berita/{{ $article->slug }}</a>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-600">{{ $article->date_label }}</td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex rounded-lg px-2.5 py-1 text-xs font-semibold {{ $article->is_published ? 'bg-brand-green/10 text-brand-green' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $article->is_published ? 'Tayang' : 'Draf' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.news.edit', $article) }}" class="rounded-lg bg-surface px-3 py-1.5 text-xs font-semibold text-brand-navy hover:bg-slate-200/75 transition">Edit</a>
                                        <form method="POST" action="{{ route('admin.news.destroy', $article) }}" onsubmit="return confirm('Hapus berita ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100 transition">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($articles->hasPages())
                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $articles->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
