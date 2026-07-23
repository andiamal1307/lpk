<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Module;

class SampleModulesSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        $webDev = Category::create([
            'name' => 'Web Development',
            'description' => 'Modern web development dengan teknologi terkini'
        ]);
        
        $digitalMarketing = Category::create([
            'name' => 'Digital Marketing',
            'description' => 'Strategi pemasaran digital yang efektif'
        ]);
        
        $uiux = Category::create([
            'name' => 'UI/UX Design',
            'description' => 'Desain antarmuka dan pengalaman pengguna'
        ]);

        // Create sample modules
        $modules = [
            [
                'title' => 'Fullstack Web Development dengan React & Laravel',
                'description' => 'Pelajari cara membuat aplikasi web modern dengan React frontend dan Laravel backend. Termasuk autentikasi, API REST, dan deployment ke production.',
                'category_id' => $webDev->id,
                'price' => 599000,
                'price_original' => 899000,
                'level' => 'Menengah',
                'duration_hours' => 40,
                'video_count' => 25,
                'student_count' => 1543,
                'rating' => 4.8,
                'rating_count' => 127,
                'instructor_name' => 'Budi Santoso',
                'instructor_role' => 'Senior Full Stack Developer',
                'icon' => '💻',
                'thumbnail_gradient' => 'from-blue-900 via-blue-700 to-indigo-600',
                'tag' => 'violet',
                'badge' => 'Best Seller'
            ],
            [
                'title' => 'Digital Marketing Strategy untuk UMKM',
                'description' => 'Strategi marketing digital yang terbukti efektif untuk usaha kecil dan menengah. Dari social media marketing hingga Google Ads dan SEO.',
                'category_id' => $digitalMarketing->id,
                'price' => 399000,
                'price_original' => 599000,
                'level' => 'Pemula',
                'duration_hours' => 20,
                'video_count' => 15,
                'student_count' => 2156,
                'rating' => 4.9,
                'rating_count' => 189,
                'instructor_name' => 'Sarah Wijaya',
                'instructor_role' => 'Digital Marketing Specialist',
                'icon' => '📈',
                'thumbnail_gradient' => 'from-pink-900 via-pink-700 to-rose-600',
                'tag' => 'pink',
                'badge' => 'Terlaris'
            ],
            [
                'title' => 'UI/UX Design dengan Figma - From Zero to Hero',
                'description' => 'Belajar mendesain antarmuka yang user-friendly menggunakan Figma. Dari wireframe, mockup, hingga prototype interaktif yang siap development.',
                'category_id' => $uiux->id,
                'price' => 299000,
                'price_original' => 0,
                'level' => 'Pemula',
                'duration_hours' => 15,
                'video_count' => 12,
                'student_count' => 987,
                'rating' => 4.7,
                'rating_count' => 76,
                'instructor_name' => 'Ahmad Rizki',
                'instructor_role' => 'Lead UI/UX Designer',
                'icon' => '🎨',
                'thumbnail_gradient' => 'from-purple-900 via-purple-700 to-violet-600',
                'tag' => 'teal',
                'badge' => 'Baru'
            ],
            [
                'title' => 'Mobile App Development dengan Flutter',
                'description' => 'Membuat aplikasi mobile cross-platform dengan Flutter dan Dart. Dari basic widgets sampai state management dan integrasi API.',
                'category_id' => $webDev->id,
                'price' => 699000,
                'price_original' => 999000,
                'level' => 'Lanjutan',
                'duration_hours' => 35,
                'video_count' => 28,
                'student_count' => 756,
                'rating' => 4.6,
                'rating_count' => 89,
                'instructor_name' => 'Dian Pratama',
                'instructor_role' => 'Mobile Developer',
                'icon' => '📱',
                'thumbnail_gradient' => 'from-teal-900 via-teal-700 to-cyan-600',
                'tag' => 'teal',
                'badge' => null
            ],
            [
                'title' => 'Content Marketing & Social Media Management',
                'description' => 'Strategi content marketing yang engaging dan cara mengelola social media untuk brand. Termasuk copywriting dan analytics.',
                'category_id' => $digitalMarketing->id,
                'price' => 349000,
                'price_original' => 499000,
                'level' => 'Pemula',
                'duration_hours' => 18,
                'video_count' => 16,
                'student_count' => 1234,
                'rating' => 4.5,
                'rating_count' => 112,
                'instructor_name' => 'Maya Sari',
                'instructor_role' => 'Content Strategist',
                'icon' => '📝',
                'thumbnail_gradient' => 'from-orange-900 via-orange-700 to-amber-600',
                'tag' => 'amber',
                'badge' => null
            ],
            [
                'title' => 'Advanced JavaScript & Node.js Backend',
                'description' => 'Menguasai JavaScript modern dan membangun backend dengan Node.js, Express, dan MongoDB. Termasuk testing dan deployment.',
                'category_id' => $webDev->id,
                'price' => 549000,
                'price_original' => 799000,
                'level' => 'Lanjutan',
                'duration_hours' => 45,
                'video_count' => 32,
                'student_count' => 892,
                'rating' => 4.9,
                'rating_count' => 156,
                'instructor_name' => 'Rizky Fadilah',
                'instructor_role' => 'Backend Engineer',
                'icon' => '⚡',
                'thumbnail_gradient' => 'from-yellow-900 via-yellow-700 to-orange-600',
                'tag' => 'amber',
                'badge' => 'Best Seller'
            ]
        ];

        foreach ($modules as $moduleData) {
            Module::create($moduleData);
        }
    }
}