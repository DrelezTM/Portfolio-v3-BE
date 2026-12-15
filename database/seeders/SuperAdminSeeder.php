<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fullname = env('SUPER_ADMIN_FULLNAME', 'Super Admin');
        $username = env('SUPER_ADMIN_USERNAME');
        $email = env('SUPER_ADMIN_EMAIL');
        $password = env('SUPER_ADMIN_PASSWORD');

        if (empty($username) || empty($email) || empty($password)) {
            $this->command?->warn(
                'SuperAdminSeeder dilewati: pastikan SUPER_ADMIN_USERNAME, SUPER_ADMIN_EMAIL, dan SUPER_ADMIN_PASSWORD sudah diisi di .env.'
            );

            return;
        }

        $user = User::firstOrNew(['username' => $username]);
        $user->forceFill([
            'fullname' => $fullname,
            'email' => $email,
            'role' => 'admin',
            'password' => Hash::make($password),
        ]);
        $user->save();

        $this->command?->info("Super admin '{$username}' ({$email}) berhasil di-seed.");
    }
}
