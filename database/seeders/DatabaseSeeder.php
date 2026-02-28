<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Create Test User only if username not exists
        if (!User::where('username', 'testuser')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'username' => 'testuser',
            ]);
        }

        // Create single admin if environment variables provided and no admin exists
        $adminUsername = env('ADMIN_USERNAME');
        $adminPassword = env('ADMIN_PASSWORD');
        $adminName = env('ADMIN_NAME', 'Administrator');

        if ($adminUsername && $adminPassword) {
            // If a user with ADMIN_USERNAME exists, promote to admin and update password/name
            $existing = User::where('username', $adminUsername)->first();
            if ($existing) {
                $existing->is_admin = true;
                $existing->name = $adminName;
                $existing->password = Hash::make($adminPassword);
                $existing->save();
            } else {
                if (!User::where('is_admin', true)->exists()) {
                    User::create([
                        'name' => $adminName,
                        'username' => $adminUsername,
                        'password' => Hash::make($adminPassword),
                        'is_admin' => true,
                    ]);
                }
            }
        }
    }
}
