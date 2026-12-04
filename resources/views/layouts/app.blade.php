<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Rental motor harian di Surabaya. Armada terawat, harga transparan, dan proses pemesanan online yang mudah.">
    <title>@yield('title', 'Rental Motor Terpercaya') — {{ config('rental.nama_rental') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50">
    <header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/85 backdrop-blur-xl">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <x-logo />

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold transition {{ request()->routeIs('home') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    Beranda
                </a>
                <a href="{{ route('home') }}#armada" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">
                    Armada
                </a>
                <a href="{{ route('bookings.check') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold transition {{ request()->routeIs('bookings.check') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    Cek Pesanan
                </a>
            </nav>

            <div class="hidden items-center gap-2 lg:flex">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary btn-sm">Masuk Admin</a>
                @endauth
                <a href="{{ route('home') }}#armada" class="btn btn-primary btn-sm">
                    Sewa Motor
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                </a>
            </div>

            <button type="button" data-nav-toggle class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:bg-slate-50 lg:hidden" aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
            </button>
        </div>

        <div id="mobile-menu" data-nav-menu class="hidden border-t border-slate-100 bg-white px-4 pb-5 pt-3 lg:hidden">
            <nav class="flex flex-col gap-1" aria-label="Navigasi mobile">
                <a href="{{ route('home') }}" class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Beranda</a>
                <a href="{{ route('home') }}#armada" class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Armada</a>
                <a href="{{ route('bookings.check') }}" class="rounded-xl px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cek Pesanan</a>
                <div class="mt-3 flex flex-col gap-2 border-t border-slate-100 pt-3">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-secondary">Masuk Admin</a>
                    @endauth
                    <a href="{{ route('home') }}#armada" class="btn btn-primary">Sewa Motor</a>
                </div>
            </nav>
        </div>
    </header>

    <x-flash />

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-20 border-t border-slate-200 bg-slate-950 text-slate-400">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
            <div class="lg:col-span-2">
                <x-logo :light="true" />
                <p class="mt-5 max-w-md text-sm leading-relaxed text-slate-400">
                    Sewa motor harian dengan armada terawat, harga transparan, dan proses yang mudah. Nikmati perjalanan lebih praktis bersama {{ config('rental.nama_rental') }}.
                </p>
                <div class="mt-6 flex flex-wrap gap-2">
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-semibold text-slate-300">Unit terawat</span>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-semibold text-slate-300">Helm gratis</span>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-semibold text-slate-300">Antar jemput</span>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white">Navigasi</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('home') }}#armada" class="transition hover:text-white">Katalog Motor</a></li>
                    <li><a href="{{ route('bookings.check') }}" class="transition hover:text-white">Cek Pesanan</a></li>
                    <li><a href="{{ route('login') }}" class="transition hover:text-white">Login Admin</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white">Hubungi Kami</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li class="flex gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z" /><circle cx="12" cy="10" r="2.5" /></svg>
                        <span>{{ config('rental.alamat') }}</span>
                    </li>
                    <li class="flex gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16.5v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 1.1 3.7 2 2 0 0 1 3.1 1.5h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L7 9.5a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2.1Z" /></svg>
                        <a href="https://wa.me/{{ preg_replace('/\D+/', '', config('rental.admin_whatsapp')) }}" class="transition hover:text-white">+{{ config('rental.admin_whatsapp') }}</a>
                    </li>
                    <li class="flex gap-2.5">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
                        <span>{{ config('rental.jam_operasional') }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <p>&copy; {{ now()->year }} {{ config('rental.nama_rental') }}. Semua hak dilindungi.</p>
                <p>Dibuat dengan <span class="text-brand-400">Laravel</span> &amp; <span class="text-brand-400">Tailwind CSS</span>.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
