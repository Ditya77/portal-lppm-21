<?php

namespace Database\Seeders;

use App\Models\InstitutionProfile;
use Illuminate\Database\Seeder;

class InstitutionProfileSeeder extends Seeder
{
    public function run(): void
    {
        InstitutionProfile::updateOrCreate(
            ['key' => 'lppm'],
            [
                'chairman_name' => 'Ketua LPPM Poliban',
                'greeting' => 'Selamat datang di Portal LPPM Politeknik Negeri Banjarmasin. Kami berkomitmen mendorong penelitian terapan dan pengabdian kepada masyarakat yang berdampak bagi pembangunan daerah.',
                'vision' => 'Menjadi pusat penelitian dan pengabdian vokasi yang unggul, kolaboratif, dan berorientasi pada kemaslahatan masyarakat.',
                'missions' => [
                    'Meningkatkan kapasitas dosen dan mahasiswa dalam kegiatan penelitian berbasis teknologi terapan.',
                    'Memperluas kemitraan dengan industri, pemerintah daerah, dan masyarakat.',
                    'Menghasilkan luaran research yang dapat dimanfaatkan secara berkelanjutan.',
                ],
                'study_programs' => [
                    'Teknik Sipil',
                    'Teknik Elektro',
                    'Teknik Mesin',
                    'Akuntansi',
                    'Administrasi Bisnis',
                    'Teknologi Informasi',
                ],
                'facilities' => [
                    'Laboratorium Penelitian Terpadu',
                    'Laboratorium Komputer dan Jaringan',
                    'Ruang Rapat dan Seminar LPPM',
                    'Pusat Dokumentasi dan Publikasi Ilmiah',
                ],
            ],
        );
    }
}
