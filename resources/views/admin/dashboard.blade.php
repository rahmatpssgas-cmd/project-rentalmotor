@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    @php
        $persenTersedia = $totalArmada > 0 ? round(($totalTersedia / $totalArmada) * 100) : 0;
        $persenDisewa = $totalArmada > 0 ? round(($totalDisewa / $totalArmada) * 100) : 0;
        $persenMaintenance = $totalArmada > 0 ? round(($totalMaintenance / $totalArmada) * 100) : 0;
    @endphp

    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-brand-600">Ringkasan</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Dashboard</h1>
            <p class="mt-2 text-sm text-slate-500">Pantau performa rental dan pesanan terbaru hari ini.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.motors.create') }}" class="btn btn-secondary btn-sm">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                Tambah Motor
            </a>
            <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="btn btn-primary btn-sm">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 3h8l4 4v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h3Z" /><path d="M8 3v5h8" /></svg>
                Pesanan Pending
            </a>
        </div>
    </div>

    <div class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total armada</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $totalArmada }}</p>
                    <p class="mt-1 text-xs text-slate-500">unit terdaftar</p>
                </div>
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-slate-900 text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="5.5" cy="17" r="3.5" /><circle cx="18.5" cy="17" r="3.5" /><path d="M5.5 17h4.2l3.1-6.2h3.1l2.6 6.2" /></svg>
                </span>
            </div>
            <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-3 text-[11px] font-semibold text-slate-500">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                {{ $totalTersedia }} tersedia
                <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                {{ $totalDisewa }} disewa
            </div>
        </div>

        <div class="card p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Unit tersedia</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-emerald-600">{{ $totalTersedia }}</p>
                    <p class="mt-1 text-xs text-slate-500">siap disewa hari ini</p>
                </div>
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                </span>
            </div>
            <div class="mt-4 border-t border-slate-100 pt-3 text-[11px] font-semibold text-slate-500">
                {{ $totalMaintenance }} unit sedang maintenance
            </div>
        </div>

        <div class="card p-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pesanan pending</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-amber-600">{{ $pesananPending }}</p>
                    <p class="mt-1 text-xs text-slate-500">menunggu verifikasi</p>
                </div>
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-100">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
                </span>
            </div>
            <div class="mt-4 border-t border-slate-100 pt-3 text-[11px] font-semibold text-slate-500">
                {{ $pesananBerjalan }} pesanan sedang aktif
            </div>
        </div>

        <div class="card overflow-hidden bg-slate-950 p-5 text-white">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total pendapatan</p>
                    <p class="mt-2 text-2xl font-extrabold tracking-tight text-white">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-400">dari {{ $totalSelesai }} sewa selesai</p>
                </div>
                <span class="grid h-11 w-11 place-items-center rounded-xl bg-brand-500 text-white shadow-lg shadow-brand-500/20">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="6" width="18" height="13" rx="3" /><path d="M3 10h18M8 15h3" /></svg>
                </span>
            </div>
            <div class="mt-4 border-t border-white/10 pt-3 text-[11px] font-semibold text-slate-400">
                Termasuk denda keterlambatan
            </div>
        </div>
    </div>

    <div class="mt-6 grid items-start gap-6 xl:grid-cols-[1.65fr_1fr]">
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Pesanan terbaru</h2>
                    <p class="mt-0.5 text-xs text-slate-400">Aktivitas pemesanan paling baru.</p>
                </div>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-brand-600 transition hover:text-brand-700">Lihat semua</a>
            </div>

            @if ($bookingTerbaru->isEmpty())
                <div class="px-6 py-14 text-center">
                    <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 3h8l4 4v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h3Z" /><path d="M8 3v5h8" /></svg>
                    </span>
                    <p class="mt-4 text-sm font-bold text-slate-800">Belum ada pesanan</p>
                    <p class="mt-1 text-xs text-slate-500">Pesanan dari pelanggan akan muncul di sini.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[680px]">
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
                            @foreach ($bookingTerbaru as $booking)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="table-td">
                                        <p class="font-bold text-slate-900">{{ $booking->nama_penyewa }}</p>
                                        <p class="mt-0.5 font-mono text-[10px] text-slate-400">{{ $booking->kode_booking }}</p>
                                    </td>
                                    <td class="table-td">
                                        <p class="font-semibold text-slate-700">{{ $booking->motor->nama_motor }}</p>
                                        <p class="mt-0.5 text-[11px] text-slate-400">{{ $booking->motor->plat_nomor }}</p>
                                    </td>
                                    <td class="table-td whitespace-nowrap">
                                        <p class="text-xs font-semibold text-slate-700">{{ $booking->tanggal_mulai->format('d/m/Y') }}</p>
                                        <p class="mt-0.5 text-[11px] text-slate-400">{{ $booking->durasi_hari }} hari</p>
                                    </td>
                                    <td class="table-td whitespace-nowrap font-bold text-slate-900">{{ $booking->total_harga_formatted }}</td>
                                    <td class="table-td"><x-booking-status-badge :status="$booking->status_booking" /></td>
                                    <td class="table-td text-right">
                                        <a href="{{ route('admin.bookings.index', ['cari' => $booking->kode_booking]) }}" class="inline-flex rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="card p-5">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Status armada</h2>
                        <p class="mt-0.5 text-xs text-slate-400">Komposisi unit saat ini.</p>
                    </div>
                    <a href="{{ route('admin.motors.index') }}" class="text-xs font-bold text-brand-600 transition hover:text-brand-700">Kelola</a>
                </div>

                <div class="mt-5 flex h-2.5 overflow-hidden rounded-full bg-slate-100">
                    <span class="bg-emerald-500" style="width: {{ $persenTersedia }}%"></span>
                    <span class="bg-amber-500" style="width: {{ $persenDisewa }}%"></span>
                    <span class="bg-slate-400" style="width: {{ $persenMaintenance }}%"></span>
                </div>

                <div class="mt-5 space-y-3">
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="flex items-center gap-2 font-semibold text-slate-600"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> Tersedia</span>
                        <span class="font-bold text-slate-900">{{ $totalTersedia }} <span class="text-xs font-semibold text-slate-400">({{ $persenTersedia }}%)</span></span>
                    </div>
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="flex items-center gap-2 font-semibold text-slate-600"><span class="h-2 w-2 rounded-full bg-amber-500"></span> Disewa</span>
                        <span class="font-bold text-slate-900">{{ $totalDisewa }} <span class="text-xs font-semibold text-slate-400">({{ $persenDisewa }}%)</span></span>
                    </div>
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="flex items-center gap-2 font-semibold text-slate-600"><span class="h-2 w-2 rounded-full bg-slate-400"></span> Maintenance</span>
                        <span class="font-bold text-slate-900">{{ $totalMaintenance }} <span class="text-xs font-semibold text-slate-400">({{ $persenMaintenance }}%)</span></span>
                    </div>
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Perlu diproses</h2>
                        <p class="mt-0.5 text-xs text-slate-400">{{ $pesananPending }} pesanan menunggu.</p>
                    </div>
                    @if ($pesananPending > 0)
                        <span class="badge bg-amber-50 text-amber-700 ring-1 ring-amber-200">{{ $pesananPending }}</span>
                    @endif
                </div>

                @if ($pesananMenunggu->isEmpty())
                    <div class="px-5 py-10 text-center">
                        <span class="mx-auto grid h-11 w-11 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                        </span>
                        <p class="mt-3 text-sm font-bold text-slate-800">Semua beres!</p>
                        <p class="mt-1 text-xs text-slate-500">Tidak ada pesanan yang menunggu verifikasi.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($pesananMenunggu as $booking)
                            <a href="{{ route('admin.bookings.index', ['cari' => $booking->kode_booking]) }}" class="flex items-center gap-3 px-5 py-3.5 transition hover:bg-slate-50">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-100">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-bold text-slate-900">{{ $booking->nama_penyewa }}</p>
                                    <p class="truncate text-[11px] text-slate-400">{{ $booking->motor->nama_motor }} · {{ $booking->durasi_hari }} hari</p>
                                </div>
                                <span class="shrink-0 text-xs font-bold text-slate-700">{{ $booking->total_harga_formatted }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
