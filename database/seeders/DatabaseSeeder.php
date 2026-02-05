<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\EducationLevel;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'pratamaazka@gmail.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('admin123'),
            ]
        );

        // Create default education levels
        EducationLevel::firstOrCreate(
            ['name' => 'SD'],
            [
                'curriculum' => 'Program Sekolah Dasar kami dirancang untuk membangun fondasi pendidikan yang kuat dengan fokus pada pengembangan karakter, literasi, dan numerasi. Kami mengintegrasikan pembelajaran akademis dengan pengalaman bermakna yang merangsang kreativitas dan rasa ingin tahu.',
                'subjects' => [
                    'Bahasa Indonesia',
                    'Matematika',
                    'IPA',
                    'IPS',
                    'PPKn',
                    'Seni Budaya',
                    'PJOK',
                ],
                'extracurriculars' => [
                    'Pramuka',
                    'Melukis',
                    'Olahraga',
                    'Musik',
                ],
                'order' => 1,
            ]
        );

        EducationLevel::firstOrCreate(
            ['name' => 'SMP'],
            [
                'curriculum' => 'Program Sekolah Menengah Pertama kami menyiapkan siswa untuk transisi ke pendidikan menengah atas dengan kurikulum yang komprehensif dan seimbang. Kami mengintegrasikan pembelajaran akademis dengan pengembangan karakter dan keterampilan abad 21.',
                'subjects' => [
                    'Bahasa Indonesia',
                    'Matematika',
                    'IPA',
                    'IPS',
                    'Bahasa Inggris',
                    'PPKn',
                ],
                'extracurriculars' => [
                    'Pramuka',
                    'Paskibra',
                    'Robotika',
                    'Olahraga',
                    'Seni',
                ],
                'order' => 2,
            ]
        );

        EducationLevel::firstOrCreate(
            ['name' => 'SMA'],
            [
                'curriculum' => 'Program Sekolah Menengah Atas kami mempersiapkan siswa untuk menghadapi tantangan global dengan kurikulum yang mendalam dan relevan. Kami menekankan pengembangan keterampilan berpikir kritis, kolaborasi, dan kesiapan karir.',
                'subjects' => [
                    'Bahasa Indonesia',
                    'Matematika',
                    'Bahasa Inggris',
                    'Fisika',
                    'Kimia',
                    'Biologi',
                    'Ekonomi',
                ],
                'extracurriculars' => [
                    'Pramuka',
                    'Paskibra',
                    'Robotika',
                    'Olahraga',
                    'Seni',
                    'Debat',
                ],
                'order' => 3,
            ]
        );
    }
}

