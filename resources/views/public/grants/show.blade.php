@php
    $statusLabels = [
        'dibuka' => 'Dibuka',
        'segera_ditutup' => 'Segera Ditutup',
        'ditutup' => 'Ditutup',
    ];
    $statusBadge = [
        'dibuka' => 'bg-success-container text-on-success-container',
        'segera_ditutup' => 'bg-warning-container text-on-warning-container',
        'ditutup' => 'bg-light-error-container text-light-on-error-container',
    ];
    $status = $grant->status ?? 'dibuka';
@endphp

<x-layouts.app title="{{ $grant->title }} — LPPM Poliban" active="grants">
    <!-- Contextual Detail Header -->
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-gutter-xl flex flex-col gap-gutter-md">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-sm font-label text-label-md text-light-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-light-primary hover:underline">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('grants.index') }}" class="hover:text-light-primary hover:underline">Katalog Hibah</a>
                <span aria-hidden="true">/</span>
                <span class="text-light-on-surface">{{ \Illuminate\Support\Str::upper($grant->slug) }}</span>
            </nav>

            <div class="flex flex-wrap items-center gap-gutter-sm">
                <span class="font-mono text-mono-md text-light-primary px-2.5 py-1 rounded bg-light-surface-container">{{ \Illuminate\Support\Str::upper($grant->slug) }}</span>
                <span role="status" class="inline-flex items-center px-3 py-1 rounded-full {{ $statusBadge[$status] ?? $statusBadge['dibuka'] }}">
                    <span class="font-label text-label-md">{{ $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}</span>
                </span>
                <span role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                    <span class="font-label text-label-md">{{ $grant->category?->name ?? 'Hibah LPPM' }}</span>
                </span>
            </div>

            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                {{ $grant->title }}
            </h1>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md pt-gutter-sm">
                <div class="p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-0.5">
                    <span class="font-label text-label-md text-light-on-surface-variant">Kuota Proposal</span>
                    <span class="font-title text-title-lg text-light-primary tabular-nums">{{ $grant->quota !== null ? $grant->quota.' Proposal' : 'Sesuai Skema' }}</span>
                </div>
                <div class="p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-0.5">
                    <span class="font-label text-label-md text-light-on-surface-variant">Tanggal Publikasi</span>
                    <span class="font-title text-title-lg text-light-on-surface tabular-nums">{{ $grant->published_at?->translatedFormat('d F Y') ?? '-' }}</span>
                </div>
                <div class="p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-0.5">
                    <span class="font-label text-label-md text-light-on-surface-variant">Jenis Skema</span>
                    <span class="font-title text-title-lg text-light-on-surface capitalize">{{ $grant->type }}</span>
                </div>
                <div class="p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-0.5">
                    <span class="font-label text-label-md text-light-on-surface-variant">Tahun Anggaran</span>
                    <span class="font-title text-title-lg text-light-on-surface tabular-nums">{{ $grant->year }}</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content & Sidebar Action -->
    <section class="py-gutter-xl bg-light-surface">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <!-- Left Detail Column -->
            <div class="lg:col-span-8 flex flex-col gap-gutter-xl">
                <div class="p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-md text-light-on-surface">Deskripsi Skema</h2>
                    <p class="font-body text-body-lg text-light-on-surface-variant text-pretty whitespace-pre-line">
                        {{ $grant->summary ?: 'Skema hibah ini dikelola oleh LPPM Politeknik Negeri Banjarmasin untuk mendukung kegiatan penelitian dan pengabdian kepada masyarakat.' }}
                    </p>
                </div>

                @if ($grant->thumbnail_url)
                    <div class="p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md">
                        <h2 class="font-headline text-headline-md text-light-on-surface">Ilustrasi Skema</h2>
                        <img src="{{ $grant->thumbnail_url }}" alt="{{ $grant->title }}" class="w-full max-h-96 rounded border border-light-outline-variant object-cover">
                    </div>
                @endif

                <div class="p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-md text-light-on-surface">Persyaratan Pengusul &amp; Luaran Wajib</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                        <div class="flex flex-col gap-gutter-sm">
                            <h3 class="font-title text-title-md text-light-on-surface">Kriteria Tim Pengusul</h3>
                            <ul class="flex flex-col gap-2 font-body text-body-md text-light-on-surface-variant">
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-light-primary text-title-md mt-0.5" aria-hidden="true">check</span>
                                    <span>Ketua pengusul dosen tetap Poliban ber-NIDN/NIDK aktif.</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-light-primary text-title-md mt-0.5" aria-hidden="true">check</span>
                                    <span>Melibatkan mahasiswa aktif sesuai ketentuan skema {{ $grant->type }}.</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-light-primary text-title-md mt-0.5" aria-hidden="true">check</span>
                                    <span>Memiliki mitra pengguna hasil riset atau pengabdian.</span>
                                </li>
                            </ul>
                        </div>
                        <div class="flex flex-col gap-gutter-sm">
                            <h3 class="font-title text-title-md text-light-on-surface">Luaran Wajib</h3>
                            <ul class="flex flex-col gap-2 font-body text-body-md text-light-on-surface-variant">
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-light-primary text-title-md mt-0.5" aria-hidden="true">verified</span>
                                    <span>Laporan akhir pelaksanaan hibah sesuai templat LPPM.</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-light-primary text-title-md mt-0.5" aria-hidden="true">verified</span>
                                    <span>Luaran berupa publikasi ilmiah, prototipe, atau produk teknologi tepat guna.</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="material-symbols-outlined text-light-primary text-title-md mt-0.5" aria-hidden="true">verified</span>
                                    <span>Dokumentasi kegiatan dan laporan penggunaan dana.</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-md text-light-on-surface">Informasi Tahapan</h2>
                    <div class="w-full overflow-x-auto rounded border border-light-outline-variant">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                                <tr>
                                    <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant uppercase">Tahapan</th>
                                    <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant uppercase">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-light-outline-variant">
                                <tr>
                                    <td class="px-4 py-3 font-label text-label-lg text-light-on-surface">Publikasi Skema</td>
                                    <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $grant->published_at?->translatedFormat('d F Y') ?? 'Sesuai jadwal LPPM' }}</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 font-label text-label-lg text-light-on-surface">Status Pendaftaran</td>
                                    <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 font-label text-label-lg text-light-on-surface">Kategori &amp; Jenis</td>
                                    <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ $grant->category?->name ?? 'Hibah' }} • <span class="capitalize">{{ $grant->type }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Action Sidebar -->
            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg" x-data="{ feedback: false }">
                <div class="p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md">
                    <h2 class="font-title text-title-lg text-light-on-surface">Pengajuan Proposal</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        Siapkan proposal sesuai templat resmi {{ $grant->year }} dan dokumen pendukung sebelum mengajukan skema ini.
                    </p>
                    <button type="button" @click="feedback = true"
                        class="w-full inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change"
                        @disabled($status === 'ditutup')>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">upload_file</span>
                        <span>{{ $status === 'ditutup' ? 'Pendaftaran Ditutup' : 'Ajukan Proposal Sekarang' }}</span>
                    </button>
                    <a href="{{ route('grants.index') }}" class="w-full inline-flex items-center justify-center gap-gutter-sm px-5 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Katalog Hibah</span>
                    </a>

                    <div x-show="feedback" x-cloak class="p-3 rounded bg-success-container text-on-success-container font-body text-body-md" role="status">
                        Formulir pengajuan dibuka. Silakan masuk menggunakan akun dosen Poliban Anda.
                    </div>
                </div>

                <div class="p-gutter-lg rounded-md bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-sm">
                    <h3 class="font-title text-title-md text-light-on-surface">Narahubung Teknis LPPM</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Pusat Layanan Hibah — Gedung Kantor Pusat Lt. 2, Politeknik Negeri Banjarmasin.
                    </p>
                    <span class="font-mono text-mono-md text-light-primary">hibah.lppm@poliban.ac.id</span>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.app>
