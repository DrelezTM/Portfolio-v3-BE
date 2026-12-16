<?php

namespace Database\Seeders;

use App\Models\Certificate;
use Illuminate\Database\Seeder;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        $certificates = [
            [
                'title' => 'Finalis National Web Innovation Challenge 2025',
                'type' => 'competition',
                'issuer' => 'Asosiasi Pengembang Web Indonesia',
                'url' => null,
                'date' => '2025-10-12',
            ],
            [
                'title' => 'Juara 2 Hackathon Smart Campus 2024',
                'type' => 'competition',
                'issuer' => 'Komunitas Teknologi Kampus Nusantara',
                'url' => null,
                'date' => '2024-11-18',
            ],
            [
                'title' => 'Juara 1 UI/UX & Fullstack Sprint 2024',
                'type' => 'competition',
                'issuer' => 'Forum Mahasiswa Informatika',
                'url' => null,
                'date' => '2024-08-09',
            ],
            [
                'title' => 'Backend REST API & Database Design Fundamentals',
                'type' => 'training',
                'issuer' => 'Akademi Developer Indonesia',
                'url' => null,
                'date' => '2024-06-25',
            ],
            [
                'title' => 'Modern Frontend Engineering with React & Tailwind',
                'type' => 'training',
                'issuer' => 'CodeCraft Bootcamp',
                'url' => null,
                'date' => '2025-03-14',
            ],
            [
                'title' => 'Docker & Linux Server Deployment Essentials',
                'type' => 'training',
                'issuer' => 'CloudOps Learning Lab',
                'url' => null,
                'date' => '2025-05-20',
            ],
        ];

        foreach ($certificates as $cert) {
            Certificate::updateOrCreate(
                [
                    'title' => $cert['title'],
                    'issuer' => $cert['issuer'],
                ],
                [
                    'type' => $cert['type'],
                    'url' => $cert['url'],
                    'date' => $cert['date'],
                ],
            );
        }
    }
}
