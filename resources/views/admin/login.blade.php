<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin | Bank Mitra Syariah Ponorogo</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bprs.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-syariah-motif px-4 py-12 font-sans antialiased">

    <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-hero sm:p-10">
        <div class="flex flex-col items-center text-center">
            <img src="{{ asset('images/logo-bprs.png') }}" alt="Bank Mitra Syariah Ponorogo" width="300" height="212" class="h-14 w-auto object-contain">
            <h1 class="mt-4 text-xl font-bold text-brand-navy">Panel Admin</h1>
            <p class="mt-1 text-sm text-slate-600">Bank Mitra Syariah Ponorogo</p>
        </div>

        <form method="POST" action="{{ route('admin.login.attempt') }}" data-loading-text="Memproses..." class="mt-8 space-y-5" novalidate>
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-brand-navy">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       placeholder="admin@mitrasyariahbank.local"
                       class="mt-1.5 block h-11 w-full rounded-xl border border-slate-300 px-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-blue focus:outline-none">
                @error('email')
                    <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-brand-navy">Kata Sandi</label>
                <input id="password" name="password" type="password" required
                       placeholder="Masukkan kata sandi"
                       class="mt-1.5 block h-11 w-full rounded-xl border border-slate-300 px-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-blue focus:outline-none">
                @error('password')
                    <p class="mt-1.5 text-xs font-medium text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-brand-navy focus:ring-brand-blue">
                Ingat sesi saya
            </label>

            <button type="submit"
                    class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-brand-navy text-sm font-semibold text-white hover:bg-brand-blue-dark transition">
                Masuk
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-xs font-medium text-slate-600 underline underline-offset-4 hover:text-brand-navy">
                Kembali ke Beranda
            </a>
        </div>
    </div>

</body>
</html>
