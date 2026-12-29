@props([
    'title' => 'Manajemen Skema Hibah',
    'active' => 'grants',
    'grantCount' => null,
])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — LPPM Poliban</title>
    @include('partials.tailwind-config')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased min-h-screen flex" x-data="{ menuOpen: false }">
    <!-- Desktop Persistent Sidebar -->
    <aside class="hidden lg:flex lg:w-64 lg:flex-col min-h-screen bg-light-surface-container-lowest border-r border-light-outline-variant shrink-0">
        <div class="h-16 px-gutter-lg border-b border-light-outline-variant flex items-center gap-3">
            <div class="w-9 h-9 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">school</span>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-title-md text-light-primary leading-tight">LPPM Admin</span>
                <span class="font-label text-label-md text-light-on-surface-variant leading-tight">Panel Editor Hibah</span>
            </div>
        </div>

        <nav aria-label="Navigasi Dashboard" class="flex-1 p-gutter-md flex flex-col gap-1">
            <a href="{{ route('admin.grants.index') }}" @if ($active === 'grants') aria-current="page" @endif
                class="flex items-center justify-between px-3 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change {{ $active === 'grants' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}">
                <span class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">folder_managed</span>
                    <span>Kelola Hibah</span>
                </span>
                @if ($grantCount !== null)
                    <span class="px-2 py-0.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm tabular-nums">{{ $grantCount }}</span>
                @endif
            </a>

            {{-- Manajemen pengguna khusus admin: disembunyikan untuk editor --}}
            @if (auth()->user()?->isAdmin())
                <a href="{{ route('admin.users.index') }}" @if ($active === 'users') aria-current="page" @endif
                    class="flex items-center gap-3 px-3 py-2.5 rounded font-label text-label-lg transition-colors duration-state-change {{ $active === 'users' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
                    <span>Pengguna</span>
                </a>
            @endif

            <span class="flex items-center gap-3 px-3 py-2.5 rounded text-light-outline font-label text-label-lg opacity-70" aria-disabled="true">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">description</span>
                <span>Usulan Masuk</span>
            </span>
            <span class="flex items-center gap-3 px-3 py-2.5 rounded text-light-outline font-label text-label-lg opacity-70" aria-disabled="true">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
                <span>Jadwal Seleksi</span>
            </span>
        </nav>

        <div class="p-gutter-md border-t border-light-outline-variant flex flex-col gap-gutter-sm">
            <a href="{{ route('home') }}" class="flex items-center gap-2 px-3 py-2 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low font-label text-label-md">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                <span>Lihat Portal Publik</span>
            </a>
            <div class="px-3 py-1 flex flex-col">
                <span class="font-label text-label-md text-light-on-surface">{{ auth()->user()?->name }}</span>
                <span class="font-body text-body-md text-light-on-surface-variant capitalize">{{ auth()->user()?->role }} LPPM Poliban</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded text-light-error hover:bg-light-surface-container-low font-label text-label-md">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Bar -->
        <header class="sticky top-0 z-20 min-h-16 bg-light-surface-container-lowest border-b border-light-outline-variant px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-gutter-md">
            <div class="flex items-center gap-gutter-sm min-w-0">
                <button type="button" @click="menuOpen = !menuOpen" :aria-expanded="menuOpen.toString()" aria-label="Buka navigasi admin"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                </button>
                <h1 class="font-title text-title-lg text-light-on-surface">{{ $title }}</h1>
            </div>

            <div class="flex items-center gap-gutter-sm shrink-0">
                {{ $headerActions ?? '' }}
            </div>
        </header>

        <!-- Mobile Sidebar Drawer -->
        <div x-show="menuOpen" x-cloak class="lg:hidden border-b border-light-outline-variant bg-light-surface-container-lowest px-4 py-3">
            <nav aria-label="Navigasi Admin Seluler" class="flex flex-col gap-1">
                <a href="{{ route('admin.grants.index') }}" @click="menuOpen = false"
                    class="px-3 py-2 rounded font-label text-label-lg {{ $active === 'grants' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'text-light-on-surface-variant' }}">Kelola Hibah</a>
                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('admin.users.index') }}" @click="menuOpen = false"
                        class="px-3 py-2 rounded font-label text-label-lg {{ $active === 'users' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'text-light-on-surface-variant' }}">Pengguna</a>
                @endif
                <a href="{{ route('home') }}" class="mt-2 px-3 py-2 rounded border border-light-outline-variant text-light-primary font-label text-label-lg text-center">Lihat Portal Publik</a>
            </nav>
        </div>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 flex flex-col gap-gutter-lg max-w-[1280px] w-full mx-auto">
            @if (session('status'))
                <div class="px-gutter-md py-gutter-sm rounded border border-success-container bg-success-container text-on-success-container font-body text-body-md" role="status">
                    {{ session('status') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
