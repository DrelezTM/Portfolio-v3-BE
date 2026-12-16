<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::where('role', 'admin')->first() ?? User::first();

        if (!$author) {
            $this->command?->warn(
                'ArticleSeeder dilewati: belum ada user di tabel users. Jalankan SuperAdminSeeder terlebih dahulu.'
            );

            return;
        }

        $categories = Category::pluck('id', 'slug');

        $articles = [
            [
                'title' => 'Membangun REST API yang Konsisten di Laravel 12 dengan Sanctum',
                'slug' => 'membangun-rest-api-konsisten-laravel-12-sanctum',
                'category' => 'backend-engineering',
                'description' => 'Panduan praktis menstandarkan struktur response JSON, validasi 422, rate limiting, dan role middleware pada Laravel REST API.',
                'status' => 'published',
                'content' => '<h2>Kenapa Konsistensi Response Itu Penting?</h2>'
                    . '<p>Saat frontend dan backend dikembangkan secara terpisah, format response yang seragam membuat integrasi jauh lebih cepat dan mudah di-debug. Setiap endpoint sebaiknya selalu mengembalikan struktur yang dapat diprediksi, baik saat sukses maupun gagal validasi.</p>'
                    . '<h3>Standar Error Validasi (422)</h3>'
                    . '<p>Pastikan semua pengecekan <code>Validator::make()</code> mengembalikan key <code>message</code> dan <code>errors</code> yang sama:</p>'
                    . '<pre><code class="language-php">if ($validator->fails()) {' . "\n"
                    . '    return response()->json([' . "\n"
                    . '        \'message\' => \'Invalid field\',' . "\n"
                    . '        \'errors\' => $validator->errors(),' . "\n"
                    . '    ], 422);' . "\n"
                    . '}</code></pre>'
                    . '<blockquote>API yang rapi bukan hanya tentang kode yang berjalan, tetapi juga tentang pengalaman developer lain yang mengonsumsinya.</blockquote>'
                    . '<ul><li>Gunakan prefix versi seperti <code>/api/v1</code>.</li><li>Pisahkan middleware <code>role:admin</code> dan <code>role:admin,author</code> dengan jelas.</li><li>Tambahkan rate limiter pada endpoint autentikasi dan publik.</li></ul>',
            ],
            [
                'title' => 'Integrasi React Vite dengan Laravel API: Auth, CORS, dan Upload File',
                'slug' => 'integrasi-react-vite-laravel-api-auth-cors-upload',
                'category' => 'web-development',
                'description' => 'Langkah-langkah menghubungkan frontend React (Vite) dengan backend Laravel menggunakan Bearer token, environment variable, dan FormData.',
                'status' => 'published',
                'content' => '<h2>Menyiapkan Helper Fetch Terpusat</h2>'
                    . '<p>Daripada mengulang <code>fetch()</code> dan header <code>Authorization</code> di setiap komponen, buat satu helper terpusat di <code>src/lib/api.js</code> yang otomatis mendeteksi token serta membedakan payload JSON dan <code>FormData</code>.</p>'
                    . '<pre><code class="language-javascript">const headers = {' . "\n"
                    . '  Accept: \'application/json\',' . "\n"
                    . '  ...(!isFormData &amp;&amp; body ? { \'Content-Type\': \'application/json\' } : {}),' . "\n"
                    . '  ...(token ? { Authorization: `Bearer ${token}` } : {}),' . "\n"
                    . '};</code></pre>'
                    . '<h3>Tips Environment Variable di Vite</h3>'
                    . '<p>Simpan URL lokal di <code>.env.local</code> agar tidak ter-commit ke Git, dan sediakan <code>.env.example</code> sebagai dokumentasi untuk anggota tim lain.</p>',
            ],
            [
                'title' => 'Merancang Dark & Light Mode yang Konsisten dengan Tailwind CSS Variables',
                'slug' => 'merancang-dark-light-mode-tailwind-css-variables',
                'category' => 'frontend-ui-ux',
                'description' => 'Cara menggunakan CSS custom properties HSL bersama Tailwind CSS agar transisi tema gelap dan terang tetap tajam tanpa duplikasi class.',
                'status' => 'published',
                'content' => '<h2>Mengapa Memakai Semantic Color Tokens?</h2>'
                    . '<p>Dengan mendefinisikan token seperti <code>--background</code>, <code>--card</code>, <code>--border</code>, dan <code>--muted-foreground</code> di <code>:root</code> dan <code>.dark</code>, komponen cukup memakai class semantik seperti <code>bg-card</code> dan <code>text-muted-foreground</code> tanpa menumpuk prefix <code>dark:</code> di setiap elemen.</p>'
                    . '<h3>Struktur Dasar di CSS</h3>'
                    . '<pre><code class="language-css">:root {' . "\n"
                    . '  --background: 0 0% 100%;' . "\n"
                    . '  --foreground: 240 10% 3.9%;' . "\n"
                    . '}' . "\n\n"
                    . '.dark {' . "\n"
                    . '  --background: 240 10% 3.9%;' . "\n"
                    . '  --foreground: 0 0% 98%;' . "\n"
                    . '}</code></pre>'
                    . '<p>Hasilnya, seluruh halaman mulai dari landing page hingga dashboard admin otomatis mengikuti tema pilihan pengguna.</p>',
            ],
            [
                'title' => 'Checklist Deployment Aplikasi Laravel + React ke VPS dengan Nginx',
                'slug' => 'checklist-deployment-laravel-react-vps-nginx',
                'category' => 'devops-career',
                'description' => 'Draft catatan teknis sebelum men-deploy aplikasi full-stack ke production server: APP_KEY, storage:link, caching config, dan HTTPS.',
                'status' => 'draft',
                'content' => '<h2>Checklist Sebelum Go-Live</h2>'
                    . '<p>Artikel ini masih berupa draft internal yang merangkum langkah wajib saat memindahkan aplikasi dari local development ke production VPS.</p>'
                    . '<ol><li>Pastikan <code>APP_DEBUG=false</code> dan <code>APP_KEY</code> terisi.</li><li>Jalankan <code>php artisan storage:link</code> dan <code>php artisan migrate --force</code>.</li><li>Optimasi cache dengan <code>php artisan config:cache</code> dan <code>php artisan route:cache</code>.</li></ol>',
            ],
        ];

        foreach ($articles as $data) {
            Article::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'user_id' => $author->id,
                    'category_id' => $categories[$data['category']] ?? null,
                    'title' => $data['title'],
                    'thumbnail' => null,
                    'description' => $data['description'],
                    'status' => $data['status'],
                    'content' => $data['content'],
                ],
            );
        }
    }
}
