<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AboutHero;
use App\Models\AboutCompany;
use App\Models\AboutService;
use App\Models\AboutCta;

class AboutSeeder extends Seeder
{
    public function run(): void
    {
        // Hero Section
        AboutHero::create([
            'title' => 'Solusi Digital untuk Mendorong Pertumbuhan Bisnis Anda',
            'description' => 'Dari konsep hingga eksekusi, kami hadir untuk membantu Anda mencapai tujuan bisnis dengan solusi teknologi yang inovatif dan terintegrasi untuk menjawab tantangan unik industri Anda.',
            'background_image' => null // Akan menggunakan default dari Unsplash
        ]);

        // Company Info
        AboutCompany::create([
            'title' => 'Genzys Digital Creatindo',
            'description' => 'GenZys Digital Creatindo delivers integrated digital solutions tailored to elevate your brand in the digital era.'
        ]);

        // Services
        $services = [
            [
                'title' => 'Enterprise Digital Solutions',
                'description' => 'Solusi strategis yang dirancang untuk meningkatkan efisiensi operasional bisnis Anda.',
                'icon' => 'bx-briefcase',
                'color' => '#10B981',
                'features' => [
                    'ERP & Supply Management',
                    'Enterprise Resource Planning',
                    'Business Intelligence & Analytics',
                    'Sistem pencatatan vendor dengan teknologi workflow',
                    'Sistem pengelolaan layanan IT & Automation Digital'
                ],
                'order' => 1
            ],
            [
                'title' => 'Mobile & Field Applications',
                'description' => 'Aplikasi mobile yang mendukung operasional di mana saja, kapan saja.',
                'icon' => 'bx-mobile',
                'color' => '#F97316',
                'features' => [
                    'Native Mobile Apps (iOS & Android)',
                    'Progressive Web Apps (PWA)',
                    'Personalized layanan dengan AI/Bot',
                    'Field Service Management',
                    'Asset Management System',
                    'Aplikasi untuk data di lapan & lokasi'
                ],
                'order' => 2
            ],
            [
                'title' => 'Custom Software Development',
                'description' => 'Solusi khusus yang dikembangkan sesuai kebutuhan spesifik bisnis Anda.',
                'icon' => 'bx-code-alt',
                'color' => '#F59E0B',
                'features' => [
                    'Custom backend web & mobile secara terintegrasi (Kotlin, Flutter)',
                    'Dashboard Analytics data kegiatan user digital',
                    'Library of code (API, Middleware, SDK) untuk mempercepat Development'
                ],
                'order' => 3
            ],
            [
                'title' => 'Infrastructure & Managed Services',
                'description' => 'Pengelolaan infrastruktur IT yang handal dan aman untuk mendukung operasional bisnis.',
                'icon' => 'bx-server',
                'color' => '#6366F1',
                'features' => [
                    'Cloud & On-premise Solution',
                    'Database management (MySQL, PostgreSQL, MS Server)',
                    'CI/CD Pipeline & DevOps',
                    'Layer managed device monitoring & maintenance'
                ],
                'order' => 4
            ],
            [
                'title' => 'Integrated Monitoring Solutions',
                'description' => 'Sistem monitoring terintegrasi untuk visibilitas penuh terhadap sistem dan operasional real time.',
                'icon' => 'bx-bar-chart-alt-2',
                'color' => '#06B6D4',
                'features' => [
                    'Performance Monitoring & Alerting',
                    'WAZUH – Cybersecurity Monitoring',
                    'CMDB – DB Configuration/Inventory Monitoring System in data Center/big data'
                ],
                'order' => 5
            ],
            [
                'title' => 'Data Acquisition & Precision Solutions',
                'description' => 'Solusi akuisisi data yang akurat dan real time untuk pengambilan keputusan yang tepat.',
                'icon' => 'bx-data',
                'color' => '#8B5CF6',
                'features' => [
                    'IoT sensor integration for real-time data capture',
                    'Precise data capture AI for Medical/MDS',
                    'Data preprocessing data over Errata EDM',
                    'Big data analysis insight untuk riset'
                ],
                'order' => 6
            ]
        ];

        foreach ($services as $service) {
            AboutService::create($service);
        }

        // CTA Section
        AboutCta::create([
            'title' => 'Siap Mewujudkan Ide Anda Menjadi Solusi Digital?',
            'description' => 'Hubungi kami hari ini untuk konsultasi gratis dan temukan bagaimana GenZys dapat membantu bisnis Anda mencapai level berikutnya.',
            'button_text' => 'Hubungi Kami Sekarang',
            'button_link' => '#contact'
        ]);
    }
}