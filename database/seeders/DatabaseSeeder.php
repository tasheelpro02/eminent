<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin Role
        $adminRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Admin']);

        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'Admin@eminent.ae'],
            [
                'name' => 'Administrator',
                'password' => \Illuminate\Support\Facades\Hash::make('Password'),
            ]
        );

        // Assign Role
        $admin->assignRole($adminRole);

        echo "Admin user created: Admin@eminent.ae / Password\n";
    }
}
