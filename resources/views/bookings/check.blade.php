@extends('layouts.app')

@section('title', 'Cek Status Pesanan')

@section('content')
    <div class="relative overflow-hidden border-b border-slate-200 bg-white">
        <div class="absolute inset-0 hero-grid opacity-40"></div>
        <div class="relative mx-auto max-w-3xl px-4 py-14 text-center sm:px-6 lg:px-8">
            <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
            </span>
            <p class="mt-5 text-[11px] font-bold uppercase tracking-[0.18em] text-brand-600">Lacak pesanan</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Cek status pesanan Anda</h1>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-slate-500">Masukkan kode booking yang Anda terima setelah menyelesaikan formulir pemesanan.</p>
        </div>
    </div>

    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <div class="card p-6 sm:p-8">
            <form method="GET" action="{{ route('bookings.check') }}" class="space-y-4">
                <div>
                    <label for="kode_booking" class="form-label">Kode booking</label>
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative flex-1">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 3h8l4 4v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h3Z" /><path d="M8 3v5h8" /><path d="M8 13h8M8 17h5" /></svg>
                            </span>
                            <input id="kode_booking" name="kode_booking" type="text" value="{{ old('kode_booking') }}" required autofocus placeholder="Contoh: BK-20261204-ABCDE" class="form-input pl-12 font-mono uppercase tracking-wider @error('kode_booking') input-error @enderror" autocomplete="off">
                        </div>
                        <button type="submit" class="btn btn-primary sm:shrink-0">
                            Cari Pesanan
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </button>
                    </div>
                    @error('kode_booking')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </form>

            <div class="mt-7 grid gap-3 border-t border-slate-100 pt-7 sm:grid-cols-3">
                @foreach ([
                    ['title' => 'Kode unik', 'desc' => 'Setiap pesanan memiliki kode booking sendiri.'],
                    ['title' => 'Status real-time', 'desc' => 'Lihat status verifikasi dan sewa secara langsung.'],
                    ['title' => 'Bantuan admin', 'desc' => 'Hubungi admin dari halaman invoice jika perlu.'],
                ] as $item)
                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs font-extrabold text-slate-800">{{ $item['title'] }}</p>
                        <p class="mt-1 text-[11px] leading-relaxed text-slate-500">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-6 flex flex-col items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 text-center sm:flex-row sm:text-left">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Z" /></svg>
                </span>
                <div>
                    <p class="text-sm font-extrabold text-slate-900">Belum menerima kode booking?</p>
                    <p class="mt-0.5 text-xs text-slate-500">Hubungi admin melalui WhatsApp untuk bantuan.</p>
                </div>
            </div>
            <a href="https://wa.me/{{ preg_replace('/\D+/', '', config('rental.admin_whatsapp')) }}" target="_blank" rel="noopener" class="btn btn-success btn-sm">Chat Admin</a>
        </div>
    </div>
@endsection
