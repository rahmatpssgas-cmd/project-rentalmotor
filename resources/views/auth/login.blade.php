@extends('layouts.auth')

@section('title', 'Masuk Admin')

@section('content')
    <div class="rounded-3xl border border-slate-200/80 bg-white p-7 shadow-xl shadow-slate-900/5 sm:p-9">
        <div class="mb-7">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Masuk ke Dashboard</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">Gunakan akun administrator untuk mengelola armada dan pesanan.</p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="form-label">Alamat email</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3" /><path d="m4 7 8 6 8-6" /></svg>
                    </span>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com" class="form-input pl-11 @error('email') input-error @enderror">
                </div>
                @error('email')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between gap-3">
                    <label for="password" class="form-label mb-0">Kata sandi</label>
                    <span class="text-[11px] font-medium text-slate-400">Minimal 8 karakter</span>
                </div>
                <div class="relative mt-1.5">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2.5" /><path d="M8 10V7a4 4 0 0 1 8 0v3" /></svg>
                    </span>
                    <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="form-input pl-11 @error('password') input-error @enderror">
                </div>
                @error('password')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label for="remember" class="flex cursor-pointer items-center gap-2.5 text-sm font-medium text-slate-600">
                <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-slate-300 text-brand-500 focus:ring-brand-500/30">
                Ingat saya di perangkat ini
            </label>

            <button type="submit" class="btn btn-primary w-full">
                Masuk Dashboard
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
            </button>
        </form>

        @if (app()->environment('local') && filled(config('rental.admin_password')))
            <div class="mt-7 rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Akun demo</p>
                <div class="mt-2 space-y-1 text-xs text-slate-600">
                    <p>Email: <span class="font-semibold text-slate-800">{{ config('rental.admin_email') }}</span></p>
                    <p>Password: <span class="font-semibold text-slate-800">{{ config('rental.admin_password') }}</span></p>
                </div>
            </div>
        @endif
    </div>
@endsection
