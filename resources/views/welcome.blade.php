@php
    $profile = \Illuminate\Support\Facades\Schema::hasTable('institution_profiles')
        ? \App\Models\InstitutionProfile::query()->where('key', 'lppm')->first()
        : null;
    $posts = \Illuminate\Support\Facades\Schema::hasTable('posts')
        ? \App\Models\Post::query()->latest('published_at')->limit(3)->get()
        : collect();

    $vision = $profile?->vision ?? 'Menjadi pusat unggulan penelitian terapan dan pengabdian kepada masyarakat berbasis teknologi vokasi yang berdaya saing nasional serta berwawasan lingkungan lahan basah pada tahun 2030.';
    $missions = $profile?->missions ?? [
        'Menyelenggarakan penelitian terapan multidisiplin yang berorientasi pada produk, prototipe industri, dan kekayaan intelektual.',
        'Melaksanakan pengabdian kepada masyarakat berbasis transfer teknologi tepat guna bagi UMKM dan desa binaan di Kalimantan Selatan.',
        'Memperkuat tata kelola hibah, publikasi ilmiah bereputasi, dan kemitraan strategis dengan dunia usaha dan industri (DUDI).',
        'Mengembangkan kapasitas dosen pemula serta keterlibatan aktif mahasiswa dalam ekosistem riset vokasi.',
    ];
    $facilities = $profile?->facilities ?? [
        'Laboratorium Penelitian Terpadu',
        'Laboratorium Komputer dan Jaringan',
        'Ruang Rapat dan Seminar LPPM',
        'Pusat Dokumentasi dan Publikasi Ilmiah',
    ];
@endphp

