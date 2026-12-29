# PRD — Portal LPPM (UAS Praktik Web, Project 21)

- **Mahasiswa:** Muhfidz Aditya Rahman (C030325091) — TI 3D, POLIBAN
- **Dosen:** Arifin Noor Asyikin
- **Stack:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL & Storage (Supabase), Deploy (Vercel)

## 1. Fitur Publik
- Halaman utama: hero, sambutan ketua LPPM, berita, pengumuman, visi-misi, program studi, fasilitas, footer.
- Modul khusus LPPM: daftar hibah penelitian & pengabdian (`grants`) dengan filter/pencarian, slug unik, paginasi, dan halaman detail.

## 2. Fitur Admin & Editor
- Login & logout autentikasi Laravel.
- **Role `admin`:** akses penuh semua modul + manajemen pengguna.
- **Role `editor`:** kelola konten & hibah (`grants`, berita, pengumuman, profil/fasilitas) sesuai PRD; ditolak (`403`) pada manajemen pengguna.
- CRUD dengan validasi sisi server, upload gambar ke Supabase Storage (atau abstraksi disk yang siap ke Storage), dan paginasi.

## 3. Skema Data Utama (Minimal 4 Tabel Selain `users`)
1. `grants` (judul, slug, kategori_id, jenis, tahun, kuota, status, ringkasan, thumbnail_url, dipublikasikan_pada)
2. `grant_categories` (nama, slug)
3. `posts` (berita & pengumuman: judul, slug, tipe, isi, thumbnail_url, dipublikasikan_pada)
4. `institution_profiles` (sambutan, visi, misi, prodi_json, fasilitas_json)

## 4. Kriteria Selesai
- Responsif di `360px` dan `1366px`.
- Minimal 5 feature test lulus (`php artisan test`), termasuk `editor` mendapat `403` di manajemen pengguna.
- Supabase Data API nonaktif, migrasi PostgreSQL (`migrate --seed`) berhasil, gambar di Storage.
- URL Vercel aktif, repo GitHub bersih (tanpa `.env`/API key)