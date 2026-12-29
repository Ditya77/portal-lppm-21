<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portal LPPM Poliban' }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-primary: #00355F;
            --color-primary-container: #0F4C81;
            --color-accent: #C97F43;
            --color-surface: #F9F9FE;
            --color-surface-low: #F3F3F8;
            --color-outline-variant: #C2C7D1;
            --color-on-surface: #191C1F;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@700&family=PT+Sans:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'PT Sans', sans-serif; background-color: #F9F9FE; color: #191C1F; }
        h1, h2, h3.font-display { font-family: 'Libre Baskerville', serif; }
    </style>
</head>
<body class="min-h-screen">
    <header class="bg-[#00355F] text-white">
        <div class="mx-auto max-w-[1280px] px-4 py-4 flex flex-wrap items-center justify-between gap-4" x-data="{ open: false }">
            <a href="{{ route('home') }}" class="font-display text-lg font-bold leading-snug">LPPM Poliban</a>
            <button type="button" class="md:hidden rounded-lg border border-white/30 px-3 py-1.5 text-sm" @click="open = !open" aria-label="Buka menu">Menu</button>
            <nav class="w-full md:w-auto md:flex items-center gap-6 text-sm" :class="open ? 'block' : 'hidden md:flex'">
                <a href="{{ route('grants.index') }}" class="block py-1 hover:underline">Daftar Hibah</a>
                @auth
                    <a href="{{ route('admin.grants.index') }}" class="block py-1 hover:underline">Kelola Hibah</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.users.index') }}" class="block py-1 hover:underline">Pengguna</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block py-1 text-left hover:underline">Keluar ({{ auth()->user()->name }})</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block py-1 hover:underline">Masuk</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-[1280px] px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-lg border border-[#DCFCE7] bg-[#DCFCE7] px-4 py-3 text-sm text-[#14532D]" role="status">
                {{ session('status') }}
            </div>
        @endif
        {{ $slot }}
    </main>
</body>
</html>