<x-layouts.app title="Portal LPPM Politeknik Negeri Banjarmasin — Beranda" active="home">
    <!-- Hero Section -->
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-gutter-xl lg:py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified</span>
                    <span class="font-label text-label-md">Penerimaan Proposal Hibah Tahun Anggaran 2026 Dibuka</span>
                </div>
                <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">
                    Pusat Riset Terapan &amp; Pengabdian Vokasi Kalimantan Selatan
                </h1>
                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                    Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) Politeknik Negeri Banjarmasin mendorong inovasi teknologi tepat guna, hilirisasi produk industri, serta pemberdayaan masyarakat lahan basah.
                </p>
                <div class="flex flex-wrap items-center gap-gutter-md">
                    <a href="{{ route('grants.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change">
                        <span>Jelajahi Katalog Hibah</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="#visi-misi" class="inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary transition-colors duration-state-change">
                        <span>Pelajari Profil LPPM</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container">
                    <img src="{{ asset('images/lppm/beranda-hero.png') }}" alt="Gedung Kampus Utama Politeknik Negeri Banjarmasin" class="w-full h-64 sm:h-80 lg:h-96 object-cover">
                </div>
            </div>
        </div>

        <!-- Key Metrics Strip -->
        <div class="bg-light-surface-container-low border-t border-light-outline-variant">
            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-gutter-lg grid grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
                <div class="flex flex-col gap-1">
                    <span class="font-headline text-headline-md text-light-primary tabular-nums">18 Skema</span>
                    <span class="font-body text-body-md text-light-on-surface-variant">Program Hibah Aktif 2026</span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="font-headline text-headline-md text-light-primary tabular-nums">Rp 4,2 M</span>
                    <span class="font-body text-body-md text-light-on-surface-variant">Alokasi Pendanaan Tahunan</span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="font-headline text-headline-md text-light-primary tabular-nums">142 Judul</span>
                    <span class="font-body text-body-md text-light-on-surface-variant">Riset &amp; Pengabdian Didanai</span>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="font-headline text-headline-md text-light-primary tabular-nums">64 Paten</span>
                    <span class="font-body text-body-md text-light-on-surface-variant">HKI &amp; Teknologi Tepat Guna</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Sambutan Ketua LPPM -->
    <section class="py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-4">
                <div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                    <img src="{{ asset('images/lppm/beranda-ketua.png') }}" alt="Potret Ketua LPPM Politeknik Negeri Banjarmasin" class="w-full h-80 lg:h-96 object-cover object-top">
                </div>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Sambutan Ketua LPPM</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                    Menjembatani Inovasi Kampus Vokasi dengan Kebutuhan Nyata Masyarakat
                </h2>
                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                    {{ $profile?->greeting ?? '"Sebagai institusi pendidikan tinggi vokasi di Kalimantan Selatan, Politeknik Negeri Banjarmasin berkomitmen menghasilkan riset terapan yang langsung menjawab tantangan industri lokal, infrastruktur lahan basah, serta kemandirian UMKM daerah."' }}
                </p>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-prose text-pretty">
                    Melalui portal terpadu ini, kami mempermudah dosen peneliti dan mitra eksternal mengakses skema pendanaan hibah internal maupun nasional secara transparan, akuntabel, dan terukur.
                </p>
                <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-col gap-0.5">
                    <span class="font-title text-title-md text-light-on-surface">{{ $profile?->chairman_name ?? 'Dr. Ir. H. Ahmad Fauzi, M.T.' }}</span>
                    <span class="font-body text-body-md text-light-on-surface-variant">Ketua LPPM Politeknik Negeri Banjarmasin</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi & Misi -->
    <section id="visi-misi" class="py-gutter-xl lg:py-section bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-gutter-xl">
            <div class="max-w-prose flex flex-col gap-gutter-sm">
                <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Arah Kebijakan</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">Visi &amp; Misi LPPM Poliban</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
                <div class="lg:col-span-5 p-gutter-lg rounded-md bg-light-primary text-light-on-primary flex flex-col justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-sm">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">flag</span>
                        <h3 class="font-headline text-headline-md">Visi Institusi</h3>
                        <p class="font-body text-body-lg text-pretty">{{ $vision }}</p>
                    </div>
                    <span class="font-label text-label-md opacity-90">Rencana Induk Penelitian 2025–2030</span>
                </div>

                <div class="lg:col-span-7 p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md">
                    <h3 class="font-headline text-headline-md text-light-on-surface">Misi Utama</h3>
                    <ul class="flex flex-col gap-gutter-md">
                        @foreach ($missions as $mission)
                            <li class="flex items-start gap-gutter-md">
                                <span class="material-symbols-outlined text-light-primary shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                <span class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $mission }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Studi & Fokus Riset -->
    <section id="program-studi" class="py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm max-w-prose">
                    <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Klaster Keilmuan</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">Jurusan &amp; Program Studi Terlibat</h2>
                </div>
                <a href="{{ route('grants.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
                    <span>Lihat Skema per Bidang</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @php
                $clusters = [
                    ['icon' => 'engineering', 'count' => '4 Prodi', 'name' => 'Teknik Sipil & Kebumian', 'desc' => 'Rekayasa konstruksi lahan gambut, geoteknik pertambangan, dan sistem drainase perkotaan berkelanjutan.', 'programs' => 'D3 Teknik Sipil • D4 TRKJJ • D3 Pertambangan'],
                    ['icon' => 'precision_manufacturing', 'count' => '3 Prodi', 'name' => 'Teknik Mesin', 'desc' => 'Perancangan alat berat, mesin pengolahan hasil pertanian rawa, serta konversi energi terbarukan.', 'programs' => 'D3 Teknik Mesin • D3 Alat Berat • D4 TRM'],
                    ['icon' => 'memory', 'count' => '5 Prodi', 'name' => 'Teknik Elektro & Informatika', 'desc' => 'Otomasi industri, sistem tenaga listrik cerdas, IoT pemantau kualitas air, dan rekayasa perangkat lunak.', 'programs' => 'D3 Teknik Listrik • D3 Teknik Informatika • D4 SIKC'],
                    ['icon' => 'account_balance', 'count' => '3 Prodi', 'name' => 'Akuntansi & Keuangan', 'desc' => 'Sistem informasi akuntansi UMKM, tata kelola keuangan desa, serta audit perbankan syariah daerah.', 'programs' => 'D3 Akuntansi • D4 Akuntansi Lembaga Keuangan Syariah'],
                    ['icon' => 'storefront', 'count' => '3 Prodi', 'name' => 'Administrasi Bisnis', 'desc' => 'Digitalisasi rantai pasok produk lokal sasirangan, manajemen ekspor, dan pemasaran pariwisata sungai.', 'programs' => 'D3 Administrasi Bisnis • D4 Bisnis Digital'],
                    ['icon' => 'hub', 'count' => 'Lintas Jurusan', 'name' => 'Pusat Studi Lahan Basah', 'desc' => 'Konsorsium riset kolaboratif lintas jurusan untuk solusi terpadu kawasan sungai dan rawa Kalimantan.', 'programs' => null],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($clusters as $cluster)
                    <article class="p-gutter-lg rounded-md {{ $cluster['programs'] ? 'bg-light-surface-container-lowest' : 'bg-light-surface-container-low' }} border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between">
                                <span class="material-symbols-outlined text-light-primary text-headline-md" aria-hidden="true">{{ $cluster['icon'] }}</span>
                                <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $cluster['count'] }}</span>
                            </div>
                            <h3 class="font-title text-title-lg text-light-on-surface">{{ $cluster['name'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $cluster['desc'] }}</p>
                        </div>
                        @if ($cluster['programs'])
                            <span class="font-label text-label-md text-light-primary">{{ $cluster['programs'] }}</span>
                        @else
                            <a href="{{ route('grants.index') }}" class="font-label text-label-lg text-light-primary hover:underline">Ajukan Riset Kolaboratif →</a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Fasilitas Penelitian & Pengabdian -->
    <section id="fasilitas" class="py-gutter-xl lg:py-section bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Sarana Pendukung</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                    Fasilitas Laboratorium &amp; Sentra HKI Terpadu
                </h2>
                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                    LPPM memfasilitasi peneliti dengan akses laboratorium uji terakreditasi, bengkel manufaktur prototipe, serta pendampingan pendaftaran paten dan hak cipta.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-sm">
                    @foreach ($facilities as $facility)
                        <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-1">
                            <span class="font-title text-title-md text-light-on-surface">{{ $facility }}</span>
                            <span class="font-body text-body-md text-light-on-surface-variant">Sarana penunjang kegiatan penelitian dan pengabdian LPPM Poliban.</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                    <img src="{{ asset('images/lppm/beranda-fasilitas.jpg') }}" alt="Fasilitas Laboratorium dan Sentra HKI LPPM Poliban" class="w-full h-80 object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- Berita & Pengumuman Terbaru -->
    <section id="berita" class="py-gutter-xl lg:py-section bg-light-surface">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Informasi Terkini</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Berita &amp; Pengumuman Terbaru</h2>
                </div>
                <a href="{{ route('grants.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
                    <span>Lihat Semua Pengumuman</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
                <article class="lg:col-span-6 rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest flex flex-col">
                    <img src="{{ asset('images/lppm/beranda-berita.png') }}" alt="Seminar Nasional Riset Terapan dan Pameran Prototipe Poliban" class="w-full h-56 sm:h-64 object-cover">
                    <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center gap-gutter-sm">
                                <span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md">Kegiatan</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">24 Maret 2026</span>
                            </div>
                            <h3 class="font-headline text-headline-md text-light-on-surface text-balance">
                                Call for Paper: Seminar Nasional Inovasi Vokasi Kalimantan Selatan 2026
                            </h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                LPPM Poliban mengundang peneliti politeknik dan perguruan tinggi se-Indonesia untuk memaparkan hasil riset terapan dan hilirisasi produk unggulan daerah.
                            </p>
                        </div>
                        <a href="{{ route('grants.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
                            <span>Baca Selengkapnya</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </article>

                <div class="lg:col-span-6 flex flex-col gap-gutter-md">
                    @forelse ($posts as $post)
                        <div class="flex-1 flex flex-col justify-between gap-gutter-sm p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change">
                            <header class="flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-md text-light-primary uppercase">
                                    {{ $post->type }} • {{ $post->published_at?->translatedFormat('d F Y') ?? '-' }}
                                </span>
                                <h3 class="font-title text-title-lg text-light-on-surface">{{ $post->title }}</h3>
                            </header>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ \Illuminate\Support\Str::limit($post->content, 160) }}</p>
                        </div>
                    @empty
                        <a href="{{ route('grants.index') }}" class="flex-1 flex flex-col justify-between gap-gutter-sm p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change">
                            <header class="flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-md text-light-primary">Pengumuman • 18 Maret 2026</span>
                                <h3 class="font-title text-title-lg text-light-on-surface">Pembukaan Penerimaan Proposal Hibah Internal Poliban Gelombang I</h3>
                            </header>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                Pengajuan proposal skema Penelitian Terapan, Dosen Pemula, dan Pengabdian Masyarakat dibuka hingga 30 April 2026.
                            </p>
                        </a>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
