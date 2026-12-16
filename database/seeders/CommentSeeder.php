<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $articles = Article::where('status', 'published')->pluck('id', 'slug');

        if ($articles->isEmpty()) {
            $this->command?->warn('CommentSeeder dilewati: belum ada artikel published.');

            return;
        }

        $comments = [
            [
                'article_slug' => 'membangun-rest-api-konsisten-laravel-12-sanctum',
                'name' => 'Rafi Pratama',
                'email' => 'rafi.pratama@example.com',
                'message' => 'Penjelasan standar 422-nya jelas banget, langsung kepakai buat ngerapiin API project kampus saya.',
                'is_approved' => true,
            ],
            [
                'article_slug' => 'membangun-rest-api-konsisten-laravel-12-sanctum',
                'name' => 'Nadia Kusuma',
                'email' => 'nadia.kusuma@example.com',
                'message' => 'Terima kasih sharingnya! Boleh bahas juga best practice untuk refresh token di Sanctum?',
                'is_approved' => true,
            ],
            [
                'article_slug' => 'integrasi-react-vite-laravel-api-auth-cors-upload',
                'name' => 'Dimas Saputra',
                'email' => 'dimas.saputra@example.com',
                'message' => 'Baru sadar kemarin upload FormData gagal terus gara-gara saya ikut set Content-Type application/json. Sangat membantu!',
                'is_approved' => true,
            ],
            [
                'article_slug' => 'merancang-dark-light-mode-tailwind-css-variables',
                'name' => 'Aulia Rahman',
                'email' => 'aulia.rahman@example.com',
                'message' => 'Pakai HSL CSS variables emang bikin kode komponen jauh lebih bersih daripada nulis dark: di setiap tag.',
                'is_approved' => true,
            ],
            [
                'article_slug' => 'integrasi-react-vite-laravel-api-auth-cors-upload',
                'name' => 'Fajar Nugroho',
                'email' => 'fajar.nugroho@example.com',
                'message' => 'Kalau deploy frontend di Vercel dan backend Laravel di subdomain terpisah, setting CORS-nya perlu ubah apa aja ya?',
                'is_approved' => false,
            ],
        ];

        foreach ($comments as $data) {
            $articleId = $articles[$data['article_slug']] ?? null;
            if (!$articleId) {
                continue;
            }

            Comment::updateOrCreate(
                [
                    'article_id' => $articleId,
                    'email' => $data['email'],
                ],
                [
                    'name' => $data['name'],
                    'message' => $data['message'],
                    'is_approved' => $data['is_approved'],
                ],
            );
        }
    }
}
