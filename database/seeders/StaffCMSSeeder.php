<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Achievement;
use App\Models\CarouselSlide;

class StaffCMSSeeder extends Seeder
{
    public function run()
    {
        // Products
        Product::create([
            'title' => 'Smart Attendance System',
            'category' => 'fyp',
            'date' => 'February 2025',
            'description' => 'Automated attendance system using facial recognition.',
            'full_description' => 'This project implements a robust facial recognition system to automate student attendance...',
            'image' => 'https://images.unsplash.com/photo-1555255707-c07966088b7b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80',
            'researcher' => 'Dr. Sarah Johnson',
            'researcher_initials' => 'SJ',
            'technologies' => ['Python', 'OpenCV', 'React'],
            'status' => 'Completed',
            'demo_link' => '#',
            'github_link' => '#'
        ]);

        Product::create([
            'title' => 'IoT Smart Home Security',
            'category' => 'fyp',
            'date' => 'January 2025',
            'description' => 'Smart home security system using IoT sensors and mobile app control.',
            'full_description' => 'An integrated IoT solution for home security...',
            'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=2071&q=80',
            'researcher' => 'Dr. Rajesh Kumar',
            'researcher_initials' => 'RK',
            'technologies' => ['IoT', 'Arduino', 'Flutter'],
            'status' => 'In Progress'
        ]);

        // Achievements
        Achievement::create([
            'title' => 'Best Research Paper Award',
            'date' => 'March 15, 2024',
            'description' => 'Awarded for exceptional research contribution...',
            'full_description' => 'This prestigious award recognizes lecturers...',
            'image' => 'https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            'recipients' => ['Dr. Sarah Johnson', 'Prof. Michael Chen'],
            'page_url' => '#'
        ]);

        Achievement::create([
            'title' => 'Excellence in Teaching Award',
            'date' => 'April 22, 2024',
            'description' => 'Recognized for outstanding dedication...',
            'full_description' => 'The Excellence in Teaching Award honors lecturers...',
            'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            'recipients' => ['Dr. Emily Wilson'],
            'page_url' => '#'
        ]);

        // Carousel Slides
        CarouselSlide::create([
            'title' => 'Advanced AI in Healthcare',
            'text' => 'Revolutionizing patient care through predictive analytics...',
            'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80',
            'link' => '#'
        ]);

        CarouselSlide::create([
            'title' => 'Sustainable Smart Cities',
            'text' => 'Developing eco-friendly infrastructure solutions...',
            'image' => 'https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?auto=format&fit=crop&w=1600&q=80',
            'link' => '#'
        ]);
    }
}
