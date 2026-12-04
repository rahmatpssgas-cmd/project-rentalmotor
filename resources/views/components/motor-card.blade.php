@props(['motor'])

@php
    $statusClasses = match ($motor->status) {
        'tersedia' => 'bg-emerald-500 text-white shadow-emerald-500/30',
        'disewa' => 'bg-amber-500 text-white shadow-amber-500/30',
        'maintenance' => 'bg-slate-700 text-white shadow-slate-700/30',
        default => 'bg-slate-600 text-white',
    };
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-slate-300 hover:shadow-xl hover:shadow-slate-900/5">
    <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
        <img
            src="{{ $motor->foto_url }}"
            alt="Foto {{ $motor->nama_motor }}"
            loading="lazy"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
            onerror="this.onerror=null;this.src='{{ asset('images/motor-placeholder.svg') }}';"
        >
        <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-slate-950/45 to-transparent"></div>

        <span class="badge absolute left-3 top-3 shadow-lg {{ $statusClasses }}">
            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
            {{ $motor->statusLabel() }}
        </span>

        <span class="absolute right-3 top-3 rounded-full bg-white/90 px-2.5 py-1 text-[11px] font-bold text-slate-700 shadow-sm backdrop-blur">
            {{ $motor->transmisi }}
        </span>
    </div>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">
            <span>{{ $motor->merk }}</span>
            <span class="h-1 w-1 rounded-full bg-slate-300"></span>
            <span>{{ $motor->cc }} cc</span>
        </div>

        <h3 class="mt-2 text-lg font-extrabold leading-snug tracking-tight text-slate-900">
            {{ $motor->nama_motor }}
        </h3>

        <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-slate-500">
            {{ $motor->deskripsi ?: 'Unit terawat dan siap menemani perjalanan Anda.' }}
        </p>

        <div class="mt-auto flex items-end justify-between gap-3 border-t border-slate-100 pt-5">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Mulai dari</p>
                <p class="mt-0.5 text-lg font-extrabold text-slate-900">
                    {{ $motor->harga_per_hari_formatted }}
                    <span class="text-xs font-semibold text-slate-400">/hari</span>
                </p>
            </div>

            @if ($motor->isTersedia())
                <a href="{{ route('bookings.create', $motor) }}" class="btn btn-primary btn-sm shrink-0">
                    Sewa
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                </a>
            @else
                <span class="inline-flex shrink-0 cursor-not-allowed items-center gap-1.5 rounded-lg bg-slate-100 px-3 py-2 text-xs font-bold text-slate-400">
                    Tidak tersedia
                </span>
            @endif
        </div>
    </div>
</article>
