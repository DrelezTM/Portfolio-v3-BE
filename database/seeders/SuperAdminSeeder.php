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
        $fullname = env('SUPER_ADMIN_FULLNAME') ?: 'Administrator';
        $username = env('SUPER_ADMIN_USERNAME') ?: 'admin';
        $email = env('SUPER_ADMIN_EMAIL') ?: 'admin@yazidyusuf.my.id';
        $password = env('SUPER_ADMIN_PASSWORD') ?: 'Admin#123';
        $role = env('SUPER_ADMIN_ROLE') ?: 'admin';
        if (!in_array($role, ['admin', 'author'], true)) {
            $role = 'admin';
        }

        $user = User::firstOrNew(['username' => $username]);
        $user->forceFill([
            'fullname' => $fullname,
            'email' => $email,
            'role' => $role,
            'password' => Hash::make($password),
        ]);
        $user->save();

        $this->command?->info("Super admin '{$username}' ({$email}) berhasil di-seed.");
    }
}
