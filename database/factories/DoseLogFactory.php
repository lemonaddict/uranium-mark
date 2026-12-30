<?php

namespace Database\Factories;

use App\Models\DoseLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DoseLog>
 */
class DoseLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'recorded_by' => User::factory()->ppr(),
            'log_date' => fake()->dateTimeBetween('-6 months', 'now'),
            'dose_msv' => fake()->randomFloat(3, 0.05, 2.5),
            'activity' => fake()->randomElement([
                'Pemeriksaan rutin radiografi',
                'Prosedur CT Scan',
                'Radioterapi pasien',
                'Penanganan sumber radioaktif',
                'Inspeksi area radiasi',
                'Kalibrasi alat monitoring',
            ]),
            'location' => fake()->randomElement(['Ruang Radiologi', 'Ruang CT', 'Ruang Radioterapi', 'Lab Nuklir', 'Gudang Sumber']),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
