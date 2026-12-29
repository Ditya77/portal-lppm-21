<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Pembukaan Pendaftaran Hibah Penelitian 2026',
                'type' => 'pengumuman',
                'content' => 'LPPM Poliban membuka pendaftaran skema hibah penelitian tahun 2026. Proposal dikumpulkan melalui sistem informasi LPPM sesuai jadwal yang ditetapkan.',
            ],
            [
                'title' => 'LPPM Poliban Gelar Pelatihan Penyusunan Proposal',
                'type' => 'berita',
                'content' => 'Pelatihan penyusunan proposal hibah diselenggarakan untuk dosen dan peneliti guna meningkatkan kualitas rancangan penelitian dan pengabdian.',
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'type' => $post['type'],
                    'content' => $post['content'],
                    'published_at' => now(),
                ],
            );
        }
    }
}
