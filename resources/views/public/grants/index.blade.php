<x-layouts.app title="Daftar Hibah — LPPM Poliban">
    <h1 class="font-display text-3xl font-bold">Daftar Hibah Penelitian &amp; Pengabdian</h1>
    <p class="mt-2 text-sm text-[#4F6076]">Temukan skema hibah LPPM Poliban yang sesuai dengan bidang Anda.</p>

    <form method="GET" action="{{ route('grants.index') }}" class="mt-8 grid gap-4 rounded-xl border border-[#C2C7D1] bg-white p-4 md:grid-cols-4">
        <div class="md:col-span-2">
            <label for="q" class="mb-1 block text-xs font-bold">Cari judul</label>
            <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Kata kunci hibah"
                class="w-full rounded-lg border border-[#C2C7D1] px-3 py-2 text-sm">
        </div>
        <div>
            <label for="kategori" class="mb-1 block text-xs font-bold">Kategori</label>
            <select id="kategori" name="kategori" class="w-full rounded-lg border border-[#C2C7D1] px-3 py-2 text-sm">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(($filters['kategori'] ?? '') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="jenis" class="mb-1 block text-xs font-bold">Jenis</label>
            <select id="jenis" name="jenis" class="w-full rounded-lg border border-[#C2C7D1] px-3 py-2 text-sm">
                <option value="">Semua jenis</option>
                <option value="penelitian" @selected(($filters['jenis'] ?? '') === 'penelitian')>Penelitian</option>
                <option value="pengabdian" @selected(($filters['jenis'] ?? '') === 'pengabdian')>Pengabdian</option>
            </select>
        </div>
        <div class="md:col-span-4">
            <button type="submit" class="rounded-lg bg-[#00355F] px-4 py-2 text-sm font-bold text-white hover:bg-[#0F4C81]">
                Terapkan Filter
            </button>
        </div>
    </form>

    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @forelse ($grants as $grant)
            <article class="rounded-xl border border-[#C2C7D1] bg-white p-5">
                <span class="inline-block rounded-full bg-[#D2E4FF] px-3 py-1 text-xs font-bold text-[#0A1C30] capitalize">
                    {{ $grant->type }} · {{ $grant->year }}
                </span>
                <h2 class="font-display mt-3 text-lg font-bold">
                    <a href="{{ route('grants.show', $grant) }}" class="text-[#00355F] hover:underline">{{ $grant->title }}</a>
                </h2>
                <p class="mt-2 text-sm text-[#42474F]">{{ Str::limit($grant->summary, 140) }}</p>
                <p class="mt-4 text-xs font-bold capitalize text-[#C97F43]">{{ str_replace('_', ' ', $grant->status) }}</p>
            </article>
        @empty
            <p class="text-sm text-[#4F6076] md:col-span-3">Tidak ada hibah yang cocok dengan pencarian Anda.</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $grants->links() }}</div>
</x-layouts.app>
