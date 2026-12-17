<?php

namespace Tests;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

trait CreatesTestUsers
{
    protected function createUser(string $role = 'author', string $username = 'tester'): User
    {
        $user = new User();
        $user->forceFill([
            'fullname' => ucfirst($username),
            'username' => $username,
            'email' => "{$username}@example.test",
            'password' => Hash::make('Password123'),
            'role' => $role,
        ]);
        $user->save();

        return $user;
    }
}
