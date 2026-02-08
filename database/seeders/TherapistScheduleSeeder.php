<?php

namespace Database\Seeders;

use App\Models\Therapist;
use App\Models\TherapistSchedule;
use Illuminate\Database\Seeder;

class TherapistScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $therapists = Therapist::all();
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        foreach ($therapists as $therapist) {
            foreach ($days as $day) {
                // Libur di hari Minggu untuk terapis tertentu
                if ($day === 'Minggu' && $therapist->id % 2 !== 0) {
                    continue;
                }

                TherapistSchedule::create([
                    'therapist_id' => $therapist->id,
                    'day' => $day,
                    'start_time' => '09:00:00',
                    'end_time' => '18:00:00',
                ]);
            }
        }
    }
}
