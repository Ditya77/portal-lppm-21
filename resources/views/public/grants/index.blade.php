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
@endphp

<x-layouts.app title="Katalog Hibah — LPPM Poliban" active="grants">
    <!-- Page Header -->
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-gutter-xl flex flex-col gap-gutter-sm">
            <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Direktori Pendanaan</span>
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
                Katalog Skema Hibah Penelitian &amp; Pengabdian
            </h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                Telusuri skema pendanaan internal Poliban dan hibah kompetitif nasional berdasarkan kategori, tahun anggaran, serta status pendaftaran.
            </p>
        </div>
    </section>

    <!-- Filter Toolbar & Grants Grid -->
    <section class="py-gutter-xl bg-light-surface">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-gutter-lg"
            x-data="{
                q: @js($filters['q'] ?? ''),
                kategori: @js($filters['kategori'] ?? ''),
                jenis: @js($filters['jenis'] ?? ''),
                submit() { this.$refs.filterForm.submit(); },
                resetFilters() { this.q = ''; this.kategori = ''; this.jenis = ''; this.$refs.filterForm.submit(); }
            }">

            <!-- Filter Bar -->
            <form id="filter-form" x-ref="filterForm" method="GET" action="{{ route('grants.index') }}"
                class="p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
                    <div class="md:col-span-6">
                        <label for="q" class="flex flex-col gap-1.5">
                            <span class="font-label text-label-md text-light-on-surface">Cari Skema atau Kata Kunci</span>
                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant pointer-events-none" aria-hidden="true">search</span>
                                <input id="q" name="q" x-model="q" @input.debounce.500ms="submit()" type="search" value="{{ $filters['q'] ?? '' }}"
                                    placeholder="Contoh: Vokasi, Lahan Basah, UMKM..."
                                    class="w-full pl-10 pr-3.5 py-2.5 rounded border border-light-outline bg-light-surface-container-lowest text-light-on-surface font-body text-body-md placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                            </div>
                        </label>
                    </div>

                    <div class="md:col-span-3">
                        <label for="kategori" class="flex flex-col gap-1.5">
                            <span class="font-label text-label-md text-light-on-surface">Kategori Skema</span>
                            <select id="kategori" name="kategori" x-model="kategori" @change="submit()"
                                class="w-full px-3.5 py-2.5 rounded border border-light-outline bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                                <option value="">Semua Skema</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->slug }}" @selected(($filters['kategori'] ?? '') === $category->slug)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>

                    <div class="md:col-span-3">
                        <label for="jenis" class="flex flex-col gap-1.5">
                            <span class="font-label text-label-md text-light-on-surface">Jenis Hibah</span>
                            <select id="jenis" name="jenis" x-model="jenis" @change="submit()"
                                class="w-full px-3.5 py-2.5 rounded border border-light-outline bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                                <option value="">Semua Jenis</option>
                                <option value="penelitian" @selected(($filters['jenis'] ?? '') === 'penelitian')>Penelitian</option>
                                <option value="pengabdian" @selected(($filters['jenis'] ?? '') === 'pengabdian')>Pengabdian</option>
                            </select>
                        </label>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
                    <span class="font-body text-body-md text-light-on-surface-variant">Menampilkan {{ $grants->total() }} skema hibah</span>
                    <div class="flex items-center gap-gutter-md">
                        <button type="submit" class="font-label text-label-md text-light-primary hover:underline">Terapkan Filter</button>
                        @if (($filters['q'] ?? '') !== '' || ($filters['kategori'] ?? '') !== '' || ($filters['jenis'] ?? '') !== '')
                            <button type="button" @click="resetFilters()" class="font-label text-label-md text-light-primary hover:underline">Atur Ulang Filter</button>
                        @endif
                    </div>
                </div>
            </form>

            <!-- Grants Grid -->
            @if ($grants->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($grants as $grant)
                        @php
                            $status = $grant->status ?? 'dibuka';
                        @endphp
                        <article class="flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant">
                            <div class="flex flex-col gap-gutter-md">
                                <header class="flex items-start justify-between gap-gutter-sm">
                                    <span class="font-mono text-mono-md text-light-primary">{{ \Illuminate\Support\Str::upper($grant->slug) }}</span>
                                    <span role="status" class="inline-flex items-center px-3 py-1 rounded-full shrink-0 {{ $statusBadge[$status] ?? $statusBadge['dibuka'] }}">
                                        <span class="font-label text-label-md">{{ $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}</span>
                                    </span>
                                </header>
                                <div class="flex flex-col gap-gutter-xs">
                                    <h2 class="font-title text-title-lg text-light-on-surface text-balance">
                                        <a href="{{ route('grants.show', $grant) }}" class="hover:text-light-primary hover:underline">{{ $grant->title }}</a>
                                    </h2>
                                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ \Illuminate\Support\Str::limit($grant->summary, 160) }}</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-gutter-sm">
                                    <span class="px-2.5 py-0.5 rounded bg-light-surface-container text-light-on-surface-variant font-label text-label-md">
                                        {{ $grant->category?->name ?? 'Hibah' }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded bg-light-surface-container text-light-on-surface-variant font-label text-label-md capitalize">{{ $grant->type }}</span>
                                    <span class="font-body text-body-md text-light-on-surface-variant tabular-nums">Tahun: {{ $grant->year }}</span>
                                </div>
                            </div>
                            <footer class="flex items-center justify-between pt-gutter-md border-t border-light-outline-variant">
                                <span class="font-title text-title-md text-light-on-surface tabular-nums">
                                    {{ $grant->quota !== null ? $grant->quota.' Kuota Proposal' : 'Skema '.$grant->year }}
                                </span>
                                <a href="{{ route('grants.show', $grant) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
                                    <span>Lihat Detail</span>
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                </a>
                            </footer>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="p-gutter-xl rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-center flex flex-col items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-headline-lg text-light-on-surface-variant" aria-hidden="true">search_off</span>
                    <h3 class="font-title text-title-lg text-light-on-surface">Tidak Ada Skema Hibah yang Cocok</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-prose">
                        Coba ubah kata kunci pencarian atau atur ulang filter kategori dan jenis hibah.
                    </p>
                    <a href="{{ route('grants.index') }}" class="mt-gutter-sm font-label text-label-lg text-light-primary hover:underline">Atur Ulang Filter</a>
                </div>
            @endif

            <div>{{ $grants->links() }}</div>
        </div>
    </section>
</x-layouts.app>
