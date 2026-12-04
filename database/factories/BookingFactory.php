<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Motor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tanggalMulai = now()->addDays(fake()->numberBetween(1, 10));
        $durasi = fake()->numberBetween(1, 5);
        $hargaPerHari = fake()->randomElement([65000, 75000, 85000, 100000, 120000]);
        $opsiAntar = fake()->boolean(40);
        $biayaAntar = $opsiAntar ? 25000 : 0;

        return [
            'motor_id' => Motor::factory(),
            'nama_penyewa' => fake()->name(),
            'no_wa' => '08'.fake()->numerify('##########'),
            'alamat' => fake()->address(),
            'tanggal_mulai' => $tanggalMulai->toDateString(),
            'tanggal_selesai' => $tanggalMulai->copy()->addDays($durasi - 1)->toDateString(),
            'durasi_hari' => $durasi,
            'opsi_antar' => $opsiAntar,
            'biaya_antar' => $biayaAntar,
            'total_harga' => ($hargaPerHari * $durasi) + $biayaAntar,
            'foto_ktp' => 'images/ktp-placeholder.svg',
            'foto_sim' => 'images/sim-placeholder.svg',
            'metode_pembayaran' => fake()->randomElement(Booking::DAFTAR_METODE_PEMBAYARAN),
            'status_booking' => Booking::STATUS_PENDING,
            'denda_keterlambatan' => 0,
        ];
    }

    public function disetujui(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status_booking' => Booking::STATUS_DISETUJUI,
        ]);
    }

    public function selesai(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status_booking' => Booking::STATUS_SELESAI,
        ]);
    }
}
