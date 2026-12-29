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
        $this->call([
            GrantCategorySeeder::class,
            GrantSeeder::class,
            PostSeeder::class,
            InstitutionProfileSeeder::class,
        ]);

        // Akun dibuat melalui factory tanpa kredensial tetap di repositori.
        if (User::count() === 0) {
            User::factory()->admin()->create();
            User::factory()->editor()->create();
        }
    }
}
