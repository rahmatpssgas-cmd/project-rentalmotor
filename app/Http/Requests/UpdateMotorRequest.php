<?php

namespace App\Http\Requests;

use App\Models\Motor;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMotorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Normalize the plate number before validation.
     */
    protected function prepareForValidation(): void
    {
        $platNomor = strtoupper(preg_replace('/\s+/', ' ', trim((string) $this->input('plat_nomor'))) ?? '');

        $this->merge(['plat_nomor' => $platNomor]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $motor = $this->route('motor');
        $motorId = $motor instanceof Motor ? $motor->id : $motor;

        return [
            'nama_motor' => ['required', 'string', 'min:3', 'max:100'],
            'merk' => ['required', 'string', 'min:2', 'max:50'],
            'plat_nomor' => [
                'required',
                'string',
                'max:15',
                'regex:/^[A-Z]{1,2}\s?\d{1,4}\s?[A-Z]{1,3}$/',
                Rule::unique('motors', 'plat_nomor')->ignore($motorId),
            ],
            'transmisi' => ['required', Rule::in(Motor::DAFTAR_TRANSMISI)],
            'cc' => ['required', 'integer', 'min:50', 'max:3000'],
            'harga_per_hari' => ['required', 'integer', 'min:10000', 'max:10000000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(array_keys(Motor::DAFTAR_STATUS))],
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
            'nama_motor.required' => 'Nama motor wajib diisi.',
            'merk.required' => 'Merk motor wajib diisi.',
            'plat_nomor.required' => 'Plat nomor wajib diisi.',
            'plat_nomor.unique' => 'Plat nomor sudah terdaftar pada unit lain.',
            'plat_nomor.regex' => 'Format plat nomor tidak valid. Contoh: B 1234 XYZ.',
            'transmisi.required' => 'Jenis transmisi wajib dipilih.',
            'transmisi.in' => 'Jenis transmisi tidak tersedia.',
            'cc.required' => 'Kapasitas mesin wajib diisi.',
            'cc.integer' => 'Kapasitas mesin harus berupa angka.',
            'harga_per_hari.required' => 'Harga sewa per hari wajib diisi.',
            'harga_per_hari.integer' => 'Harga sewa harus berupa angka.',
            'harga_per_hari.min' => 'Harga sewa minimal Rp 10.000 per hari.',
            'foto.image' => 'Foto motor harus berupa gambar.',
            'foto.mimes' => 'Foto motor harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto motor maksimal 4 MB.',
            'status.required' => 'Status unit wajib dipilih.',
            'status.in' => 'Status unit tidak tersedia.',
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
            'nama_motor' => 'nama motor',
            'plat_nomor' => 'plat nomor',
            'harga_per_hari' => 'harga per hari',
            'deskripsi' => 'deskripsi',
        ];
    }
}
