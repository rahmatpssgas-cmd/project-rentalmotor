@extends('layouts.app')

@section('title', 'Rental Motor Harian Mudah & Terpercaya')

@section('content')
    <section class="relative overflow-hidden bg-slate-950">
        <div class="absolute inset-0 hero-grid opacity-70"></div>
        <div class="absolute -right-40 -top-32 h-[34rem] w-[34rem] rounded-full bg-brand-500/20 blur-3xl"></div>
        <div class="absolute -bottom-48 left-1/4 h-96 w-96 rounded-full bg-sky-500/10 blur-3xl"></div>

        <div class="relative mx-auto grid max-w-7xl gap-14 px-4 py-16 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:px-8 lg:py-24">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-[11px] font-bold uppercase tracking-[0.16em] text-brand-200 backdrop-blur">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                    Rental motor terpercaya
                </span>

                <h1 class="mt-6 max-w-2xl text-4xl font-extrabold leading-[1.08] tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Motor siap jalan,<br>
                    <span class="text-brand-400">rencana tinggal berangkat.</span>
                </h1>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg">
                    Sewa motor harian dengan armada terawat, harga transparan, dan proses pemesanan online yang cepat. Cocok untuk perjalanan kota, kerja, maupun liburan.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="#armada" class="btn btn-primary">
                        Lihat Pilihan Motor
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                    </a>
                    <a href="{{ route('bookings.check') }}" class="btn border border-white/15 bg-white/10 text-white backdrop-blur hover:bg-white/15 focus:ring-white/10">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
                        Cek Status Pesanan
                    </a>
                </div>

                <dl class="mt-10 grid max-w-xl grid-cols-3 gap-3 border-t border-white/10 pt-7">
                    <div>
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Total armada</dt>
                        <dd class="mt-1 text-2xl font-extrabold text-white">{{ $totalArmada }}<span class="ml-1 text-xs font-semibold text-slate-400">unit</span></dd>
                    </div>
                    <div class="border-l border-white/10 pl-4">
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Siap disewa</dt>
                        <dd class="mt-1 text-2xl font-extrabold text-emerald-400">{{ $totalTersedia }}<span class="ml-1 text-xs font-semibold text-slate-400">unit</span></dd>
                    </div>
                    <div class="border-l border-white/10 pl-4">
                        <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Mulai dari</dt>
                        <dd class="mt-1 text-2xl font-extrabold text-white">Rp {{ number_format($hargaTermurah, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="relative mx-auto w-full max-w-xl lg:max-w-none">
                <div class="absolute -inset-4 rounded-[2.5rem] border border-white/10"></div>
                <div class="relative overflow-hidden rounded-[2rem] border border-white/15 bg-slate-900 shadow-2xl shadow-brand-950/30">
                    <img src="{{ asset('images/hero-motor.jpg') }}" alt="Motor rental siap digunakan" class="aspect-[4/3] w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/10 to-transparent"></div>

                    <div class="absolute left-5 top-5 flex items-center gap-2 rounded-full border border-white/20 bg-slate-950/60 px-3 py-2 text-xs font-bold text-white backdrop-blur">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        Unit terawat &amp; siap pakai
                    </div>

                    <div class="absolute inset-x-5 bottom-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-brand-300">Pilihan populer</p>
                            <p class="mt-1 text-xl font-extrabold text-white">Honda Vario 125</p>
                            <p class="mt-1 text-sm text-slate-300">Rp 75.000 <span class="text-slate-400">/ hari</span></p>
                        </div>
                        <div class="w-fit rounded-2xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur">
                            <div class="flex items-center gap-1 text-brand-300">
                                @for ($i = 0; $i < 5; $i++)
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 2.5 2.9 6 6.6 1-4.8 4.6 1.2 6.5-5.9-3.1-5.9 3.1 1.2-6.5L2.5 9.5l6.6-1 2.9-6Z" /></svg>
                                @endfor
                            </div>
                            <p class="mt-1 text-[11px] font-semibold text-slate-200">Helm &amp; jas hujan included</p>
                        </div>
                    </div>
                </div>

                <div class="absolute -bottom-6 -left-3 hidden w-44 rounded-2xl border border-slate-200 bg-white p-4 shadow-xl shadow-slate-950/10 sm:block">
                    <div class="flex items-center gap-2">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                        </span>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Konfirmasi</p>
                            <p class="text-sm font-extrabold text-slate-900">Cepat &amp; mudah</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="relative z-10 mx-auto -mt-2 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-lg shadow-slate-900/5 sm:grid-cols-3 sm:p-5">
            @foreach ([
                ['title' => 'Armada terawat', 'desc' => 'Servis rutin dan kebersihan unit selalu dijaga.', 'icon' => 'M12 3l7 3v6c0 4.4-2.9 7.6-7 9-4.1-1.4-7-4.6-7-9V6l7-3Z'],
                ['title' => 'Antar jemput', 'desc' => 'Layanan antar unit ke lokasi Anda hanya Rp 25.000.', 'icon' => 'M3 7h11v8H3V7Zm11 3h4l3 3v2h-7v-5ZM6 19a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm12 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z'],
                ['title' => 'Dokumen aman', 'desc' => 'KTP dan SIM hanya digunakan untuk verifikasi sewa.', 'icon' => 'M7 3h7l4 4v14H7V3Zm3 8h6m-6 4h4'],
            ] as $feature)
                <div class="flex items-start gap-3 rounded-xl p-3 transition hover:bg-slate-50">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $feature['icon'] }}" /></svg>
                    </span>
                    <div>
                        <p class="text-sm font-extrabold text-slate-900">{{ $feature['title'] }}</p>
                        <p class="mt-0.5 text-xs leading-relaxed text-slate-500">{{ $feature['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section id="armada" class="mx-auto max-w-7xl scroll-mt-24 px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="flex flex-col gap-7 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-brand-600">Katalog armada</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Pilih motor yang paling cocok</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-500 sm:text-base">
                    Semua unit dilengkapi helm, STNK, dan kondisi mesin yang sudah diperiksa sebelum diserahkan.
                </p>
            </div>

            <form method="GET" action="{{ route('home') }}#armada" class="w-full lg:max-w-xl">
                <div class="grid gap-3 sm:grid-cols-[1fr_auto_auto]">
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
                        </span>
                        <input type="search" name="cari" value="{{ $pencarian }}" placeholder="Cari nama motor..." class="form-input pl-11" aria-label="Cari nama motor">
                    </div>

                    <div class="sm:w-44">
                        <select name="transmisi" class="form-select" aria-label="Filter transmisi">
                            <option value="">Semua transmisi</option>
                            @foreach (\App\Models\Motor::DAFTAR_TRANSMISI as $jenisTransmisi)
                                <option value="{{ $jenisTransmisi }}" @selected($transmisi === $jenisTransmisi)>{{ $jenisTransmisi }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary px-6">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
                        Cari
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-8 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-slate-500">
                Menampilkan <span class="font-bold text-slate-800">{{ $motors->count() }}</span> motor
                @if ($pencarian !== '' || $transmisi !== '')
                    <span class="text-slate-400">untuk filter yang dipilih</span>
                @endif
            </p>

            @if ($pencarian !== '' || $transmisi !== '')
                <a href="{{ route('home') }}#armada" class="inline-flex items-center gap-1.5 text-sm font-bold text-brand-600 transition hover:text-brand-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
                    Hapus filter
                </a>
            @endif
        </div>

        @if ($motors->isEmpty())
            <div class="mt-6 rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="5.5" cy="17" r="3.5" /><circle cx="18.5" cy="17" r="3.5" /><path d="M5.5 17h4.2l3.1-6.2h3.1l2.6 6.2" /></svg>
                </span>
                <h3 class="mt-5 text-lg font-extrabold text-slate-900">Motor tidak ditemukan</h3>
                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">Coba gunakan kata kunci lain atau hapus filter transmisi untuk melihat seluruh armada.</p>
                <a href="{{ route('home') }}#armada" class="btn btn-secondary mt-6">Lihat Semua Motor</a>
            </div>
        @else
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($motors as $motor)
                    <x-motor-card :motor="$motor" />
                @endforeach
            </div>
        @endif
    </section>

    <section class="bg-white py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-brand-600">Cara sewa</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Empat langkah, motor siap dipakai</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-500 sm:text-base">Tidak perlu antre. Pilih unit, isi data, unggah dokumen, lalu tunggu konfirmasi admin.</p>
            </div>

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['step' => '01', 'title' => 'Pilih motor', 'desc' => 'Tentukan unit dan tanggal sewa yang Anda butuhkan.'],
                    ['step' => '02', 'title' => 'Isi data', 'desc' => 'Lengkapi data penyewa serta unggah foto KTP dan SIM.'],
                    ['step' => '03', 'title' => 'Verifikasi', 'desc' => 'Admin memeriksa pesanan dan mengonfirmasi ketersediaan unit.'],
                    ['step' => '04', 'title' => 'Ambil motor', 'desc' => 'Ambil di lokasi rental atau gunakan layanan antar jemput.'],
                ] as $step)
                    <div class="relative rounded-2xl border border-slate-200 bg-slate-50/60 p-6 transition hover:border-brand-200 hover:bg-white hover:shadow-lg hover:shadow-slate-900/5">
                        <span class="text-3xl font-extrabold text-brand-200">{{ $step['step'] }}</span>
                        <h3 class="mt-4 text-base font-extrabold text-slate-900">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-slate-950 px-6 py-12 shadow-2xl shadow-slate-900/10 sm:px-10 lg:flex lg:items-center lg:justify-between lg:px-14 lg:py-16">
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-brand-500/25 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-48 w-48 rounded-full bg-sky-500/10 blur-3xl"></div>

            <div class="relative max-w-2xl">
                <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-brand-300">Siap berangkat?</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Pesan motor favorit Anda sekarang.</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-300 sm:text-base">Ketersediaan unit diperbarui langsung oleh admin. Butuh bantuan? Tim kami siap membantu melalui WhatsApp.</p>
            </div>

            <div class="relative mt-8 flex flex-col gap-3 sm:flex-row lg:mt-0">
                <a href="#armada" class="btn btn-primary">Mulai Sewa</a>
                <a href="{{ route('bookings.check') }}" class="btn border border-white/15 bg-white/10 text-white hover:bg-white/15">Cek Pesanan</a>
            </div>
        </div>
    </section>
@endsection
