<?php

namespace Database\Seeders;

use App\Models\SkillGroup;
use App\Models\SkillItem;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            'Backend' => [
                ['name' => 'Laravel PHP', 'icon' => '/assets/icons/laravel.svg'],
                ['name' => 'Express JS', 'icon' => '/assets/icons/express.svg'],
                ['name' => 'Flask PY', 'icon' => '/assets/icons/flask.svg'],
                ['name' => 'Gin Go', 'icon' => '/assets/icons/gin.svg'],
            ],
            'Frontend' => [
                ['name' => 'ReactJS', 'icon' => '/assets/icons/reactjs.svg'],
                ['name' => 'Tailwind CSS', 'icon' => '/assets/icons/tailwindcss.svg'],
                ['name' => 'Inertia.js', 'icon' => '/assets/icons/inertia.svg'],
                ['name' => 'Livewire', 'icon' => '/assets/icons/livewire.svg'],
            ],
            'Database & DevOps' => [
                ['name' => 'PostgreSQL', 'icon' => '/assets/icons/postgresql.svg'],
                ['name' => 'MySQL', 'icon' => '/assets/icons/mysql.svg'],
                ['name' => 'Docker', 'icon' => '/assets/icons/docker.svg'],
                ['name' => 'Git', 'icon' => '/assets/icons/git.svg'],
            ],
        ];

        foreach ($groups as $groupName => $items) {
            $group = SkillGroup::firstOrCreate(['name' => $groupName]);

            foreach ($items as $item) {
                SkillItem::updateOrCreate(
                    [
                        'skill_group_id' => $group->id,
                        'name' => $item['name'],
                    ],
                    [
                        'icon' => $item['icon'],
                    ],
                );
            }
        }
    }
}
