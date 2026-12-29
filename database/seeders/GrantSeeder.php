<?php

namespace Database\Seeders;

use App\Models\Grant;
use App\Models\GrantCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GrantSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(GrantCategorySeeder::class);

        $grants = [
            [
                'title' => 'Hibah Penelitian Dasar Unggulan Poliban 2026',
                'type' => 'penelitian',
                'year' => 2026,
                'quota' => 12,
                'status' => 'dibuka',
                'summary' => 'Skema pendanaan untuk penelitian dasar yang menghasilkan luaran ilmiah dan memperkuat kapasitas dosen peneliti Poliban.',
            ],
            [
                'title' => 'Hibah Pengabdian kepada Masyarakat Desa Binaan 2026',
                'type' => 'pengabdian',
                'year' => 2026,
                'quota' => 20,
                'status' => 'segera_ditutup',
                'summary' => 'Program pengabdian berbasis keahlian vokasi untuk mitra desa, UMKM, dan industri lokal di Kalimantan Selatan.',
            ],
            [
                'title' => 'Hibah Kemitraan Penelitian Industri 2025',
                'type' => 'penelitian',
                'year' => 2025,
                'quota' => 8,
                'status' => 'ditutup',
                'summary' => 'Dukungan kolaborasi riset terapan antara dosen Poliban dan mitra industri untuk penyelesaian masalah teknis.',
            ],
        ];

        $categoryIds = GrantCategory::query()->pluck('id', 'slug');
        $categorySlugs = [
            Str::slug('Penelitian Dasar Unggulan Perguruan Tinggi'),
            Str::slug('Pengabdian kepada Masyarakat Berbasis Politeknik'),
            Str::slug('Kemitraan Penelitian dan Pengabdian'),
        ];

        foreach ($grants as $index => $grant) {
            Grant::updateOrCreate(
                ['slug' => Str::slug($grant['title'])],
                [
                    'category_id' => $categoryIds[$categorySlugs[$index]] ?? GrantCategory::query()->value('id'),
                    'title' => $grant['title'],
                    'type' => $grant['type'],
                    'year' => $grant['year'],
                    'quota' => $grant['quota'],
                    'status' => $grant['status'],
                    'summary' => $grant['summary'],
                    'published_at' => now()->subDays($index * 7),
                ],
            );
        }
    }
}
