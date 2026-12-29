<x-layouts.app title="Kelola Hibah — LPPM Poliban">
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl font-bold md:text-3xl">Kelola Hibah</h1>
            <p class="mt-1 text-sm text-[#4F6076]">Daftar skema hibah penelitian dan pengabdian LPPM.</p>
        </div>
        <a href="{{ route('admin.grants.create') }}"
            class="rounded-lg bg-[#00355F] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#0F4C81]">
            Tambah Data Hibah
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-[#C2C7D1] bg-white">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="bg-[#F3F3F8] text-[#42474F]">
                <tr>
                    <th class="px-4 py-3 font-bold">Judul</th>
                    <th class="px-4 py-3 font-bold">Kategori</th>
                    <th class="px-4 py-3 font-bold">Jenis</th>
                    <th class="px-4 py-3 font-bold">Tahun</th>
                    <th class="px-4 py-3 font-bold">Status</th>
                    <th class="px-4 py-3 font-bold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#EDEDF3]">
                @forelse ($grants as $grant)
                    <tr>
                        <td class="px-4 py-3">
                            <a href="{{ route('grants.show', $grant) }}" class="font-bold text-[#00355F] hover:underline">{{ $grant->title }}</a>
                            <div class="text-xs text-[#42474F]">{{ $grant->slug }}</div>
                        </td>
                        <td class="px-4 py-3">{{ $grant->category->name }}</td>
                        <td class="px-4 py-3 capitalize">{{ $grant->type }}</td>
                        <td class="px-4 py-3">{{ $grant->year }}</td>
                        <td class="px-4 py-3 capitalize">{{ str_replace('_', ' ', $grant->status) }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-3">
                                <a href="{{ route('admin.grants.edit', $grant) }}" class="font-bold text-[#00355F] hover:underline">Ubah</a>
                                <form method="POST" action="{{ route('admin.grants.destroy', $grant) }}"
                                    x-data="{ confirmDelete: false }" @submit.prevent="if (confirmDelete) $el.submit()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" @click="confirmDelete = confirm('Hapus data hibah ini?') || confirmDelete"
                                        class="font-bold text-[#BA1A1A] hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-[#4F6076]">Belum ada data hibah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $grants->links() }}</div>
</x-layouts.app>
