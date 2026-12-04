@extends('layouts.app')

@section('title', 'Invoice '.$booking->kode_booking)

@section('content')
    @php
        $statusClass = match ($booking->status_booking) {
            \App\Models\Booking::STATUS_PENDING => 'bg-amber-50 text-amber-700 ring-amber-200',
            \App\Models\Booking::STATUS_DISETUJUI => 'bg-sky-50 text-sky-700 ring-sky-200',
            \App\Models\Booking::STATUS_BERJALAN => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
            \App\Models\Booking::STATUS_SELESAI => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            \App\Models\Booking::STATUS_DITOLAK => 'bg-red-50 text-red-700 ring-red-200',
            default => 'bg-slate-100 text-slate-600 ring-slate-200',
        };

        $totalAkhir = $booking->total_harga + $booking->denda_keterlambatan;
        $isRejected = $booking->status_booking === \App\Models\Booking::STATUS_DITOLAK;
        $steps = [
            [
                'label' => 'Pesanan dibuat',
                'desc' => 'Data berhasil dikirim',
                'done' => true,
                'active' => false,
            ],
            [
                'label' => 'Verifikasi',
                'desc' => 'Admin memeriksa dokumen',
                'done' => in_array($booking->status_booking, [\App\Models\Booking::STATUS_DISETUJUI, \App\Models\Booking::STATUS_BERJALAN, \App\Models\Booking::STATUS_SELESAI], true),
                'active' => $booking->status_booking === \App\Models\Booking::STATUS_PENDING,
            ],
            [
                'label' => 'Sewa aktif',
                'desc' => 'Motor sedang digunakan',
                'done' => in_array($booking->status_booking, [\App\Models\Booking::STATUS_BERJALAN, \App\Models\Booking::STATUS_SELESAI], true),
                'active' => $booking->status_booking === \App\Models\Booking::STATUS_DISETUJUI,
            ],
            [
                'label' => 'Selesai',
                'desc' => 'Motor dikembalikan',
                'done' => $booking->status_booking === \App\Models\Booking::STATUS_SELESAI,
                'active' => false,
            ],
        ];
    @endphp

    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between print:hidden">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-brand-600">Invoice &amp; Tiket</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Pesanan Anda sudah tercatat</h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-500">Simpan kode booking ini. Tunjukkan invoice kepada admin saat pengambilan atau pengantaran motor.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 8V3h10v5" /><rect x="4" y="8" width="16" height="9" rx="2" /><path d="M7 14h10v7H7v-7Z" /></svg>
                    Cetak
                </button>
                <a href="{{ route('bookings.check') }}" class="btn btn-secondary btn-sm">Cek Pesanan Lain</a>
            </div>
        </div>

        @if ($booking->status_booking === \App\Models\Booking::STATUS_PENDING)
            <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-5 sm:flex-row sm:items-center sm:justify-between print:hidden">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-amber-100 text-amber-600">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
                    </span>
                    <div>
                        <p class="text-sm font-extrabold text-amber-900">Menunggu verifikasi admin</p>
                        <p class="mt-1 text-xs leading-relaxed text-amber-700">Pesanan biasanya diverifikasi dalam 1×24 jam. Kirim pesan WhatsApp agar admin segera memproses pesanan Anda.</p>
                    </div>
                </div>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn btn-success btn-sm shrink-0">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.6 14.2c-.2.7-1.4 1.3-2 1.4-.5.1-1.2.1-1.9-.1-.4-.1-1-.3-1.7-.6-3-1.3-4.9-4.3-5-4.5-.2-.2-1.2-1.6-1.2-3s.7-2.1 1-2.4c.2-.3.5-.4.7-.4h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .6l-.4.6-.3.3c-.1.1-.2.3 0 .5.1.3.6 1.1 1.4 1.8 1 .9 1.8 1.1 2 1.2.2.1.4.1.6-.1.2-.2.7-.8.9-1.1.2-.3.4-.2.6-.1l2 .9c.2.1.4.2.5.3.1.2.1.7-.1 1.4Z" /></svg>
                    Hubungi Admin
                </a>
            </div>
        @elseif ($booking->status_booking === \App\Models\Booking::STATUS_DISETUJUI)
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-sky-200 bg-sky-50 p-5 print:hidden">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-sky-100 text-sky-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                </span>
                <div>
                    <p class="text-sm font-extrabold text-sky-900">Pesanan disetujui</p>
                    <p class="mt-1 text-xs leading-relaxed text-sky-700">Silakan konfirmasi pengambilan unit dan selesaikan pembayaran sesuai metode yang dipilih. Tunjukkan invoice ini kepada admin.</p>
                </div>
            </div>
        @elseif ($isRejected)
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-5 print:hidden">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-red-100 text-red-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 7.5v5M12 16.5h.01" /></svg>
                </span>
                <div>
                    <p class="text-sm font-extrabold text-red-900">Pesanan ditolak</p>
                    <p class="mt-1 text-xs leading-relaxed text-red-700">Mohon maaf, pesanan ini tidak dapat diproses. Silakan hubungi admin melalui WhatsApp untuk informasi lebih lanjut atau buat pesanan baru.</p>
                </div>
            </div>
        @endif

        <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl shadow-slate-900/5">
            <div class="relative overflow-hidden bg-slate-950 px-6 py-8 text-white sm:px-9">
                <div class="absolute -right-20 -top-24 h-64 w-64 rounded-full bg-brand-500/25 blur-3xl"></div>
                <div class="absolute bottom-0 left-1/3 h-32 w-32 rounded-full bg-sky-500/10 blur-2xl"></div>

                <div class="relative flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <x-logo :light="true" />
                        </div>
                        <p class="mt-6 text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Kode booking</p>
                        <div class="mt-1 flex flex-wrap items-center gap-2">
                            <p class="text-2xl font-extrabold tracking-wide text-white sm:text-3xl">{{ $booking->kode_booking }}</p>
                            <button type="button" data-copy="{{ $booking->kode_booking }}" class="rounded-lg border border-white/15 bg-white/10 px-2.5 py-1.5 text-[10px] font-bold text-white transition hover:bg-white/15 print:hidden" title="Salin kode booking">
                                Salin
                            </button>
                        </div>
                        <p class="mt-2 text-xs text-slate-400">Dibuat {{ $booking->created_at->format('d/m/Y H:i') }} WIB</p>
                    </div>

                    <div class="sm:text-right">
                        <span class="badge ring-1 {{ $statusClass }}">{{ $booking->statusLabel() }}</span>
                        <p class="mt-4 text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Total pembayaran</p>
                        <p class="mt-1 text-2xl font-extrabold text-white">{{ 'Rp '.number_format($totalAkhir, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-8 px-6 py-8 sm:px-9 lg:grid-cols-[1.15fr_0.85fr]">
                <div>
                    <div class="flex items-center gap-3">
                        <img src="{{ $booking->motor->foto_url }}" alt="Foto {{ $booking->motor->nama_motor }}" class="h-16 w-20 rounded-xl object-cover ring-1 ring-slate-200" onerror="this.onerror=null;this.src='{{ asset('images/motor-placeholder.svg') }}';">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Unit yang disewa</p>
                            <h2 class="text-base font-extrabold text-slate-900">{{ $booking->motor->nama_motor }}</h2>
                            <p class="text-xs font-semibold text-slate-500">{{ $booking->motor->plat_nomor }} · {{ $booking->motor->transmisi }} · {{ $booking->motor->cc }} cc</p>
                        </div>
                    </div>

                    <dl class="mt-7 grid gap-x-6 gap-y-5 sm:grid-cols-2">
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nama penyewa</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900">{{ $booking->nama_penyewa }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nomor WhatsApp</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900">{{ $booking->no_wa }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Alamat</dt>
                            <dd class="mt-1 text-sm leading-relaxed text-slate-700">{{ $booking->alamat }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tanggal sewa</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900">{{ $booking->tanggal_mulai->format('d/m/Y') }} - {{ $booking->tanggal_selesai->format('d/m/Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Durasi</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900">{{ $booking->durasi_hari }} hari</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Metode pembayaran</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900">{{ $booking->metode_pembayaran }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Layanan antar</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900">{{ $booking->opsi_antar ? 'Ya, diantar' : 'Ambil di lokasi' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-7 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="flex items-start gap-2 text-xs leading-relaxed text-slate-500">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 11v5M12 8h.01" /></svg>
                            Bawa KTP dan SIM asli saat pengambilan motor. Dokumen yang diunggah hanya digunakan untuk keperluan verifikasi.
                        </p>
                    </div>
                </div>

                <aside>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5">
                        <p class="text-sm font-extrabold text-slate-900">Rincian biaya</p>
                        <div class="mt-4 space-y-3 text-sm">
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-slate-500">{{ $booking->motor->harga_per_hari_formatted }} × {{ $booking->durasi_hari }} hari</span>
                                <span class="font-semibold text-slate-800">{{ 'Rp '.number_format($booking->motor->harga_per_hari * $booking->durasi_hari, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-slate-500">Layanan antar</span>
                                <span class="font-semibold text-slate-800">{{ $booking->opsi_antar ? $booking->biaya_antar_formatted : 'Tidak dipakai' }}</span>
                            </div>
                            @if ($booking->denda_keterlambatan > 0)
                                <div class="flex items-center justify-between gap-4 text-red-600">
                                    <span>Denda keterlambatan</span>
                                    <span class="font-semibold">{{ $booking->denda_formatted }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-dashed border-slate-300 pt-4">
                            <span class="text-sm font-extrabold text-slate-900">Total</span>
                            <span class="text-xl font-extrabold text-brand-600">{{ 'Rp '.number_format($totalAkhir, 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn btn-success mt-5 w-full print:hidden">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.6 14.2c-.2.7-1.4 1.3-2 1.4-.5.1-1.2.1-1.9-.1-.4-.1-1-.3-1.7-.6-3-1.3-4.9-4.3-5-4.5-.2-.2-1.2-1.6-1.2-3s.7-2.1 1-2.4c.2-.3.5-.4.7-.4h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .6l-.4.6-.3.3c-.1.1-.2.3 0 .5.1.3.6 1.1 1.4 1.8 1 .9 1.8 1.1 2 1.2.2.1.4.1.6-.1.2-.2.7-.8.9-1.1.2-.3.4-.2.6-.1l2 .9c.2.1.4.2.5.3.1.2.1.7-.1 1.4Z" /></svg>
                            Kirim Ringkasan ke WhatsApp
                        </a>
                        <p class="mt-3 text-center text-[11px] leading-relaxed text-slate-400">Pesan otomatis akan berisi kode booking dan ringkasan pesanan.</p>
                    </div>
                </aside>
            </div>

            @unless ($isRejected)
                <div class="border-t border-slate-100 px-6 py-7 sm:px-9">
                    <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">Status pesanan</p>
                    <div class="mt-5 grid gap-5 sm:grid-cols-4 sm:gap-2">
                        @foreach ($steps as $step)
                            <div class="relative flex items-start gap-3 sm:block">
                                @if (! $loop->last)
                                    <span class="absolute left-4 top-8 h-full w-px {{ $step['done'] ? 'bg-emerald-300' : 'bg-slate-200' }} sm:left-4 sm:top-4 sm:h-px sm:w-[calc(100%-1rem)]"></span>
                                @endif
                                <span class="relative z-10 grid h-8 w-8 shrink-0 place-items-center rounded-full text-xs font-extrabold ring-4 ring-white
                                    {{ $step['done'] ? 'bg-emerald-500 text-white' : ($step['active'] ? 'bg-brand-500 text-white' : 'bg-slate-200 text-slate-500') }}">
                                    @if ($step['done'])
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                                    @else
                                        {{ $loop->iteration }}
                                    @endif
                                </span>
                                <div class="pt-1 sm:mt-3 sm:pt-0">
                                    <p class="text-sm font-bold {{ $step['done'] || $step['active'] ? 'text-slate-900' : 'text-slate-400' }}">{{ $step['label'] }}</p>
                                    <p class="mt-0.5 text-[11px] leading-relaxed {{ $step['done'] || $step['active'] ? 'text-slate-500' : 'text-slate-400' }}">{{ $step['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endunless
        </article>
    </div>
@endsection
