@props([
    'light' => false,
])

<a href="{{ route('home') }}" class="flex items-center gap-3">
    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-brand-500 text-white shadow-lg shadow-brand-500/30">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="5.5" cy="17" r="3.5" />
            <circle cx="18.5" cy="17" r="3.5" />
            <path d="M5.5 17h4.2l3.1-6.2h3.1l2.6 6.2" />
            <path d="M11.2 10.8H8.6" />
            <path d="M16.2 10.8h2.2l1.2-2.4h1.7" />
        </svg>
    </span>
    <span class="leading-tight">
        <span class="block text-lg font-extrabold tracking-tight {{ $light ? 'text-white' : 'text-slate-900' }}">
            {{ config('rental.nama_rental') }}
        </span>
        <span class="block text-[10px] font-bold uppercase tracking-[0.2em] {{ $light ? 'text-slate-400' : 'text-slate-400' }}">
            Rental Motor
        </span>
    </span>
</a>
