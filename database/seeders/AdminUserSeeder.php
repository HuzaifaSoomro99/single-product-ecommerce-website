<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = env('ADMIN_NAME');
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (!$name || !$email || !$password) {
            throw new RuntimeException(
                'Set ADMIN_NAME, ADMIN_EMAIL and ADMIN_PASSWORD in .env.'
            );
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            $user = new User();
            $user->name = $name;
            $user->email = $email;
        }

        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'is_admin' => true,
        ])->save();
    }
}
