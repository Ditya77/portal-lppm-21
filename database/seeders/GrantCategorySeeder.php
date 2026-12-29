<?php

namespace Database\Seeders;

use App\Models\GrantCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GrantCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Penelitian Dasar Unggulan Perguruan Tinggi',
            'Penelitian Terapan Unggulan Perguruan Tinggi',
            'Pengabdian kepada Masyarakat Berbasis Politeknik',
            'Kemitraan Penelitian dan Pengabdian',
        ];

        foreach ($categories as $name) {
            GrantCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name],
            );
        }
    }
}
