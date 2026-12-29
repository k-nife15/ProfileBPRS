@extends('admin.layout')

@php
    $isEdit = $article->exists;
@endphp

@section('title', ($isEdit ? 'Edit Berita' : 'Tambah Berita') . ' | Admin Bank Mitra Syariah')

@section('content')
    <div class="max-w-3xl">
        <a href="{{ route('admin.news.index') }}" class="text-xs font-semibold text-brand-blue hover:underline">Kembali ke daftar berita</a>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-brand-navy">{{ $isEdit ? 'Edit Berita' : 'Tambah Berita' }}</h1>

        <form method="POST"
              action="{{ $isEdit ? route('admin.news.update', $article) : route('admin.news.store') }}"
              enctype="multipart/form-data"
              data-loading-text="Menyimpan..."
              class="mt-6 space-y-5 rounded-2xl bg-white p-7 shadow-soft sm:p-8"
              novalidate>
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div>
                <label for="title" class="block text-sm font-semibold text-brand-navy">Judul Berita *</label>
                <input id="title" name="title" type="text" value="{{ old('title', $article->title) }}" required
                       class="mt-1.5 block h-11 w-full rounded-xl border border-slate-300 px-3.5 text-sm text-slate-900 focus:border-brand-blue focus:outline-none">
                @error('title')
                    <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="date_label" class="block text-sm font-semibold text-brand-navy">Tanggal Tayang *</label>
                    <input id="date_label" name="date_label" type="text" value="{{ old('date_label', $article->date_label) }}" required
                           placeholder="Contoh: 21 Desember 2026"
                           class="mt-1.5 block h-11 w-full rounded-xl border border-slate-300 px-3.5 text-sm text-slate-900 focus:border-brand-blue focus:outline-none">
                    @error('date_label')
                        <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-semibold text-brand-navy">Foto Utama (opsional, maks 2 MB)</label>
                    <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp"
                           class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-700">
                    @error('image')
                        <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="excerpt" class="block text-sm font-semibold text-brand-navy">Ringkasan Singkat *</label>
                <textarea id="excerpt" name="excerpt" rows="2" required
                          class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-brand-blue focus:outline-none">{{ old('excerpt', $article->excerpt) }}</textarea>
                @error('excerpt')
                    <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="body" class="block text-sm font-semibold text-brand-navy">Isi Berita *</label>
                <textarea id="body" name="body" rows="8" required
                          placeholder="Pisahkan antar paragraf dengan satu baris kosong."
                          class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm text-slate-900 focus:border-brand-blue focus:outline-none">{{ old('body', $article->body) }}</textarea>
                @error('body')
                    <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $article->is_published) ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-slate-300 text-brand-green focus:ring-brand-green">
                Tampilkan berita ini di situs publik
            </label>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit"
                        class="inline-flex h-11 items-center rounded-xl bg-brand-navy px-6 text-sm font-semibold text-white hover:bg-brand-blue-dark transition">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Terbitkan Berita' }}
                </button>
                <a href="{{ route('admin.news.index') }}"
                   class="inline-flex h-11 items-center rounded-xl bg-surface px-5 text-sm font-semibold text-slate-700 hover:bg-slate-200/75 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
