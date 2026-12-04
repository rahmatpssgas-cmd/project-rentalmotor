<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') — {{ config('rental.nama_rental') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100/70">
    @php
        $navClass = 'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition';
        $navActive = 'bg-brand-500 text-white shadow-lg shadow-brand-500/25';
        $navIdle = 'text-slate-400 hover:bg-white/5 hover:text-white';
        $userInitial = strtoupper(substr(auth()->user()->name, 0, 1));
    @endphp

    <div data-sidebar-overlay class="fixed inset-0 z-40 hidden bg-slate-950/60 backdrop-blur-sm lg:hidden"></div>

    <aside data-sidebar class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-slate-950 text-slate-300 shadow-2xl transition-transform duration-300 lg:translate-x-0">
        <div class="flex h-20 shrink-0 items-center justify-between border-b border-white/10 px-5">
            <x-logo :light="true" />
            <button type="button" data-sidebar-close class="rounded-lg p-2 text-slate-400 transition hover:bg-white/10 hover:text-white lg:hidden" aria-label="Tutup menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
            </button>
        </div>

        <nav class="flex-1 space-y-1.5 overflow-y-auto px-4 py-6" aria-label="Navigasi admin">
            <p class="px-4 pb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Menu Utama</p>

            <a href="{{ route('admin.dashboard') }}" class="{{ $navClass }} {{ request()->routeIs('admin.dashboard') ? $navActive : $navIdle }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="2" /><rect x="14" y="3" width="7" height="7" rx="2" /><rect x="3" y="14" width="7" height="7" rx="2" /><rect x="14" y="14" width="7" height="7" rx="2" /></svg>
                Dashboard
            </a>

            <a href="{{ route('admin.motors.index') }}" class="{{ $navClass }} {{ request()->routeIs('admin.motors.*') ? $navActive : $navIdle }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="5.5" cy="17" r="3.5" /><circle cx="18.5" cy="17" r="3.5" /><path d="M5.5 17h4.2l3.1-6.2h3.1l2.6 6.2" /><path d="M11.2 10.8H8.6" /><path d="M16.2 10.8h2.2l1.2-2.4h1.7" /></svg>
                Manajemen Motor
            </a>

            <a href="{{ route('admin.bookings.index') }}" class="{{ $navClass }} {{ request()->routeIs('admin.bookings.*') ? $navActive : $navIdle }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 3h8l4 4v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h3Z" /><path d="M8 3v5h8" /><path d="M8 13h8M8 17h5" /></svg>
                Manajemen Pesanan
            </a>

            <div class="pt-6">
                <p class="px-4 pb-2 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">Lainnya</p>
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="{{ $navClass }} {{ $navIdle }}">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M3 12h18M12 3c2.5 2.7 4 5.8 4 9s-1.5 6.3-4 9c-2.5-2.7-4-5.8-4-9s1.5-6.3 4-9Z" /></svg>
                    Lihat Website
                </a>
            </div>
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="flex items-center gap-3 rounded-2xl bg-white/5 p-3 ring-1 ring-white/10">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-500 text-sm font-extrabold text-white">{{ $userInitial }}</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-bold text-white">{{ auth()->user()->name }}</p>
                    <p class="truncate text-[11px] text-slate-400">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg p-2 text-slate-400 transition hover:bg-white/10 hover:text-red-300" title="Keluar" aria-label="Keluar dari dashboard">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 17l5-5-5-5" /><path d="M20 12H9" /><path d="M12 3H5a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h7" /></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="min-h-screen lg:pl-72">
        <header class="sticky top-0 z-30 flex h-20 items-center gap-3 border-b border-slate-200/80 bg-white/85 px-4 backdrop-blur-xl sm:px-6 lg:px-8">
            <button type="button" data-sidebar-toggle class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:bg-slate-50 lg:hidden" aria-label="Buka menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
            </button>

            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Panel Administrasi</p>
                <p class="truncate text-sm font-bold text-slate-900">{{ config('rental.nama_rental') }} Rental Motor</p>
            </div>

            <div class="ml-auto flex items-center gap-2 sm:gap-3">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs font-semibold text-slate-600 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 sm:inline-flex">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6" /><path d="M20 4 10 14" /><path d="M20 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h5" /></svg>
                    Lihat Situs
                </a>
                <div class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white py-1.5 pl-1.5 pr-3 shadow-sm">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-slate-900 text-xs font-extrabold text-white">{{ $userInitial }}</span>
                    <div class="hidden leading-tight sm:block">
                        <p class="max-w-36 truncate text-xs font-bold text-slate-800">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-slate-400">Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <main class="px-4 py-8 sm:px-6 lg:px-8 lg:py-10">
            <div class="mx-auto max-w-7xl">
                <x-flash />
                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
