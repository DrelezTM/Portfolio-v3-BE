<?php

namespace Database\Seeders;

use App\Models\Journey;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class JourneySeeder extends Seeder
{
    public function run(): void
    {
        $tagIds = Tag::pluck('id', 'slug');

        $journeys = [
            [
                'type' => 'experience',
                'title' => 'Fullstack Web Developer Intern',
                'organization' => 'PT Nusantara Digital Kreatif',
                'location' => 'Jakarta Selatan, Indonesia · Hybrid',
                'employement_type' => 'Internship',
                'start_date' => '2025-02-01',
                'end_date' => '2025-07-31',
                'description' => 'Mengembangkan modul dashboard admin, integrasi REST API menggunakan Laravel, serta memperbaiki performa komponen antarmuka React untuk portal klien internal.',
                'tags' => ['laravel', 'reactjs', 'tailwindcss', 'mysql'],
            ],
            [
                'type' => 'experience',
                'title' => 'Junior Backend Developer',
                'organization' => 'Studio Kode Mandiri',
                'location' => 'Bandung, Indonesia · Remote',
                'employement_type' => 'Part-time',
                'start_date' => '2024-03-01',
                'end_date' => '2025-01-31',
                'description' => 'Membangun endpoint API terautentikasi, merancang skema database relasional, dan melakukan kolaborasi desain antarmuka bersama tim frontend.',
                'tags' => ['expressjs', 'mysql', 'figma'],
            ],
            [
                'type' => 'education',
                'title' => 'D4 Teknik Informatika',
                'organization' => 'Politeknik Teknologi Nusantara',
                'location' => 'Depok, Indonesia',
                'employement_type' => null,
                'start_date' => '2023-09-01',
                'end_date' => null,
                'description' => 'Fokus pada rekayasa perangkat lunak, arsitektur sistem web, basis data, dan pengembangan aplikasi terdistribusi.',
                'tags' => ['laravel', 'reactjs', 'mysql'],
            ],
        ];

        foreach ($journeys as $data) {
            $journey = Journey::updateOrCreate(
                [
                    'title' => $data['title'],
                    'organization' => $data['organization'],
                ],
                [
                    'type' => $data['type'],
                    'location' => $data['location'],
                    'employement_type' => $data['employement_type'],
                    'start_date' => $data['start_date'],
                    'end_date' => $data['end_date'],
                    'description' => $data['description'],
                ],
            );

            $ids = collect($data['tags'])
                ->map(fn (string $slug) => $tagIds[$slug] ?? null)
                ->filter()
                ->values()
                ->all();

            $journey->tags()->sync($ids);
        }
    }
}
