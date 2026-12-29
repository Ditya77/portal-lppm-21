<x-layouts.app title="{{ $grant->title }} — LPPM Poliban">
    <a href="{{ route('grants.index') }}" class="text-sm font-bold text-[#00355F] hover:underline">&larr; Kembali ke daftar hibah</a>

    <article class="mt-6 rounded-xl border border-[#C2C7D1] bg-white p-6 md:p-8">
        <p class="text-xs font-bold uppercase tracking-wide text-[#C97F43]">
            {{ $grant->category->name }} · {{ $grant->type }} · {{ $grant->year }}
        </p>
        <h1 class="font-display mt-3 text-2xl font-bold md:text-3xl">{{ $grant->title }}</h1>
        <p class="mt-2 text-sm capitalize text-[#4F6076]">Status: {{ str_replace('_', ' ', $grant->status) }}</p>
        @if ($grant->quota !== null)
            <p class="mt-1 text-sm text-[#4F6076]">Kuota: {{ $grant->quota }} proposal</p>
        @endif
        @if ($grant->thumbnail_url)
            <img src="{{ $grant->thumbnail_url }}" alt="{{ $grant->title }}" class="mt-6 max-h-80 w-full rounded-lg object-cover">
        @endif
        <div class="mt-6 whitespace-pre-line text-sm leading-relaxed text-[#191C1F]">
            {{ $grant->summary }}
        </div>
    </article>
</x-layouts.app>
