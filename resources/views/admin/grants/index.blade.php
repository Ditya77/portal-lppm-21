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
    $openCount = \App\Models\Grant::query()->where('status', 'dibuka')->count();
    $categoryCount = \App\Models\GrantCategory::query()->count();
    $currentYear = date('Y');
@endphp

<x-layouts.admin title="Manajemen Skema Hibah" active="grants" :grantCount="$grants->total()">
    <x-slot:headerActions>
        <a href="{{ route('admin.grants.create') }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Hibah</span>
        </a>
    </x-slot:headerActions>

    <!-- Glanceable Metrics -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md">
        <div class="p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-1">
            <span class="font-label text-label-md text-light-on-surface-variant">Total Skema</span>
            <span class="font-headline text-headline-md text-light-primary tabular-nums">{{ $grants->total() }}</span>
        </div>
        <div class="p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-1">
            <span class="font-label text-label-md text-light-on-surface-variant">Status Dibuka</span>
            <span class="font-headline text-headline-md text-success tabular-nums">{{ $openCount }}</span>
        </div>
        <div class="p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-1">
            <span class="font-label text-label-md text-light-on-surface-variant">Kategori Skema</span>
            <span class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ $categoryCount }}</span>
        </div>
        <div class="p-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-1">
            <span class="font-label text-label-md text-light-on-surface-variant">Tahun Berjalan</span>
            <span class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ $currentYear }}</span>
        </div>
    </div>

    <!-- CRUD Table Section -->
    <section class="p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md"
        x-data="{ search: '', status: 'all', isAdmin: @js(auth()->user()->isAdmin()) }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
            <div class="flex-1 max-w-md">
                <label class="flex flex-col gap-1">
                    <span class="sr-only">Cari data hibah</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3 text-light-on-surface-variant pointer-events-none" aria-hidden="true">search</span>
                        <input x-model="search" type="search" placeholder="Cari kode atau nama skema hibah..."
                            class="w-full pl-10 pr-3.5 py-2 rounded border border-light-outline bg-light-surface-container-lowest text-light-on-surface font-body text-body-md placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                </label>
            </div>
            <div class="flex items-center gap-gutter-sm">
                <select x-model="status" aria-label="Filter status hibah"
                    class="px-3 py-2 rounded border border-light-outline bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    <option value="all">Semua Status</option>
                    <option value="dibuka">Dibuka</option>
                    <option value="segera_ditutup">Segera Ditutup</option>
                    <option value="ditutup">Ditutup</option>
                </select>
            </div>
        </div>

        <div class="w-full overflow-x-auto rounded border border-light-outline-variant">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant uppercase">Kode</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant uppercase">Nama Skema Hibah</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant uppercase">Kategori</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant uppercase">Tahun</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant uppercase">Status</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant uppercase text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($grants as $grant)
                        @php
                            $grantStatus = $grant->status ?? 'dibuka';
                            $searchText = strtolower($grant->slug.' '.$grant->title);
                        @endphp
                        <tr class="grant-row hover:bg-light-surface-container-low transition-colors duration-state-change"
                            data-search="{{ $searchText }}" data-status="{{ $grantStatus }}"
                            x-show="(!search || dataSearch.includes(search.toLowerCase())) && (status === 'all' || dataStatus === status)"
                            x-data="{ dataSearch: @js($searchText), dataStatus: @js($grantStatus) }">
                            <td class="px-4 py-3 font-mono text-mono-md text-light-primary whitespace-nowrap">{{ \Illuminate\Support\Str::upper($grant->slug) }}</td>
                            <td class="px-4 py-3 font-label text-label-lg text-light-on-surface">
                                <a href="{{ route('grants.show', $grant) }}" class="hover:text-light-primary hover:underline">{{ $grant->title }}</a>
                            </td>
                            <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant whitespace-nowrap">{{ $grant->category?->name ?? '-' }}</td>
                            <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $grant->year }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-md {{ $statusBadge[$grantStatus] ?? $statusBadge['dibuka'] }}">
                                    {{ $statusLabels[$grantStatus] ?? ucfirst(str_replace('_', ' ', $grantStatus)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('admin.grants.edit', $grant) }}" class="font-label text-label-md text-light-primary hover:underline">Ubah</a>
                                    {{-- Aksi hapus khusus admin: tidak dirender maupun ditampilkan untuk editor --}}
                                    @if (auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('admin.grants.destroy', $grant) }}"
                                            x-show="isAdmin" x-data="{ confirmDelete: false }"
                                            @submit.prevent="if (confirmDelete) $el.submit()">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" @click="confirmDelete = confirm('Hapus data hibah ini?') || confirmDelete"
                                                class="font-label text-label-md text-light-error hover:underline">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr x-show="true">
                            <td colspan="6" class="px-4 py-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada data hibah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $grants->links() }}</div>
    </section>
</x-layouts.admin>
