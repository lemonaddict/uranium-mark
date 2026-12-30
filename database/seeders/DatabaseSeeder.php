<?php

namespace Database\Seeders;

use App\Models\DoseLog;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $ppr = User::factory()->ppr()->create([
            'name' => 'PPR Admin',
            'email' => 'ppr@example.com',
            'nip' => 'NIP-PPR-001',
            'department' => 'Keselamatan Radiasi',
        ]);

        $staffA = User::factory()->staff()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'nip' => 'NIP-STAFF-001',
            'department' => 'Radiologi',
            'dose_limit_msv' => 20.000,
        ]);

        $staffB = User::factory()->staff()->create([
            'name' => 'Siti Rahayu',
            'email' => 'siti@example.com',
            'nip' => 'NIP-STAFF-002',
            'department' => 'Radioterapi',
            'dose_limit_msv' => 20.000,
        ]);

        $staffC = User::factory()->staff()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
            'nip' => 'NIP-STAFF-003',
            'department' => 'Nuklir Medik',
            'dose_limit_msv' => 20.000,
        ]);

        // Budi: moderate dose this year
        foreach ([1.2, 0.8, 1.5, 2.0, 1.1] as $i => $dose) {
            DoseLog::factory()->create([
                'user_id' => $staffA->id,
                'recorded_by' => $ppr->id,
                'log_date' => now()->startOfYear()->addMonths($i)->addDays(3),
                'dose_msv' => $dose,
            ]);
        }

        // Siti: near limit (warning)
        foreach ([3.5, 4.0, 3.2, 3.8, 2.5] as $i => $dose) {
            DoseLog::factory()->create([
                'user_id' => $staffB->id,
                'recorded_by' => $ppr->id,
                'log_date' => now()->startOfYear()->addMonths($i)->addDays(5),
                'dose_msv' => $dose,
            ]);
        }

        // Andi: over limit (danger)
        foreach ([4.5, 5.0, 4.2, 4.0, 3.5] as $i => $dose) {
            DoseLog::factory()->create([
                'user_id' => $staffC->id,
                'recorded_by' => $ppr->id,
                'log_date' => now()->startOfYear()->addMonths($i)->addDays(10),
                'dose_msv' => $dose,
            ]);
        }
    }
}
