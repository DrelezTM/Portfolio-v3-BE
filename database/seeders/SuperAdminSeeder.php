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
        $fullname = env('SUPER_ADMIN_FULLNAME');
        $username = env('SUPER_ADMIN_USERNAME');
        $email = env('SUPER_ADMIN_EMAIL');
        $password = env('SUPER_ADMIN_PASSWORD');
        $role = env('SUPER_ADMIN_ROLE');

        if (empty($fullname) || empty($username) || empty($email) || empty($password) || empty($role)) {
            if (app()->isProduction()) {
                throw new \RuntimeException(
                    'SUPER_ADMIN_FULLNAME, SUPER_ADMIN_USERNAME, SUPER_ADMIN_EMAIL, SUPER_ADMIN_PASSWORD, and SUPER_ADMIN_ROLE must be set in production before running SuperAdminSeeder.'
                );
            }

            $this->command?->warn(
                'SuperAdminSeeder skipped: please set SUPER_ADMIN_FULLNAME, SUPER_ADMIN_USERNAME, SUPER_ADMIN_EMAIL, SUPER_ADMIN_PASSWORD, and SUPER_ADMIN_ROLE in .env.'
            );

            return;
        }

        if (!in_array($role, ['admin', 'author'], true)) {
            throw new \RuntimeException(
                "Invalid SUPER_ADMIN_ROLE '{$role}'. Allowed values are 'admin' or 'author'."
            );
        }

        $user = User::where('username', $username)->orWhere('email', $email)->first();
        if ($user) {
            $this->command?->info("Super admin '{$user->username}' already exists; skipping password overwrite.");
            return;
        }

        $user = new User();
        $user->forceFill([
            'fullname' => $fullname,
            'username' => $username,
            'email' => $email,
            'role' => $role,
            'password' => Hash::make($password),
        ]);
        $user->save();

        $this->command?->info("Super admin '{$username}' ({$email}) seeded successfully.");
    }
}
