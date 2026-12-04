@props(['status', 'label' => null])

@php
    $classes = match ($status) {
        'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'disetujui' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'berjalan' => 'bg-indigo-50 text-indigo-700 ring-indigo-200',
        'selesai' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'ditolak' => 'bg-red-50 text-red-700 ring-red-200',
        default => 'bg-slate-100 text-slate-600 ring-slate-200',
    };

    $text = $label ?? (\App\Models\Booking::DAFTAR_STATUS[$status] ?? ucfirst($status));
@endphp

<span {{ $attributes->merge(['class' => 'badge ring-1 '.$classes]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    {{ $text }}
</span>
