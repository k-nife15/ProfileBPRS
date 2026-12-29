@extends('admin.layout')

@section('title', 'Pesan Masuk | Admin Bank Mitra Syariah')

@section('content')
    <h1 class="text-2xl font-bold tracking-tight text-brand-navy">Pesan Masuk</h1>
    <p class="mt-1 text-sm text-slate-600">Daftar pesan dan pengaduan yang dikirim melalui halaman Kontak.</p>

    <div class="mt-6 overflow-hidden rounded-2xl bg-white shadow-soft">
        @if ($messages->isEmpty())
            <p class="p-8 text-center text-sm text-slate-600">Belum ada pesan masuk. Pesan dari formulir <a href="{{ route('contact') }}" class="font-semibold text-brand-blue underline">/kontak</a> akan tampil di sini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-surface text-xs font-semibold text-slate-600">
                        <tr>
                            <th class="px-5 py-3.5">Pengirim</th>
                            <th class="px-5 py-3.5">Subyek &amp; Pesan</th>
                            <th class="px-5 py-3.5">Waktu</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($messages as $msg)
                            <tr class="align-top">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-semibold text-brand-navy">{{ $msg->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $msg->email }}</p>
                                    @if ($msg->address)
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $msg->address }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 max-w-md">
                                    <p class="font-semibold text-slate-800">{{ $msg->subject }}</p>
                                    <p class="mt-1 text-xs leading-relaxed text-slate-600 whitespace-pre-line">{{ $msg->message }}</p>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-xs tabular-nums text-slate-500">
                                    {{ $msg->created_at?->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" onsubmit="return confirm('Hapus pesan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($messages->hasPages())
                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $messages->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
