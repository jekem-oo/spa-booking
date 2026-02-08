<?php

namespace Database\Seeders;

use App\Models\Therapist;
use App\Models\User;
use Illuminate\Database\Seeder;

class TherapistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $therapistUsers = User::where('role', 'therapist')->get();

        $specializations = [
            'Massage Tradisional & Refleksi',
            'Aromatherapy & Spa Treatment',
            'Hot Stone & Deep Tissue Massage',
        ];

        $phones = [
            '081234567890',
            '081234567891',
            '081234567892',
        ];

        $bios = [
            'Terapis berpengalaman dengan sertifikasi massage tradisional. Ahli dalam teknik pijat Nusantara dan refleksi kaki.',
            'Spesialis aromatherapy dengan pengalaman 5 tahun. Terlatih dalam berbagai teknik relaksasi dan perawatan spa.',
            'Ahli dalam hot stone massage dan deep tissue therapy. Memiliki pemahaman mendalam tentang anatomi tubuh.',
        ];

        foreach ($therapistUsers as $index => $user) {
            Therapist::create([
                'user_id' => $user->id,
                'specialization' => $specializations[$index],
                'phone' => $phones[$index],
                'bio' => $bios[$index],
                'is_active' => true,
            ]);
        }
    }
}
