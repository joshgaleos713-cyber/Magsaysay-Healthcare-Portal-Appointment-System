<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $username = env('ADMIN_USERNAME', 'admin');
        $password = env('ADMIN_PASSWORD', 'root');

        // Try find by email or username
        $user = User::where('email', $email)->orWhere('username', $username)->first();

        if (! $user) {
            $userData = [
                'first_name' => 'System',
                'middle_name' => null,
                'last_name' => 'Administrator',
                'name' => 'System Administrator',
                'email' => $email,
                'username' => $username,
                'password' => Hash::make($password),
                'is_admin' => true,
            ];

            if ($this->hasColumn('phone')) {
                $userData['phone'] = null;
            }

            $user = User::create($userData);

            $this->command->info("Created admin user: {$email} (password: {$password})");
        } else {
            $user->is_admin = true;
            $user->password = Hash::make($password);
            $user->save();
            $this->command->info("Promoted existing user to admin: {$user->email}");
        }
    }

    protected function hasColumn(string $column): bool
    {
        try {
            return Schema::hasColumn('users', $column);
        } catch (\Throwable $e) {
            return false;
        }
    }
}
