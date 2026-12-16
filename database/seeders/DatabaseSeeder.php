<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SuperAdminSeeder::class,
            CategorySeeder::class,
            TagSeeder::class,
            TechnologySeeder::class,
            SkillSeeder::class,
            ProjectSeeder::class,
            JourneySeeder::class,
            CertificateSeeder::class,
            ArticleSeeder::class,
            CommentSeeder::class,
        ]);
    }
}
