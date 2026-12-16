<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $techIds = Technology::pluck('id', 'slug');

        $projects = [
            [
                'name' => 'TaskFlow Workspace',
                'description' => 'Aplikasi manajemen proyek dan kanban board kolaboratif dengan pembaruan status real-time, filter prioritas, dan pelacakan progres tim.',
                'thumbnail' => null,
                'github' => 'https://github.com/example/taskflow-api',
                'github2' => 'https://github.com/example/taskflow-web',
                'url' => 'https://taskflow-demo.example.com',
                'technologies' => ['laravel', 'reactjs', 'tailwindcss', 'mysql'],
            ],
            [
                'name' => 'KasirKu POS',
                'description' => 'Sistem kasir dan manajemen inventaris berbasis web untuk UMKM lengkap dengan laporan penjualan harian, manajemen stok, dan cetak struk.',
                'thumbnail' => null,
                'github' => 'https://github.com/example/kasirku-pos',
                'github2' => null,
                'url' => 'https://kasirku-demo.example.com',
                'technologies' => ['laravel', 'tailwindcss', 'mysql'],
            ],
            [
                'name' => 'PulseMetrics Monitor',
                'description' => 'Dashboard monitoring uptime layanan API dan latensi endpoint dengan notifikasi webhook otomatis ketika terjadi gangguan.',
                'thumbnail' => null,
                'github' => 'https://github.com/example/pulsemetrics',
                'github2' => null,
                'url' => null,
                'technologies' => ['expressjs', 'reactjs', 'postgresql'],
            ],
        ];

        foreach ($projects as $data) {
            $project = Project::updateOrCreate(
                ['name' => $data['name']],
                [
                    'description' => $data['description'],
                    'thumbnail' => $data['thumbnail'],
                    'github' => $data['github'],
                    'github2' => $data['github2'],
                    'url' => $data['url'],
                ],
            );

            $ids = collect($data['technologies'])
                ->map(fn (string $slug) => $techIds[$slug] ?? null)
                ->filter()
                ->values()
                ->all();

            $project->technologies()->sync($ids);
        }
    }
}
