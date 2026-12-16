<?php

namespace Database\Seeders;

use App\Models\Technology;
use Illuminate\Database\Seeder;

class TechnologySeeder extends Seeder
{
    public function run(): void
    {
        $technologies = [
            ['name' => 'Laravel', 'slug' => 'laravel', 'description' => 'Framework PHP modern untuk membangun REST API dan aplikasi web berskala besar.'],
            ['name' => 'ReactJS', 'slug' => 'reactjs', 'description' => 'Library JavaScript untuk membangun antarmuka pengguna yang cepat dan reaktif.'],
            ['name' => 'ExpressJS', 'slug' => 'expressjs', 'description' => 'Framework web minimalis untuk Node.js.'],
            ['name' => 'TailwindCSS', 'slug' => 'tailwindcss', 'description' => 'Framework CSS utility-first untuk desain antarmuka modern.'],
            ['name' => 'MySQL', 'slug' => 'mysql', 'description' => 'Relational Database Management System (RDBMS) open-source yang andal.'],
            ['name' => 'PostgreSQL', 'slug' => 'postgresql', 'description' => 'Sistem basis data relasional tingkat lanjut dengan performa tinggi.'],
            ['name' => 'Flask', 'slug' => 'flask', 'description' => 'Micro-framework Python untuk pengembangan web dan layanan API.'],
            ['name' => 'EJS', 'slug' => 'ejs', 'description' => 'Embedded JavaScript templating engine untuk server-side rendering di Node.js.'],
        ];

        foreach ($technologies as $tech) {
            Technology::updateOrCreate(
                ['slug' => $tech['slug']],
                [
                    'name' => $tech['name'],
                    'description' => $tech['description'],
                ],
            );
        }
    }
}
