@props(['title' => 'Portal LPPM Poliban', 'active' => 'home'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @include('partials.tailwind-config')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased min-h-screen flex flex-col">
    <!-- Shared Public Header -->
    <header class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant"
        x-data="{ open: false }">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-gutter-md">
            <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">school</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-headline text-title-md text-light-primary leading-tight">LPPM POLIBAN</span>
                    <span class="font-label text-label-md text-light-on-surface-variant leading-tight hidden sm:block">Politeknik Negeri Banjarmasin</span>
                </div>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg">
                <a href="{{ route('home') }}" @if ($active === 'home') aria-current="page" @endif
                    class="font-label text-label-lg py-1 transition-colors duration-state-change {{ $active === 'home' ? 'text-light-primary border-b-2 border-light-primary' : 'text-light-on-surface-variant hover:text-light-primary' }}">Beranda</a>
                <a href="{{ route('grants.index') }}" @if ($active === 'grants') aria-current="page" @endif
                    class="font-label text-label-lg py-1 transition-colors duration-state-change {{ $active === 'grants' ? 'text-light-primary border-b-2 border-light-primary' : 'text-light-on-surface-variant hover:text-light-primary' }}">Katalog Hibah</a>
                <a href="{{ route('home') }}#program-studi" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary py-1 transition-colors duration-state-change">Program Studi</a>
                <a href="{{ route('home') }}#fasilitas" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary py-1 transition-colors duration-state-change">Fasilitas</a>
                <a href="{{ route('home') }}#berita" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-primary py-1 transition-colors duration-state-change">Berita</a>
            </nav>

            <div class="flex items-center gap-gutter-sm">
                @auth
                    <a href="{{ route('admin.grants.index') }}" class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                        <span>Portal Admin</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                        <span>Masuk</span>
                    </a>
                @endauth
                <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-label="Buka menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                </button>
            </div>
        </div>

        <div x-show="open" x-cloak class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-4 py-4">
            <nav aria-label="Navigasi Seluler" class="flex flex-col gap-gutter-sm">
                <a href="{{ route('home') }}" class="px-3 py-2 rounded font-label text-label-lg {{ $active === 'home' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'text-light-on-surface hover:bg-light-surface-container-low' }}">Beranda</a>
                <a href="{{ route('grants.index') }}" class="px-3 py-2 rounded font-label text-label-lg {{ $active === 'grants' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'text-light-on-surface hover:bg-light-surface-container-low' }}">Katalog Hibah</a>
                <a href="{{ route('home') }}#program-studi" class="px-3 py-2 rounded text-light-on-surface hover:bg-light-surface-container-low font-label text-label-lg">Program Studi</a>
                <a href="{{ route('home') }}#fasilitas" class="px-3 py-2 rounded text-light-on-surface hover:bg-light-surface-container-low font-label text-label-lg">Fasilitas</a>
                <a href="{{ route('home') }}#berita" class="px-3 py-2 rounded text-light-on-surface hover:bg-light-surface-container-low font-label text-label-lg">Berita</a>
                @auth
                    <a href="{{ route('admin.grants.index') }}" class="mt-2 px-3 py-2 rounded border border-light-outline-variant text-light-primary font-label text-label-lg text-center">Portal Admin</a>
                @else
                    <a href="{{ route('login') }}" class="mt-2 px-3 py-2 rounded border border-light-outline-variant text-light-primary font-label text-label-lg text-center">Masuk</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <!-- Shared Public Footer -->
    <footer class="bg-light-inverse-surface text-light-inverse-on-surface border-t border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
            <div class="md:col-span-5 flex flex-col gap-gutter-sm">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
                    </div>
                    <span class="font-headline text-title-lg">LPPM Politeknik Negeri Banjarmasin</span>
                </div>
                <p class="font-body text-body-md opacity-85 max-w-prose">
                    Jl. Brigjen H. Hasan Basri, Komp. Kampus UNLAM Kayutangi, Banjarmasin Utara, Kalimantan Selatan 70123.
                </p>
            </div>

            <div class="md:col-span-3 flex flex-col gap-gutter-sm">
                <h3 class="font-label text-label-lg uppercase tracking-wider">Navigasi Portal</h3>
                <ul class="flex flex-col gap-2 font-body text-body-md opacity-90">
                    <li><a href="{{ route('home') }}" class="hover:underline">Beranda LPPM</a></li>
                    <li><a href="{{ route('grants.index') }}" class="hover:underline">Katalog Hibah</a></li>
                    @auth
                        <li><a href="{{ route('admin.grants.index') }}" class="hover:underline">Dashboard Admin/Editor</a></li>
                    @endauth
                </ul>
            </div>

            <div class="md:col-span-4 flex flex-col gap-gutter-sm">
                <h3 class="font-label text-label-lg uppercase tracking-wider">Layanan &amp; Kontak</h3>
                <ul class="flex flex-col gap-2 font-body text-body-md opacity-90">
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">mail</span>
                        <span>lppm@poliban.ac.id</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">call</span>
                        <span>(0511) 3305052</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">schedule</span>
                        <span>Senin–Jumat, 08.00–16.00 WITA</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="border-t border-light-outline py-gutter-md">
            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 font-body text-body-md opacity-80">
                <span>© 2026 LPPM Politeknik Negeri Banjarmasin. Hak Cipta Dilindungi.</span>
                <span>Portal Akademik Resmi</span>
            </div>
        </div>
    </footer>
</body>
</html>
