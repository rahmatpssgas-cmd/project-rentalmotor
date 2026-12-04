<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize the WhatsApp number before validation.
     */
    protected function prepareForValidation(): void
    {
        $noWa = preg_replace('/\D+/', '', (string) $this->input('no_wa')) ?? '';

        if (str_starts_with($noWa, '62')) {
            $noWa = '0'.substr($noWa, 2);
        } elseif (str_starts_with($noWa, '8')) {
            $noWa = '0'.$noWa;
        }

        $this->merge(['no_wa' => $noWa]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_penyewa' => ['required', 'string', 'min:3', 'max:100'],
            'no_wa' => ['required', 'string', 'regex:/^08[1-9][0-9]{7,11}$/'],
            'alamat' => ['required', 'string', 'min:10', 'max:500'],
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'opsi_antar' => ['nullable', 'boolean'],
            'metode_pembayaran' => ['required', Rule::in(Booking::DAFTAR_METODE_PEMBAYARAN)],
            'foto_ktp' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'foto_sim' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_penyewa.required' => 'Nama lengkap penyewa wajib diisi.',
            'nama_penyewa.min' => 'Nama lengkap minimal 3 karakter.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'no_wa.regex' => 'Format nomor WhatsApp tidak valid. Contoh: 081234567890.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'alamat.min' => 'Alamat terlalu singkat, mohon lengkapi minimal 10 karakter.',
            'tanggal_mulai.required' => 'Tanggal mulai sewa wajib dipilih.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai sewa tidak boleh sebelum hari ini.',
            'tanggal_selesai.required' => 'Tanggal selesai sewa wajib dipilih.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'metode_pembayaran.required' => 'Silakan pilih metode pembayaran.',
            'metode_pembayaran.in' => 'Metode pembayaran yang dipilih tidak tersedia.',
            'foto_ktp.required' => 'Foto KTP wajib diunggah.',
            'foto_ktp.image' => 'Foto KTP harus berupa gambar.',
            'foto_ktp.mimes' => 'Foto KTP harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto_ktp.max' => 'Ukuran foto KTP maksimal 4 MB.',
            'foto_sim.required' => 'Foto SIM wajib diunggah.',
            'foto_sim.image' => 'Foto SIM harus berupa gambar.',
            'foto_sim.mimes' => 'Foto SIM harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto_sim.max' => 'Ukuran foto SIM maksimal 4 MB.',
        ];
    }

    /**
     * Get custom attribute names.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_penyewa' => 'nama lengkap',
            'no_wa' => 'nomor WhatsApp',
            'alamat' => 'alamat lengkap',
            'tanggal_mulai' => 'tanggal mulai',
            'tanggal_selesai' => 'tanggal selesai',
            'metode_pembayaran' => 'metode pembayaran',
            'foto_ktp' => 'foto KTP',
            'foto_sim' => 'foto SIM',
        ];
    }
}
