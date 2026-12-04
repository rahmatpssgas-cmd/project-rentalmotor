@extends('layouts.app')

@section('title', 'Sewa '.$motor->nama_motor)

@section('content')
    <div class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-2 px-4 py-4 text-xs font-medium text-slate-500 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="transition hover:text-brand-600">Beranda</a>
            <svg class="h-3.5 w-3.5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
            <a href="{{ route('home') }}#armada" class="transition hover:text-brand-600">Armada</a>
            <svg class="h-3.5 w-3.5 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6" /></svg>
            <span class="font-semibold text-slate-800">Sewa {{ $motor->nama_motor }}</span>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-brand-700 ring-1 ring-brand-100">
                    Formulir Pemesanan
                </span>
                <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Sewa {{ $motor->nama_motor }}</h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-500">Lengkapi data di bawah ini. Pastikan nomor WhatsApp aktif karena admin akan menghubungi Anda untuk verifikasi.</p>
            </div>
            <a href="{{ route('home') }}#armada" class="btn btn-secondary btn-sm w-fit">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6" /></svg>
                Kembali ke katalog
            </a>
        </div>

        <form
            id="booking-form"
            method="POST"
            action="{{ route('bookings.store', $motor) }}"
            enctype="multipart/form-data"
            data-harga="{{ $motor->harga_per_hari }}"
            data-biaya-antar="{{ $biayaAntar }}"
            class="grid items-start gap-7 lg:grid-cols-[minmax(0,1fr)_400px]"
        >
            @csrf

            <div class="space-y-6">
                <section class="card overflow-hidden">
                    <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand-50 text-xs font-extrabold text-brand-600 ring-1 ring-brand-100">1</span>
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Data penyewa</h2>
                            <p class="text-xs text-slate-400">Sesuai identitas yang akan kami verifikasi.</p>
                        </div>
                    </div>

                    <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                        <div>
                            <label for="nama_penyewa" class="form-label">Nama lengkap <span class="text-red-500">*</span></label>
                            <input id="nama_penyewa" name="nama_penyewa" type="text" value="{{ old('nama_penyewa') }}" required autocomplete="name" placeholder="Contoh: Rahmat Hidayat" class="form-input @error('nama_penyewa') input-error @enderror">
                            @error('nama_penyewa')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="no_wa" class="form-label">Nomor WhatsApp <span class="text-red-500">*</span></label>
                            <input id="no_wa" name="no_wa" type="tel" value="{{ old('no_wa') }}" required autocomplete="tel" inputmode="numeric" placeholder="081234567890" class="form-input @error('no_wa') input-error @enderror">
                            @error('no_wa')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @else
                                <p class="mt-1.5 text-[11px] text-slate-400">Gunakan nomor aktif, contoh: 081234567890.</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="alamat" class="form-label">Alamat lengkap <span class="text-red-500">*</span></label>
                            <textarea id="alamat" name="alamat" rows="3" required autocomplete="street-address" placeholder="Nama jalan, nomor rumah, kelurahan, kota" class="form-textarea @error('alamat') input-error @enderror">{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                <section class="card overflow-hidden">
                    <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand-50 text-xs font-extrabold text-brand-600 ring-1 ring-brand-100">2</span>
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Jadwal &amp; layanan</h2>
                            <p class="text-xs text-slate-400">Durasi dihitung termasuk hari pertama dan hari terakhir.</p>
                        </div>
                    </div>

                    <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                        <div>
                            <label for="tanggal_mulai" class="form-label">Tanggal mulai <span class="text-red-500">*</span></label>
                            <input id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ old('tanggal_mulai', now()->toDateString()) }}" min="{{ now()->toDateString() }}" required class="form-input @error('tanggal_mulai') input-error @enderror">
                            @error('tanggal_mulai')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tanggal_selesai" class="form-label">Tanggal selesai <span class="text-red-500">*</span></label>
                            <input id="tanggal_selesai" name="tanggal_selesai" type="date" value="{{ old('tanggal_selesai', now()->addDay()->toDateString()) }}" min="{{ now()->toDateString() }}" required class="form-input @error('tanggal_selesai') input-error @enderror">
                            @error('tanggal_selesai')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="opsi_antar" class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50/70 p-4 transition hover:border-brand-200 hover:bg-brand-50/40">
                                <input id="opsi_antar" name="opsi_antar" type="checkbox" value="1" @checked(old('opsi_antar')) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand-500 focus:ring-brand-500/30">
                                <span class="flex-1">
                                    <span class="flex flex-wrap items-center gap-2 text-sm font-bold text-slate-800">
                                        Antar motor ke lokasi Anda
                                        <span class="rounded-full bg-brand-100 px-2 py-0.5 text-[10px] font-extrabold text-brand-700">+ Rp {{ number_format($biayaAntar, 0, ',', '.') }}</span>
                                    </span>
                                    <span class="mt-1 block text-xs leading-relaxed text-slate-500">Layanan antar jemput untuk area dalam kota. Biaya ditambahkan ke total sewa.</span>
                                </span>
                            </label>
                        </div>
                    </div>
                </section>

                <section class="card overflow-hidden">
                    <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand-50 text-xs font-extrabold text-brand-600 ring-1 ring-brand-100">3</span>
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Dokumen verifikasi</h2>
                            <p class="text-xs text-slate-400">Unggah foto yang jelas dan tidak terpotong.</p>
                        </div>
                    </div>

                    <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                        <div>
                            <label for="foto_ktp" class="form-label">Foto KTP <span class="text-red-500">*</span></label>
                            <label for="foto_ktp" class="group flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 px-5 py-8 text-center transition hover:border-brand-300 hover:bg-brand-50/40 @error('foto_ktp') border-red-300 @enderror">
                                <span class="grid h-12 w-12 place-items-center rounded-xl bg-white text-slate-400 shadow-sm ring-1 ring-slate-200 transition group-hover:text-brand-500">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h3l2-2h6l2 2h3v12H4V7Z" /><circle cx="12" cy="13" r="3.5" /></svg>
                                </span>
                                <span class="mt-3 text-sm font-bold text-slate-700">Pilih foto KTP</span>
                                <span class="mt-1 text-[11px] text-slate-400">JPG, PNG, atau WEBP · maks. 4 MB</span>
                                <span id="file-name-ktp" class="mt-2 max-w-full truncate text-[11px] font-semibold text-brand-600"></span>
                            </label>
                            <input id="foto_ktp" name="foto_ktp" type="file" accept="image/jpeg,image/png,image/webp" required class="sr-only" data-file-input data-preview="preview-ktp" data-file-name="file-name-ktp">
                            <img id="preview-ktp" src="" alt="Pratinjau KTP" class="mt-3 hidden max-h-44 w-full rounded-xl border border-slate-200 object-cover">
                            @error('foto_ktp')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="foto_sim" class="form-label">Foto SIM <span class="text-red-500">*</span></label>
                            <label for="foto_sim" class="group flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 px-5 py-8 text-center transition hover:border-brand-300 hover:bg-brand-50/40 @error('foto_sim') border-red-300 @enderror">
                                <span class="grid h-12 w-12 place-items-center rounded-xl bg-white text-slate-400 shadow-sm ring-1 ring-slate-200 transition group-hover:text-brand-500">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3" /><circle cx="8.5" cy="11" r="2" /><path d="M5.5 16c.5-1.7 1.5-2.5 3-2.5s2.5.8 3 2.5" /><path d="M14 10h4M14 14h3" /></svg>
                                </span>
                                <span class="mt-3 text-sm font-bold text-slate-700">Pilih foto SIM</span>
                                <span class="mt-1 text-[11px] text-slate-400">JPG, PNG, atau WEBP · maks. 4 MB</span>
                                <span id="file-name-sim" class="mt-2 max-w-full truncate text-[11px] font-semibold text-brand-600"></span>
                            </label>
                            <input id="foto_sim" name="foto_sim" type="file" accept="image/jpeg,image/png,image/webp" required class="sr-only" data-file-input data-preview="preview-sim" data-file-name="file-name-sim">
                            <img id="preview-sim" src="" alt="Pratinjau SIM" class="mt-3 hidden max-h-44 w-full rounded-xl border border-slate-200 object-cover">
                            @error('foto_sim')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                <section class="card overflow-hidden">
                    <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand-50 text-xs font-extrabold text-brand-600 ring-1 ring-brand-100">4</span>
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Metode pembayaran</h2>
                            <p class="text-xs text-slate-400">Pembayaran dilakukan setelah pesanan diverifikasi.</p>
                        </div>
                    </div>

                    <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="metode_pembayaran" value="Transfer" class="peer sr-only" @checked(old('metode_pembayaran', 'Transfer') === 'Transfer')>
                            <div class="h-full rounded-2xl border border-slate-200 bg-white p-4 transition peer-checked:border-brand-500 peer-checked:bg-brand-50/60 peer-checked:ring-4 peer-checked:ring-brand-500/10 hover:border-slate-300">
                                <div class="flex items-start gap-3">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-sky-50 text-sky-600 ring-1 ring-sky-100">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3" /><path d="M3 10h18M7 15h3" /></svg>
                                    </span>
                                    <div>
                                        <p class="text-sm font-extrabold text-slate-900">Transfer Bank</p>
                                        <p class="mt-1 text-xs leading-relaxed text-slate-500">Admin akan mengirimkan detail rekening setelah pesanan disetujui.</p>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <label class="relative cursor-pointer">
                            <input type="radio" name="metode_pembayaran" value="COD" class="peer sr-only" @checked(old('metode_pembayaran') === 'COD')>
                            <div class="h-full rounded-2xl border border-slate-200 bg-white p-4 transition peer-checked:border-brand-500 peer-checked:bg-brand-50/60 peer-checked:ring-4 peer-checked:ring-brand-500/10 hover:border-slate-300">
                                <div class="flex items-start gap-3">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="6" width="19" height="12" rx="2.5" /><circle cx="12" cy="12" r="2.5" /><path d="M6 12h.01M18 12h.01" /></svg>
                                    </span>
                                    <div>
                                        <p class="text-sm font-extrabold text-slate-900">Bayar di Tempat (COD)</p>
                                        <p class="mt-1 text-xs leading-relaxed text-slate-500">Bayar tunai saat mengambil motor atau saat unit diantar.</p>
                                    </div>
                                </div>
                            </div>
                        </label>

                        @error('metode_pembayaran')
                            <p class="text-xs font-medium text-red-600 sm:col-span-2">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>

            <aside class="lg:sticky lg:top-24">
                <div class="card overflow-hidden">
                    <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
                        <img src="{{ $motor->foto_url }}" alt="Foto {{ $motor->nama_motor }}" class="h-full w-full object-cover" onerror="this.onerror=null;this.src='{{ asset('images/motor-placeholder.svg') }}';">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                        <div class="absolute inset-x-4 bottom-4">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-brand-300">{{ $motor->merk }} · {{ $motor->transmisi }}</p>
                            <h2 class="mt-1 text-xl font-extrabold text-white">{{ $motor->nama_motor }}</h2>
                            <p class="mt-1 text-xs font-semibold text-slate-200">{{ $motor->plat_nomor }} · {{ $motor->cc }} cc</p>
                        </div>
                    </div>

                    <div class="p-5">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Ringkasan sewa</span>
                            <span class="badge bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200">{{ $motor->statusLabel() }}</span>
                        </div>

                        <div class="mt-4 space-y-3 text-sm">
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-slate-500">Tanggal</span>
                                <span id="summary-tanggal" class="text-right font-semibold text-slate-800">-</span>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-slate-500">Durasi</span>
                                <span id="summary-durasi" class="font-semibold text-slate-800">-</span>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-slate-500">Harga per hari</span>
                                <span class="font-semibold text-slate-800">{{ $motor->harga_per_hari_formatted }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-slate-500">Subtotal</span>
                                <span id="summary-subtotal" class="font-semibold text-slate-800">Rp 0</span>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-slate-500">Layanan antar</span>
                                <span id="summary-antar" class="font-semibold text-slate-800">Tidak dipakai</span>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-dashed border-slate-200 pt-4">
                            <span class="text-sm font-bold text-slate-900">Total bayar</span>
                            <span id="summary-total" class="text-xl font-extrabold text-brand-600">Rp 0</span>
                        </div>

                        <input type="hidden" id="durasi_hari" name="durasi_hari" value="0">
                        <input type="hidden" id="total_harga" name="total_harga" value="0">

                        <button type="submit" class="btn btn-primary mt-5 w-full">
                            Kirim Pesanan
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </button>

                        <p class="mt-3 flex items-start gap-2 text-[11px] leading-relaxed text-slate-400">
                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2.5" /><path d="M8 10V7a4 4 0 0 1 8 0v3" /></svg>
                            Data KTP dan SIM hanya digunakan untuk verifikasi penyewaan dan tidak ditampilkan ke publik.
                        </p>
                    </div>
                </div>
            </aside>
        </form>
    </div>
@endsection
