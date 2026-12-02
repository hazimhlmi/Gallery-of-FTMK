<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Achievement;

class ProjectsAchievementsSeeder extends Seeder
{
    public function run()
    {
        // Products (from hometest.blade.php)
        $products = [
            [
                'title' => 'Smart Attendance System',
                'category' => 'fyp',
                'date' => 'February 2025',
                'description' => 'Automated attendance system using facial recognition.',
                'full_description' => 'Automated attendance system using facial recognition technology to streamline the attendance marking process in classrooms and offices.',
                'image' => 'https://images.unsplash.com/photo-1555255707-c07966088b7b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80',
                'researcher' => 'Dr. Sarah Johnson',
                'researcher_initials' => 'SJ',
                'technologies' => ['Python', 'OpenCV', 'Face Recognition'], // Added placeholder techs
                'demo_link' => '#',
                'github_link' => '#',
                'status' => 'Active',
                'link' => 'store_product.product-1' // storing route name or path
            ],
            [
                'title' => 'E-Learning Platform with Live Coding',
                'category' => 'fyp',
                'date' => 'January 2025',
                'description' => 'Interactive e-learning platform for teaching programming languages with real-time code execution.',
                'full_description' => 'An interactive e-learning platform designed to teach programming languages effectively by allowing users to write and execute code in real-time within the browser.',
                'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2022&q=80',
                'researcher' => 'Prof. Dr. Lim Wei Chen',
                'researcher_initials' => 'LW',
                'technologies' => ['React', 'Node.js', 'Socket.io'],
                'demo_link' => '#',
                'github_link' => '#',
                'status' => 'Active',
                'link' => 'store_product.product-2'
            ],
            [
                'title' => 'IoT-Based Smart Home Security',
                'category' => 'fyp',
                'date' => 'January 2025',
                'description' => 'Smart home security system using IoT sensors and mobile app control.',
                'full_description' => 'A comprehensive smart home security system that integrates various IoT sensors and allows users to monitor and control their home security settings remotely via a mobile application.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=2071&q=80',
                'researcher' => 'Dr. Rajesh Kumar',
                'researcher_initials' => 'RK',
                'technologies' => ['Arduino', 'C++', 'Flutter'],
                'demo_link' => '#',
                'github_link' => '#',
                'status' => 'Active',
                'link' => 'store_product.product-3'
            ],
            [
                'title' => 'Blockchain Student Certificate System',
                'category' => 'fyp',
                'date' => 'December 2024',
                'description' => 'Blockchain-based system for issuing and verifying student certificates.',
                'full_description' => 'A secure and immutable blockchain-based system designed for the issuance and verification of student academic certificates, preventing fraud and ensuring authenticity.',
                'image' => 'https://images.unsplash.com/photo-1639762681485-074b7f938ba0?ixlib=rb-4.0.3&auto=format&fit=crop&w=2032&q=80',
                'researcher' => 'Dr. Muhammad Ali',
                'researcher_initials' => 'MA',
                'technologies' => ['Solidity', 'Ethereum', 'Web3.js'],
                'demo_link' => '#',
                'github_link' => '#',
                'status' => 'Active',
                'link' => 'store_product.product-4'
            ],
            [
                'title' => 'Mobile Health Monitoring App',
                'category' => 'fyp',
                'date' => 'November 2024',
                'description' => 'Mobile application for monitoring health metrics and providing health recommendations.',
                'full_description' => 'A user-friendly mobile application that tracks vital health metrics and provides personalized health recommendations based on the collected data to promote better well-being.',
                'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80',
                'researcher' => 'Assoc. Prof. Dr. Siti Nurhaitza',
                'researcher_initials' => 'SN',
                'technologies' => ['Flutter', 'Firebase', 'HealthKit'],
                'demo_link' => '#',
                'github_link' => '#',
                'status' => 'Active',
                'link' => 'store_product.product-5'
            ],
            [
                'title' => 'Advanced AI for Medical Diagnosis',
                'category' => 'research',
                'date' => 'March 2025',
                'description' => 'Research on using deep learning algorithms for early detection of diseases from medical images.',
                'full_description' => 'Cutting-edge research focused on the application of deep learning algorithms to analyze medical images for the early and accurate detection of various diseases.',
                'image' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?ixlib=rb-4.0.3&auto=format&fit=crop&w=2032&q=80',
                'researcher' => 'Dr. Sarah Lim',
                'researcher_initials' => 'SL',
                'technologies' => ['TensorFlow', 'Python', 'Keras'],
                'demo_link' => '#',
                'github_link' => '#',
                'status' => 'Active',
                'link' => 'store_product.product-6'
            ]
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['title' => $product['title']], $product);
        }

        // Achievements (from hometest.blade.php)
        $achievements = [
            [
                'title' => 'Best Research Paper Award',
                'date' => 'March 15, 2024',
                'description' => 'Awarded for exceptional research contribution in the United Conference on Technology and Innovation.',
                'full_description' => 'This prestigious award recognizes lecturers who have made exceptional research contributions at the United Conference on Technology and Innovation. Recipients have demonstrated innovative approaches to solving current technological challenges through rigorous research methodologies and impactful findings. The award celebrates academic excellence and the advancement of knowledge in the field of technology.',
                'image' => 'https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'recipients' => ['Dr. Sarah Johnson', 'Prof. Michael Chen'],
                'page_url' => 'achievement_product.research-paper-award',
                'status' => 'Active'
            ],
            [
                'title' => 'Excellence in Teaching Award',
                'date' => 'April 22, 2024',
                'description' => 'Recognized for outstanding dedication to student engagement with innovative teaching methods.',
                'full_description' => 'The Excellence in Teaching Award honors lecturers who have demonstrated outstanding dedication to student engagement and innovative teaching methodologies. Recipients have developed creative approaches to instruction that significantly enhance the learning experience and improve student outcomes. This award acknowledges the vital role of educators in shaping future generations of professionals.',
                'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'recipients' => ['Dr. Emily Wilson', 'Dr. Robert Martinez'],
                'page_url' => 'achievement_product.teaching-award',
                'status' => 'Active'
            ],
            [
                'title' => 'Industry Collaboration Recognition',
                'date' => 'May 10, 2024',
                'description' => 'Improved performance with industry leaders that have achieved significant results in applied research.',
                'full_description' => 'This recognition celebrates successful collaborations between our lecturers and industry leaders that have resulted in significant achievements in applied research and enhanced student internship opportunities. These partnerships bridge the gap between academia and industry, providing students with real-world experience while advancing practical applications of research findings.',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                'recipients' => ['Dr. James Anderson', 'Prof. Lisa Thompson'],
                'page_url' => 'achievement_product.industry-collaboration-recognition',
                'status' => 'Active'
            ]
        ];

        foreach ($achievements as $achievement) {
            Achievement::updateOrCreate(['title' => $achievement['title']], $achievement);
        }
    }
}
