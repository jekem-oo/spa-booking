<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Massage Tradisional',
                'description' => 'Pijat tradisional Indonesia yang membantu merilekskan otot dan meningkatkan sirkulasi darah. Cocok untuk menghilangkan pegal dan lelah setelah beraktivitas.',
                'duration' => 60,
                'price' => 150000,
            ],
            [
                'name' => 'Aromatherapy Massage',
                'description' => 'Pijat dengan menggunakan minyak esensial aromaterapi yang menenangkan pikiran dan tubuh. Membantu mengurangi stres dan kecemasan.',
                'duration' => 90,
                'price' => 250000,
            ],
            [
                'name' => 'Hot Stone Massage',
                'description' => 'Terapi pijat menggunakan batu vulkanik yang dipanaskan untuk merilekskan otot yang tegang dan meningkatkan sirkulasi darah.',
                'duration' => 90,
                'price' => 300000,
            ],
            [
                'name' => 'Body Scrub',
                'description' => 'Perawatan eksfoliasi seluruh tubuh untuk mengangkat sel kulit mati dan membuat kulit lebih halus dan berseri.',
                'duration' => 60,
                'price' => 200000,
            ],
            [
                'name' => 'Facial Treatment',
                'description' => 'Perawatan wajah lengkap yang mencakup pembersihan, eksfoliasi, masker, dan pelembab untuk kulit yang sehat dan bercahaya.',
                'duration' => 75,
                'price' => 180000,
            ],
            [
                'name' => 'Refleksi Kaki',
                'description' => 'Teknik pijat khusus pada titik-titik refleksi di kaki yang terhubung dengan organ-organ tubuh untuk meningkatkan kesehatan secara keseluruhan.',
                'duration' => 45,
                'price' => 120000,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
