@extends('layouts.admin')

@section('title', 'Manajemen Motor')

@section('content')
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-brand-600">Armada</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">Manajemen Motor</h1>
            <p class="mt-2 text-sm text-slate-500">Kelola data unit, foto, harga sewa, dan status ketersediaan.</p>
        </div>
        <a href="{{ route('admin.motors.create') }}" class="btn btn-primary btn-sm w-fit">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
            Tambah Motor
        </a>
    </div>

    <div class="mt-7 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ([
            ['label' => 'Total armada', 'value' => $totalArmada, 'class' => 'text-slate-900', 'dot' => 'bg-slate-900'],
            ['label' => 'Tersedia', 'value' => $totalTersedia, 'class' => 'text-emerald-600', 'dot' => 'bg-emerald-500'],
            ['label' => 'Disewa', 'value' => $totalDisewa, 'class' => 'text-amber-600', 'dot' => 'bg-amber-500'],
            ['label' => 'Maintenance', 'value' => $totalMaintenance, 'class' => 'text-slate-500', 'dot' => 'bg-slate-400'],
        ] as $stat)
            <div class="card p-4 sm:p-5">
                <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                    <span class="h-1.5 w-1.5 rounded-full {{ $stat['dot'] }}"></span>
                    {{ $stat['label'] }}
                </div>
                <p class="mt-2 text-2xl font-extrabold {{ $stat['class'] }}">{{ $stat['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="card mt-6 p-4 sm:p-5">
        <form method="GET" action="{{ route('admin.motors.index') }}" class="flex flex-col gap-3 sm:flex-row">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-3.5-3.5" /></svg>
                </span>
                <input type="search" name="cari" value="{{ $pencarian }}" placeholder="Cari nama motor, merk, atau plat nomor..." class="form-input pl-11" aria-label="Cari motor">
            </div>
            <div class="sm:w-48">
                <select name="status" class="form-select" aria-label="Filter status">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Motor::DAFTAR_STATUS as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary flex-1 sm:flex-none">Terapkan</button>
                @if ($pencarian !== '' || $status !== '')
                    <a href="{{ route('admin.motors.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card mt-6 overflow-hidden">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Daftar unit</h2>
                <p class="mt-0.5 text-xs text-slate-400">{{ $motors->total() }} unit ditemukan.</p>
            </div>
            <span class="hidden rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-500 sm:inline-flex">Halaman {{ $motors->currentPage() }}</span>
        </div>

        @if ($motors->isEmpty())
            <div class="px-6 py-16 text-center">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="5.5" cy="17" r="3.5" /><circle cx="18.5" cy="17" r="3.5" /><path d="M5.5 17h4.2l3.1-6.2h3.1l2.6 6.2" /></svg>
                </span>
                <h3 class="mt-5 text-lg font-extrabold text-slate-900">Belum ada unit yang cocok</h3>
                <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">Ubah kata kunci pencarian atau tambahkan unit baru ke armada.</p>
                <a href="{{ route('admin.motors.create') }}" class="btn btn-primary mt-6">Tambah Motor</a>
            </div>
        @else
            <div class="hidden overflow-x-auto lg:block">
                <table class="w-full min-w-[900px]">
                    <thead class="bg-slate-50/70">
                        <tr>
                            <th class="table-th">Unit</th>
                            <th class="table-th">Spesifikasi</th>
                            <th class="table-th">Harga / hari</th>
                            <th class="table-th">Status unit</th>
                            <th class="table-th">Pesanan</th>
                            <th class="table-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($motors as $motor)
                            <tr class="transition hover:bg-slate-50/60">
                                <td class="table-td">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $motor->foto_url }}" alt="Foto {{ $motor->nama_motor }}" class="h-12 w-14 rounded-xl object-cover ring-1 ring-slate-200" onerror="this.onerror=null;this.src='{{ asset('images/motor-placeholder.svg') }}';">
                                        <div class="min-w-0">
                                            <p class="truncate font-bold text-slate-900">{{ $motor->nama_motor }}</p>
                                            <p class="mt-0.5 text-[11px] font-semibold text-slate-400">{{ $motor->plat_nomor }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-td">
                                    <p class="font-semibold text-slate-700">{{ $motor->transmisi }}</p>
                                    <p class="mt-0.5 text-[11px] text-slate-400">{{ $motor->cc }} cc · {{ $motor->merk }}</p>
                                </td>
                                <td class="table-td whitespace-nowrap font-bold text-slate-900">{{ $motor->harga_per_hari_formatted }}</td>
                                <td class="table-td">
                                    <form method="POST" action="{{ route('admin.motors.status', $motor) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-700 shadow-sm transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20" aria-label="Ubah status {{ $motor->nama_motor }}">
                                            @foreach (\App\Models\Motor::DAFTAR_STATUS as $key => $label)
                                                <option value="{{ $key }}" @selected($motor->status === $key)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="table-td">
                                    <span class="inline-flex min-w-9 items-center justify-center rounded-lg bg-slate-100 px-2 py-1 text-xs font-bold text-slate-600">{{ $motor->bookings_count }}</span>
                                </td>
                                <td class="table-td">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.motors.edit', $motor) }}" class="rounded-lg border border-slate-200 bg-white p-2 text-slate-500 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-600" title="Edit unit" aria-label="Edit {{ $motor->nama_motor }}">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 16-.8 4.8L8 20l11-11-4-4L4 16Z" /><path d="m13.5 6.5 4 4" /></svg>
                                        </a>

                                        @if ($motor->bookings_count === 0)
                                            <form method="POST" action="{{ route('admin.motors.destroy', $motor) }}" data-confirm="Hapus unit {{ $motor->nama_motor }}? Tindakan ini tidak dapat dibatalkan.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-slate-200 bg-white p-2 text-slate-500 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600" title="Hapus unit" aria-label="Hapus {{ $motor->nama_motor }}">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" /></svg>
                                                </button>
                                            </form>
                                        @else
                                            <span class="cursor-not-allowed rounded-lg border border-slate-100 bg-slate-50 p-2 text-slate-300" title="Tidak dapat dihapus karena memiliki riwayat pesanan">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" /></svg>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="divide-y divide-slate-100 lg:hidden">
                @foreach ($motors as $motor)
                    <div class="p-4">
                        <div class="flex gap-3">
                            <img src="{{ $motor->foto_url }}" alt="Foto {{ $motor->nama_motor }}" class="h-16 w-20 rounded-xl object-cover ring-1 ring-slate-200" onerror="this.onerror=null;this.src='{{ asset('images/motor-placeholder.svg') }}';">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $motor->nama_motor }}</p>
                                        <p class="mt-0.5 text-[11px] font-semibold text-slate-400">{{ $motor->plat_nomor }}</p>
                                    </div>
                                    <x-motor-status-badge :status="$motor->status" />
                                </div>
                                <p class="mt-2 text-xs text-slate-500">{{ $motor->transmisi }} · {{ $motor->cc }} cc · {{ $motor->merk }}</p>
                            </div>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center justify-between gap-3 rounded-xl bg-slate-50 p-3">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Harga / hari</p>
                                <p class="text-sm font-extrabold text-slate-900">{{ $motor->harga_per_hari_formatted }}</p>
                            </div>
                            <form method="POST" action="{{ route('admin.motors.status', $motor) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="cursor-pointer rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-700" aria-label="Ubah status {{ $motor->nama_motor }}">
                                    @foreach (\App\Models\Motor::DAFTAR_STATUS as $key => $label)
                                        <option value="{{ $key }}" @selected($motor->status === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>

                        <div class="mt-3 flex gap-2">
                            <a href="{{ route('admin.motors.edit', $motor) }}" class="btn btn-secondary btn-sm flex-1">Edit Unit</a>
                            @if ($motor->bookings_count === 0)
                                <form method="POST" action="{{ route('admin.motors.destroy', $motor) }}" data-confirm="Hapus unit {{ $motor->nama_motor }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($motors->hasPages())
                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $motors->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
