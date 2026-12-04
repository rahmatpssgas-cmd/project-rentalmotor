@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')

@section('content')
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-brand-600">Transaksi</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Manajemen Pesanan</h1>
            <p class="mt-2 text-sm text-slate-500">Verifikasi dokumen, setujui pesanan, dan selesaikan sewa pelanggan.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm w-fit">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6" /></svg>
            Dashboard
        </a>
    </div>

    <div class="mt-7 flex gap-2 overflow-x-auto pb-1">
        <a href="{{ route('admin.bookings.index') }}" class="inline-flex shrink-0 items-center gap-2 rounded-xl border px-3.5 py-2.5 text-xs font-bold transition {{ $status === '' ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50' }}">
            Semua
            <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $status === '' ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500' }}">{{ $totalSemua }}</span>
        </a>
        @foreach (\App\Models\Booking::DAFTAR_STATUS as $key => $label)
            <a href="{{ route('admin.bookings.index', ['status' => $key]) }}" class="inline-flex shrink-0 items-center gap-2 rounded-xl border px-3.5 py-2.5 text-xs font-bold transition {{ $status === $key ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:bg-slate-50' }}">
                {{ $label }}
                <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $status === $key ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500' }}">{{ (int) ($statusCounts[$key] ?? 0) }}</span>
            </a>
        @endforeach
    </div>

    <div class="card mt-4 p-4 sm:p-5">
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="flex flex-col gap-3 sm:flex-row">
            @if ($status !== '')
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
                </span>
                <input type="search" name="cari" value="{{ $pencarian }}" placeholder="Cari kode booking, nama penyewa, atau nomor WA..." class="form-input pl-11" aria-label="Cari pesanan">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary flex-1 sm:flex-none">Cari</button>
                @if ($pencarian !== '' || $status !== '')
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card mt-6 overflow-hidden">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Daftar pesanan</h2>
                <p class="mt-0.5 text-xs text-slate-400">{{ $bookings->total() }} pesanan ditemukan.</p>
            </div>
            <span class="hidden rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-500 sm:inline-flex">Halaman {{ $bookings->currentPage() }}</span>
        </div>

        @if ($bookings->isEmpty())
            <div class="px-6 py-16 text-center">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 3h8l4 4v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h3Z" /><path d="M8 3v5h8" /><path d="M8 13h8M8 17h5" /></svg>
                </span>
                <h3 class="mt-5 text-lg font-extrabold text-slate-900">Belum ada pesanan</h3>
                <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">Pesanan yang masuk dari pelanggan akan tampil di sini.</p>
            </div>
        @else
            <div class="hidden overflow-x-auto lg:block">
                <table class="w-full min-w-[1040px]">
                    <thead class="bg-slate-50/70">
                        <tr>
                            <th class="table-th">Penyewa</th>
                            <th class="table-th">Motor</th>
                            <th class="table-th">Jadwal</th>
                            <th class="table-th">Total</th>
                            <th class="table-th">Status</th>
                            <th class="table-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($bookings as $booking)
                            @php
                                $detailData = [
                                    'kode' => $booking->kode_booking,
                                    'nama' => $booking->nama_penyewa,
                                    'wa' => $booking->no_wa,
                                    'alamat' => $booking->alamat,
                                    'motor' => $booking->motor->nama_motor,
                                    'plat' => $booking->motor->plat_nomor,
                                    'tanggal' => $booking->tanggal_mulai->format('d/m/Y').' - '.$booking->tanggal_selesai->format('d/m/Y'),
                                    'durasi' => $booking->durasi_hari.' hari',
                                    'total' => 'Rp '.number_format($booking->total_harga + $booking->denda_keterlambatan, 0, ',', '.'),
                                    'metode' => $booking->metode_pembayaran,
                                    'antar' => $booking->opsi_antar ? 'Ya, diantar (Rp '.number_format($booking->biaya_antar, 0, ',', '.').')' : 'Ambil di lokasi',
                                    'denda' => $booking->denda_formatted,
                                    'status' => $booking->status_booking,
                                    'statusLabel' => $booking->statusLabel(),
                                    'ktp' => $booking->foto_ktp_url,
                                    'sim' => $booking->foto_sim_url,
                                ];
                            @endphp
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="table-td">
                                    <p class="font-bold text-slate-900">{{ $booking->nama_penyewa }}</p>
                                    <p class="mt-0.5 font-mono text-[10px] text-slate-400">{{ $booking->kode_booking }}</p>
                                    <p class="mt-0.5 text-[11px] font-semibold text-slate-500">{{ $booking->no_wa }}</p>
                                </td>
                                <td class="table-td">
                                    <p class="font-semibold text-slate-700">{{ $booking->motor->nama_motor }}</p>
                                    <p class="mt-0.5 text-[11px] text-slate-400">{{ $booking->motor->plat_nomor }}</p>
                                </td>
                                <td class="table-td whitespace-nowrap">
                                    <p class="text-xs font-semibold text-slate-700">{{ $booking->tanggal_mulai->format('d/m/Y') }}</p>
                                    <p class="mt-0.5 text-[11px] text-slate-400">{{ $booking->durasi_hari }} hari · s/d {{ $booking->tanggal_selesai->format('d/m/Y') }}</p>
                                </td>
                                <td class="table-td whitespace-nowrap">
                                    <p class="font-bold text-slate-900">{{ $booking->total_harga_formatted }}</p>
                                    <p class="mt-0.5 text-[11px] text-slate-400">{{ $booking->metode_pembayaran }}</p>
                                </td>
                                <td class="table-td"><x-booking-status-badge :status="$booking->status_booking" /></td>
                                <td class="table-td">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            data-booking-detail
                                            @foreach ($detailData as $dataKey => $dataValue)
                                                data-{{ \Illuminate\Support\Str::kebab($dataKey) }}="{{ $dataValue }}"
                                            @endforeach
                                            class="rounded-lg border border-slate-200 bg-white p-2 text-slate-500 transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-800"
                                            title="Lihat detail &amp; dokumen"
                                            aria-label="Lihat detail pesanan {{ $booking->kode_booking }}"
                                        >
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z" /><circle cx="12" cy="12" r="3" /></svg>
                                        </button>

                                        @if ($booking->status_booking === \App\Models\Booking::STATUS_PENDING)
                                            <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-lg border border-emerald-200 bg-emerald-50 p-2 text-emerald-600 transition hover:bg-emerald-100" title="Setujui pesanan" aria-label="Setujui {{ $booking->kode_booking }}">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" data-confirm="Tolak pesanan {{ $booking->kode_booking }}?">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-lg border border-red-200 bg-red-50 p-2 text-red-600 transition hover:bg-red-100" title="Tolak pesanan" aria-label="Tolak {{ $booking->kode_booking }}">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
                                                </button>
                                            </form>
                                        @elseif ($booking->status_booking === \App\Models\Booking::STATUS_DISETUJUI)
                                            <form method="POST" action="{{ route('admin.bookings.start', $booking) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-lg border border-indigo-200 bg-indigo-50 p-2 text-indigo-600 transition hover:bg-indigo-100" title="Mulai sewa" aria-label="Mulai sewa {{ $booking->kode_booking }}">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7L8 5Z" /></svg>
                                                </button>
                                            </form>
                                        @endif

                                        @if (in_array($booking->status_booking, [\App\Models\Booking::STATUS_DISETUJUI, \App\Models\Booking::STATUS_BERJALAN], true))
                                            <button
                                                type="button"
                                                data-complete-booking
                                                data-action="{{ route('admin.bookings.complete', $booking) }}"
                                                data-kode="{{ $booking->kode_booking }}"
                                                data-total="{{ $booking->total_harga }}"
                                                data-end-date="{{ $booking->tanggal_selesai->toDateString() }}"
                                                class="rounded-lg border border-slate-200 bg-white p-2 text-slate-500 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-600"
                                                title="Selesaikan sewa"
                                                aria-label="Selesaikan {{ $booking->kode_booking }}"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3 8-8" /><path d="M20 12v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h9" /></svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 lg:hidden">
                @foreach ($bookings as $booking)
                    @php
                        $detailData = [
                            'kode' => $booking->kode_booking,
                            'nama' => $booking->nama_penyewa,
                            'wa' => $booking->no_wa,
                            'alamat' => $booking->alamat,
                            'motor' => $booking->motor->nama_motor,
                            'plat' => $booking->motor->plat_nomor,
                            'tanggal' => $booking->tanggal_mulai->format('d/m/Y').' - '.$booking->tanggal_selesai->format('d/m/Y'),
                            'durasi' => $booking->durasi_hari.' hari',
                            'total' => 'Rp '.number_format($booking->total_harga + $booking->denda_keterlambatan, 0, ',', '.'),
                            'metode' => $booking->metode_pembayaran,
                            'antar' => $booking->opsi_antar ? 'Ya, diantar (Rp '.number_format($booking->biaya_antar, 0, ',', '.').')' : 'Ambil di lokasi',
                            'denda' => $booking->denda_formatted,
                            'status' => $booking->status_booking,
                            'statusLabel' => $booking->statusLabel(),
                            'ktp' => $booking->foto_ktp_url,
                            'sim' => $booking->foto_sim_url,
                        ];
                    @endphp
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-bold text-slate-900">{{ $booking->nama_penyewa }}</p>
                                <p class="mt-0.5 font-mono text-[10px] text-slate-400">{{ $booking->kode_booking }}</p>
                            </div>
                            <x-booking-status-badge :status="$booking->status_booking" />
                        </div>

                        <p class="mt-2 text-xs text-slate-500">{{ $booking->motor->nama_motor }} · {{ $booking->durasi_hari }} hari</p>

                        <div class="mt-3 flex flex-wrap items-center justify-between gap-3 rounded-xl bg-slate-50 p-3">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total</p>
                                <p class="text-sm font-extrabold text-slate-900">{{ $booking->total_harga_formatted }}</p>
                            </div>
                            <p class="text-[11px] font-semibold text-slate-500">{{ $booking->tanggal_mulai->format('d/m') }} - {{ $booking->tanggal_selesai->format('d/m/Y') }}</p>
                        </div>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <button
                                type="button"
                                data-booking-detail
                                @foreach ($detailData as $dataKey => $dataValue)
                                    data-{{ \Illuminate\Support\Str::kebab($dataKey) }}="{{ $dataValue }}"
                                @endforeach
                                class="btn btn-secondary btn-sm flex-1"
                            >
                                Detail
                            </button>

                            @if ($booking->status_booking === \App\Models\Booking::STATUS_PENDING)
                                <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                </form>
                                <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" data-confirm="Tolak pesanan {{ $booking->kode_booking }}?">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                </form>
                            @elseif ($booking->status_booking === \App\Models\Booking::STATUS_DISETUJUI)
                                <form method="POST" action="{{ route('admin.bookings.start', $booking) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-secondary btn-sm">Mulai</button>
                                </form>
                            @endif

                            @if (in_array($booking->status_booking, [\App\Models\Booking::STATUS_DISETUJUI, \App\Models\Booking::STATUS_BERJALAN], true))
                                <button
                                    type="button"
                                    data-complete-booking
                                    data-action="{{ route('admin.bookings.complete', $booking) }}"
                                    data-kode="{{ $booking->kode_booking }}"
                                    data-total="{{ $booking->total_harga }}"
                                    data-end-date="{{ $booking->tanggal_selesai->toDateString() }}"
                                    class="btn btn-dark btn-sm"
                                >
                                    Selesai
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($bookings->hasPages())
                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $bookings->links() }}
                </div>
            @endif
        @endif
    </div>

    <div id="booking-detail-modal" class="modal-root fixed inset-0 z-[60] hidden overflow-y-auto bg-slate-950/60 p-4 backdrop-blur-sm sm:p-6">
        <div class="mx-auto flex min-h-full max-w-3xl items-center justify-center">
            <div class="w-full overflow-hidden rounded-3xl bg-white shadow-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-4 sm:px-6">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-600">Detail pesanan</p>
                        <h2 class="mt-1 font-mono text-lg font-extrabold tracking-wide text-slate-900" data-detail="kode">-</h2>
                    </div>
                    <div class="flex items-center gap-2">
                        <span data-detail-status-badge class="badge ring-1">-</span>
                        <button type="button" data-modal-close class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup detail">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
                        </button>
                    </div>
                </div>

                <div class="max-h-[75vh] overflow-y-auto px-5 py-5 sm:px-6">
                    <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nama penyewa</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900" data-detail="nama">-</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nomor WhatsApp</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900" data-detail="wa">-</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Alamat</dt>
                            <dd class="mt-1 text-sm leading-relaxed text-slate-700" data-detail="alamat">-</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Unit motor</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900"><span data-detail="motor">-</span> <span class="text-xs font-semibold text-slate-400" data-detail="plat"></span></dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Jadwal sewa</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900" data-detail="tanggal">-</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Durasi</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900" data-detail="durasi">-</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Metode pembayaran</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900" data-detail="metode">-</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Layanan antar</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900" data-detail="antar">-</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Denda keterlambatan</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900" data-detail="denda">-</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total pembayaran</dt>
                            <dd class="mt-1 text-base font-extrabold text-brand-600" data-detail="total">-</dd>
                        </div>
                    </dl>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <figure class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                            <figcaption class="flex items-center justify-between gap-2 border-b border-slate-200 bg-white px-4 py-2.5">
                                <span class="text-xs font-extrabold text-slate-800">Foto KTP</span>
                                <a data-detail-ktp-link href="#" target="_blank" rel="noopener" class="text-[11px] font-bold text-brand-600 hover:text-brand-700">Buka</a>
                            </figcaption>
                            <div class="aspect-[16/10] bg-slate-100">
                                <img data-detail-ktp src="" alt="Foto KTP penyewa" class="h-full w-full object-contain">
                            </div>
                        </figure>

                        <figure class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                            <figcaption class="flex items-center justify-between gap-2 border-b border-slate-200 bg-white px-4 py-2.5">
                                <span class="text-xs font-extrabold text-slate-800">Foto SIM</span>
                                <a data-detail-sim-link href="#" target="_blank" rel="noopener" class="text-[11px] font-bold text-brand-600 hover:text-brand-700">Buka</a>
                            </figcaption>
                            <div class="aspect-[16/10] bg-slate-100">
                                <img data-detail-sim src="" alt="Foto SIM penyewa" class="h-full w-full object-contain">
                            </div>
                        </figure>
                    </div>
                </div>

                <div class="flex items-center justify-end border-t border-slate-100 bg-slate-50/70 px-5 py-3.5 sm:px-6">
                    <button type="button" data-modal-close class="btn btn-secondary btn-sm">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div id="complete-booking-modal" class="modal-root fixed inset-0 z-[60] hidden overflow-y-auto bg-slate-950/60 p-4 backdrop-blur-sm sm:p-6">
        <div class="mx-auto flex min-h-full max-w-lg items-center justify-center">
            <div class="w-full overflow-hidden rounded-3xl bg-white shadow-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-4 sm:px-6">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-600">Selesaikan sewa</p>
                        <h2 class="mt-1 text-lg font-extrabold text-slate-900">Konfirmasi pengembalian unit</h2>
                        <p class="mt-0.5 font-mono text-[11px] text-slate-400" id="complete-kode">-</p>
                    </div>
                    <button type="button" data-modal-close class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
                    </button>
                </div>

                <form id="complete-booking-form" method="POST" action="">
                    @csrf
                    @method('PATCH')

                    <div class="px-5 py-5 sm:px-6">
                        <div id="complete-late" class="rounded-xl bg-slate-50 px-4 py-3 text-sm font-medium text-slate-600">
                            Masa sewa masih sesuai jadwal.
                        </div>

                        <div class="mt-5">
                            <label for="denda_keterlambatan" class="form-label">Denda keterlambatan (opsional)</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-semibold text-slate-400">Rp</span>
                                <input id="denda_keterlambatan" name="denda_keterlambatan" type="number" min="0" step="1000" value="0" class="form-input pl-11">
                            </div>
                            <div class="mt-2 flex flex-wrap gap-1.5">
                                @foreach ([0, 10000, 25000, 50000] as $nominal)
                                    <button type="button" data-denda-value="{{ $nominal }}" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-bold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                                        {{ $nominal === 0 ? 'Tanpa denda' : 'Rp '.number_format($nominal, 0, ',', '.') }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-5 space-y-2 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm">
                            <div class="flex items-center justify-between gap-4">
                                <span class="text-slate-500">Total sewa</span>
                                <span class="font-semibold text-slate-800" id="complete-base-total">Rp 0</span>
                            </div>
                            <div class="flex items-center justify-between gap-4 border-t border-dashed border-slate-300 pt-2">
                                <span class="font-extrabold text-slate-900">Total akhir</span>
                                <span class="text-lg font-extrabold text-brand-600" id="complete-total">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/70 px-5 py-3.5 sm:flex-row sm:justify-end sm:px-6">
                        <button type="button" data-modal-close class="btn btn-secondary btn-sm">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Selesaikan Sewa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
