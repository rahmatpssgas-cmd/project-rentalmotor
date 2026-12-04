<?php

namespace Database\Factories;

use App\Models\Motor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Motor>
 */
class MotorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $namaMotor = fake()->randomElement([
            'Honda Vario 125',
            'Yamaha NMAX 155',
            'Honda PCX 160',
            'Honda Beat',
            'Yamaha Aerox 155',
            'Honda Scoopy',
            'Yamaha Jupiter Z1',
            'Honda Revo Fit',
        ]);

        return [
            'nama_motor' => $namaMotor,
            'merk' => str_contains($namaMotor, 'Yamaha') ? 'Yamaha' : 'Honda',
            'plat_nomor' => strtoupper(fake()->unique()->bothify('B #### ???')),
            'transmisi' => fake()->randomElement(Motor::DAFTAR_TRANSMISI),
            'cc' => fake()->randomElement([110, 125, 150, 155, 160]),
            'harga_per_hari' => fake()->randomElement([65000, 75000, 85000, 95000, 115000, 135000]),
            'foto' => fake()->randomElement([
                'images/motors/honda-vario.jpg',
                'images/motors/yamaha-nmax.jpg',
                'images/motors/honda-pcx.jpg',
                'images/motors/honda-beat.jpg',
                'images/motors/yamaha-aerox.jpg',
                'images/motors/honda-scoopy.jpg',
                'images/motors/yamaha-jupiter.jpg',
                'images/motors/honda-revo.jpg',
            ]),
            'deskripsi' => fake()->sentence(12),
            'status' => Motor::STATUS_TERSEDIA,
        ];
    }

    public function disewa(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Motor::STATUS_DISEWA,
        ]);
    }

    public function maintenance(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Motor::STATUS_MAINTENANCE,
        ]);
    }
}
