<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CarouselSlide;

class CarouselSlideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Clear existing slides to avoid duplicates for this sample injection
        // Remove this line if you want to append instead of replace
        // CarouselSlide::truncate(); 

        $slides = [
            [
                'title' => 'Tahniah! Anugerah Emas ITEX 2024',
                'text' => 'Pasukan penyelidik FTMK berjaya merangkul pingat emas dengan inovasi AI terbaru.',
                'image' => 'images/carousel/AI.jpg',
                'link' => '/staff/achievements', // Hardcoded path or use route() if careful
            ],
            [
                'title' => 'Sistem Pertanian Pintar IoT',
                'text' => 'Inovasi terkini yang membantu meningkatkan hasil tanaman menggunakan teknologi sensor pintar.',
                'image' => 'images/carousel/Smart_agriculture.jpg',
                'link' => '/staff/products',
            ],
            [
                'title' => 'Geran Penyelidikan FRGS Dibuka',
                'text' => 'Tarikh tutup permohonan pada 20 Februari. Hantar proposal anda segera.',
                'image' => 'images/mainPicUTeM.jpg',
                'link' => '#',
            ]
        ];

        foreach ($slides as $slide) {
            CarouselSlide::updateOrCreate(
                ['title' => $slide['title']], // Check by title to avoid growing duplicates on re-runs
                $slide
            );
        }
    }
}
