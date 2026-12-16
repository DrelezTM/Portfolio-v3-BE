<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name' => 'Laravel', 'slug' => 'laravel', 'description' => 'Pengembangan aplikasi backend dan full-stack dengan framework Laravel.'],
            ['name' => 'ReactJS', 'slug' => 'reactjs', 'description' => 'Membangun antarmuka pengguna interaktif berbasis komponen dengan React.'],
            ['name' => 'ExpressJS', 'slug' => 'expressjs', 'description' => 'Pengembangan REST API dan server web ringan menggunakan Node.js & Express.'],
            ['name' => 'TailwindCSS', 'slug' => 'tailwindcss', 'description' => 'Styling responsif dan konsisten menggunakan utility-first CSS framework.'],
            ['name' => 'MySQL', 'slug' => 'mysql', 'description' => 'Perancangan skema relasional dan optimasi query pada MySQL.'],
            ['name' => 'PostgreSQL', 'slug' => 'postgresql', 'description' => 'Sistem basis data relasional tingkat lanjut dengan performa tinggi.'],
            ['name' => 'Flask', 'slug' => 'flask', 'description' => 'Micro-framework Python untuk pengembangan web dan layanan API.'],
            ['name' => 'EJS', 'slug' => 'ejs', 'description' => 'Embedded JavaScript templating engine untuk server-side rendering di Node.js.'],
            ['name' => 'Figma', 'slug' => 'figma', 'description' => 'Desain wireframe, design system, dan prototipe interaktif UI/UX.'],
            ['name' => 'SEO Optimization', 'slug' => 'seo-optimization', 'description' => 'Optimasi on-page, off-page, dan teknis untuk visibilitas mesin pencari.'],
            ['name' => 'WordPress', 'slug' => 'wordpress', 'description' => 'Pengelolaan konten dan optimasi performa situs berbasis WordPress.'],
        ];

        foreach ($tags as $tag) {
            Tag::updateOrCreate(
                ['slug' => $tag['slug']],
                [
                    'name' => $tag['name'],
                    'description' => $tag['description'],
                ],
            );
        }
    }
}
