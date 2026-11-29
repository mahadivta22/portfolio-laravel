<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'CattleAI — Cattle Disease Detection',
                'slug' => 'cattle-ai',
                'category' => 'Mobile Application / Machine Learning',
                'short_description' => 'An Android application designed to help farmers identify cattle diseases through image-based detection and classification.',
                'description' => 'CattleAI is an innovative Android application created to empower farmers and agricultural workers with instant, AI-powered cattle disease detection. Utilizing computer vision models (YOLOv8 and MobileNetV2) trained on specialized livestock health datasets, the app provides real-time inference on edge devices via TensorFlow Lite. Built with Flutter, CattleAI ensures an intuitive mobile user experience even in rural areas with intermittent connectivity.',
                'role' => 'Mobile Application Development & Machine Learning Integration',
                'technologies' => ['Flutter', 'Dart', 'YOLOv8', 'MobileNetV2', 'TensorFlow Lite', 'Firebase'],
                'github_url' => 'https://github.com/mahadivta/cattle-ai',
                'demo_url' => null,
                'project_date' => '2024-06',
                'featured' => true,
                'status' => 'published',
                'sort_order' => 1,
            ],
            [
                'title' => 'Senaraya — Guitar Store Website',
                'slug' => 'senaraya',
                'category' => 'Web Development / E-Commerce',
                'short_description' => 'A Laravel-based guitar store website designed to provide users with a convenient online shopping experience.',
                'description' => 'Senaraya is a full-featured e-commerce platform developed specifically for musical instruments, guitarists, and music enthusiasts. The system features a responsive catalog, comprehensive inventory management, customer cart and checkout workflows, and seamless payment processing integrated with the Midtrans Payment Gateway API. Built with Laravel and modern web design principles.',
                'role' => 'Full-Stack Web Development, UI Implementation & Payment Integration',
                'technologies' => ['Laravel', 'PHP', 'MySQL', 'JavaScript', 'HTML', 'CSS', 'Midtrans'],
                'github_url' => 'https://github.com/mahadivta/senaraya',
                'demo_url' => 'https://mahadivta.my.id',
                'project_date' => '2024-03',
                'featured' => true,
                'status' => 'published',
                'sort_order' => 2,
            ],
            [
                'title' => 'Personal Portfolio Website',
                'slug' => 'portfolio-website',
                'category' => 'Web Application',
                'short_description' => 'A modern, dark-themed personal developer portfolio built with Laravel, Tailwind CSS, and custom administrative CMS.',
                'description' => 'The official developer portfolio of Maha Divta Sembiring. Features a sleek, modern dark developer UI/UX inspired by Linear and high-end tech platforms. Includes complete administrative control center with authentication, project management, asset uploads, responsive navigation, and performance optimization.',
                'role' => 'Sole Designer & Developer',
                'technologies' => ['Laravel', 'PHP', 'Tailwind CSS', 'Blade', 'Vite', 'MySQL'],
                'github_url' => 'https://github.com/mahadivta/portfolio',
                'demo_url' => null,
                'project_date' => '2026-11',
                'featured' => true,
                'status' => 'published',
                'sort_order' => 3,
            ],
        ];

        foreach ($projects as $projectData) {
            Project::updateOrCreate(
                ['slug' => $projectData['slug']],
                $projectData
            );
        }
    }
}
