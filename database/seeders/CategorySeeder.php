<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Web Development',
                'slug' => 'web-development',
                'description' => 'Pembahasan seputar arsitektur web modern, full-stack development, dan best practice.',
            ],
            [
                'name' => 'Backend Engineering',
                'slug' => 'backend-engineering',
                'description' => 'REST API, autentikasi, optimasi query database, dan desain sistem menggunakan Laravel & Express.js.',
            ],
            [
                'name' => 'Frontend & UI/UX',
                'slug' => 'frontend-ui-ux',
                'description' => 'Tips React, Tailwind CSS, manajemen state, aksesibilitas, dan perancangan antarmuka modern.',
            ],
            [
                'name' => 'DevOps & Career',
                'slug' => 'devops-career',
                'description' => 'Deployment, Docker, Nginx, Git workflow, serta pengalaman kompetisi dan magang di dunia tech.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                ],
            );
        }
    }
}
