@php
    $isEdit = $motor->exists;
@endphp

<div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-brand-600">
            <a href="{{ route('admin.motors.index') }}" class="transition hover:text-brand-700">Armada</a>
            <span class="text-brand-300">/</span>
            <span>{{ $isEdit ? 'Edit' : 'Tambah' }}</span>
        </div>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ $title }}</h1>
        <p class="mt-2 text-sm text-slate-500">{{ $description }}</p>
    </div>
    <a href="{{ route('admin.motors.index') }}" class="btn btn-secondary btn-sm w-fit">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6" /></svg>
        Kembali
    </a>
</div>

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="mt-7 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="space-y-6">
        <section class="card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h2 class="text-base font-extrabold text-slate-900">Informasi unit</h2>
                <p class="mt-0.5 text-xs text-slate-400">Data utama yang tampil pada katalog pelanggan.</p>
            </div>

            <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                <div>
                    <label for="nama_motor" class="form-label">Nama motor <span class="text-red-500">*</span></label>
                    <input id="nama_motor" name="nama_motor" type="text" value="{{ old('nama_motor', $motor->nama_motor) }}" required placeholder="Contoh: Honda Vario 125" class="form-input @error('nama_motor') input-error @enderror">
                    @error('nama_motor')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="merk" class="form-label">Merk <span class="text-red-500">*</span></label>
                    <input id="merk" name="merk" type="text" value="{{ old('merk', $motor->merk) }}" required placeholder="Contoh: Honda" class="form-input @error('merk') input-error @enderror">
                    @error('merk')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="plat_nomor" class="form-label">Plat nomor <span class="text-red-500">*</span></label>
                    <input id="plat_nomor" name="plat_nomor" type="text" value="{{ old('plat_nomor', $motor->plat_nomor) }}" required data-uppercase placeholder="B 1234 XYZ" class="form-input font-mono uppercase tracking-wider @error('plat_nomor') input-error @enderror">
                    @error('plat_nomor')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @else
                        <p class="mt-1.5 text-[11px] text-slate-400">Format: kode wilayah, nomor, dan seri. Contoh: B 1234 XYZ.</p>
                    @enderror
                </div>

                <div>
                    <label for="transmisi" class="form-label">Transmisi <span class="text-red-500">*</span></label>
                    <select id="transmisi" name="transmisi" required class="form-select @error('transmisi') input-error @enderror">
                        @foreach (\App\Models\Motor::DAFTAR_TRANSMISI as $jenisTransmisi)
                            <option value="{{ $jenisTransmisi }}" @selected(old('transmisi', $motor->transmisi ?: 'Matic') === $jenisTransmisi)>{{ $jenisTransmisi }}</option>
                        @endforeach
                    </select>
                    @error('transmisi')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="cc" class="form-label">Kapasitas mesin (cc) <span class="text-red-500">*</span></label>
                    <input id="cc" name="cc" type="number" value="{{ old('cc', $motor->cc) }}" required min="50" max="3000" step="1" placeholder="125" class="form-input @error('cc') input-error @enderror">
                    @error('cc')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="harga_per_hari" class="form-label">Harga sewa per hari <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-semibold text-slate-400">Rp</span>
                        <input id="harga_per_hari" name="harga_per_hari" type="number" value="{{ old('harga_per_hari', $motor->harga_per_hari) }}" required min="10000" max="10000000" step="1000" placeholder="75000" class="form-input pl-11 @error('harga_per_hari') input-error @enderror">
                    </div>
                    @error('harga_per_hari')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="deskripsi" class="form-label">Deskripsi unit</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="1000" placeholder="Tuliskan kondisi, kelengkapan, atau keunggulan unit..." class="form-textarea @error('deskripsi') input-error @enderror">{{ old('deskripsi', $motor->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <section class="card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h2 class="text-base font-extrabold text-slate-900">Status ketersediaan</h2>
                <p class="mt-0.5 text-xs text-slate-400">Status ini menentukan apakah unit bisa dipesan pelanggan.</p>
            </div>
            <div class="p-5 sm:p-6">
                <label for="status" class="form-label">Status unit <span class="text-red-500">*</span></label>
                <select id="status" name="status" required class="form-select @error('status') input-error @enderror">
                    @foreach (\App\Models\Motor::DAFTAR_STATUS as $key => $label)
                        <option value="{{ $key }}" @selected(old('status', $motor->status ?: \App\Models\Motor::STATUS_TERSEDIA) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
                <div class="mt-4 grid gap-2 rounded-xl bg-slate-50 p-3 text-[11px] leading-relaxed text-slate-500">
                    <p><span class="font-bold text-emerald-600">Tersedia</span> — unit dapat dipesan pelanggan.</p>
                    <p><span class="font-bold text-amber-600">Disewa</span> — unit sedang digunakan penyewa.</p>
                    <p><span class="font-bold text-slate-600">Maintenance</span> — unit sedang diperbaiki dan tidak dapat dipesan.</p>
                </div>
            </div>
        </section>
    </div>

    <aside class="space-y-6 lg:sticky lg:top-24">
        <section class="card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-base font-extrabold text-slate-900">Foto motor</h2>
                <p class="mt-0.5 text-xs text-slate-400">Gunakan foto lanskap yang terang.</p>
            </div>
            <div class="p-5">
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                    <img id="foto-preview" src="{{ $motor->foto_url }}" alt="Pratinjau foto motor" class="aspect-[4/3] w-full object-cover">
                </div>

                <label for="foto" class="btn btn-secondary btn-sm mt-3 w-full cursor-pointer">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h3l2-2h6l2 2h3v12H4V7Z" /><circle cx="12" cy="13" r="3.5" /></svg>
                    {{ $isEdit ? 'Ganti Foto' : 'Pilih Foto' }}
                </label>
                <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" data-file-input data-preview="foto-preview">
                <p class="mt-2 text-center text-[11px] text-slate-400">JPG, PNG, WEBP · maks. 4 MB</p>
                @error('foto')
                    <p class="mt-1.5 text-center text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </section>

        <section class="card p-5">
            <h2 class="text-sm font-extrabold text-slate-900">Simpan perubahan</h2>
            <p class="mt-1 text-xs leading-relaxed text-slate-500">Pastikan seluruh data sudah benar sebelum menyimpan.</p>
            <button type="submit" class="btn btn-primary mt-4 w-full">{{ $submitLabel }}</button>
            <a href="{{ route('admin.motors.index') }}" class="btn btn-secondary mt-2 w-full">Batal</a>
        </section>
    </aside>
</form>
