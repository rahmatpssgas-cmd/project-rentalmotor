@props([
    'bare' => false,
])

@php
    $hasSuccess = session()->has('success');
    $hasError = session()->has('error');
    $hasValidationErrors = $errors->any();
@endphp

@if ($hasSuccess || $hasError || $hasValidationErrors)
    <div {{ $attributes->merge(['class' => $bare ? 'w-full space-y-3' : 'mx-auto w-full max-w-7xl px-4 pt-4 sm:px-6 lg:px-8']) }}>
        @if ($hasSuccess)
            <div data-flash data-flash-auto="true" class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800 shadow-sm transition duration-200">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path d="m8.5 12.5 2.5 2.5 4.5-5" />
                </svg>
                <p class="flex-1 font-medium">{{ session('success') }}</p>
                <button type="button" data-flash-close class="rounded-lg p-1 text-emerald-500 transition hover:bg-emerald-100 hover:text-emerald-700" aria-label="Tutup notifikasi">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
                </button>
            </div>
        @endif

        @if ($hasError)
            <div data-flash data-flash-auto="true" class="mt-3 flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800 shadow-sm transition duration-200">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7.5v5M12 16.5h.01" />
                </svg>
                <p class="flex-1 font-medium">{{ session('error') }}</p>
                <button type="button" data-flash-close class="rounded-lg p-1 text-red-500 transition hover:bg-red-100 hover:text-red-700" aria-label="Tutup notifikasi">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
                </button>
            </div>
        @endif

        @if ($hasValidationErrors)
            <div data-flash class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800 shadow-sm transition duration-200">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7.5v5M12 16.5h.01" />
                </svg>
                <div class="flex-1">
                    <p class="font-semibold">Ada data yang perlu diperiksa.</p>
                    <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" data-flash-close class="rounded-lg p-1 text-red-500 transition hover:bg-red-100 hover:text-red-700" aria-label="Tutup notifikasi">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
                </button>
            </div>
        @endif
    </div>
@endif
