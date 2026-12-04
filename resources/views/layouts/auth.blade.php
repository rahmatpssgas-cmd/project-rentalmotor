<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk Admin') — {{ config('rental.nama_rental') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50">
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        <section class="relative hidden overflow-hidden bg-slate-950 lg:flex lg:flex-col lg:justify-between">
            <img src="{{ asset('images/hero-motor.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-950/90 to-brand-950/70"></div>
            <div class="absolute -left-24 top-1/3 h-80 w-80 rounded-full bg-brand-500/20 blur-3xl"></div>

            <div class="relative p-10 xl:p-14">
                <x-logo :light="true" />
            </div>

            <div class="relative max-w-xl p-10 xl:p-14">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-wider text-brand-200 backdrop-blur">
                    Dashboard Admin
                </span>
                <h1 class="mt-6 text-4xl font-extrabold leading-tight tracking-tight text-white xl:text-5xl">
                    Kelola armada dan pesanan dalam satu tempat.
                </h1>
                <p class="mt-5 text-base leading-relaxed text-slate-300">
                    Pantau ketersediaan unit, verifikasi dokumen penyewa, dan catat pendapatan rental dengan alur kerja yang rapi.
                </p>

                <div class="mt-10 space-y-4">
                    @foreach (['Verifikasi pesanan dan dokumen penyewa', 'Ubah status unit secara real-time', 'Pantau pendapatan dari sewa yang selesai'] as $item)
                        <div class="flex items-center gap-3 text-sm font-medium text-slate-200">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-brand-500/20 text-brand-300 ring-1 ring-brand-400/30">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                            </span>
                            {{ $item }}
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="relative border-t border-white/10 p-10 text-xs text-slate-400 xl:p-14">
                &copy; {{ now()->year }} {{ config('rental.nama_rental') }}. Panel administrasi internal.
            </div>
        </section>

        <section class="flex items-center justify-center px-5 py-10 sm:px-8">
            <div class="w-full max-w-md">
                <div class="mb-8 flex justify-center lg:hidden">
                    <x-logo />
                </div>

                <x-flash :bare="true" class="mb-6" />

                @yield('content')

                <p class="mt-8 text-center text-xs text-slate-400">
                    &copy; {{ now()->year }} {{ config('rental.nama_rental') }} · <a href="{{ route('home') }}" class="font-semibold text-slate-500 transition hover:text-brand-600">Kembali ke website</a>
                </p>
            </div>
        </section>
    </div>
</body>
</html>
