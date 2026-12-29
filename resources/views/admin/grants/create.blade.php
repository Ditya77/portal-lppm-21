<x-layouts.app title="Tambah Data Hibah — LPPM Poliban">
    <div class="mb-6">
        <a href="{{ route('admin.grants.index') }}" class="text-sm font-bold text-[#00355F] hover:underline">&larr; Kembali ke daftar hibah</a>
        <h1 class="font-display mt-3 text-2xl font-bold md:text-3xl">Tambah Data Hibah</h1>
    </div>

    <form method="POST" action="{{ route('admin.grants.store') }}" class="rounded-xl border border-[#C2C7D1] bg-white p-6">
        @csrf
        @include('admin.grants._form', ['grant' => null])
        <div class="mt-8 flex flex-wrap gap-3">
            <button type="submit" class="rounded-lg bg-[#00355F] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#0F4C81]">
                Simpan Data Hibah
            </button>
            <a href="{{ route('admin.grants.index') }}" class="rounded-lg border border-[#C2C7D1] px-5 py-2.5 text-sm font-bold text-[#00355F]">
                Batalkan
            </a>
        </div>
    </form>
</x-layouts.app>
