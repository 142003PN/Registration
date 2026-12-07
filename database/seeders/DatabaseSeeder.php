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
        // User::factory(10)->create();

        User::updateOrCreate(
    ['email' => 'mukukangona@gmail.com'],
    [
        'name' => 'Prosper Ngona',
        'is_admin' => true,
        'email_verified_at' => now(),
        'password' => bcrypt('Mukuba@1234'),
    ]
);
    }
}