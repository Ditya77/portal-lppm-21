<x-layouts.admin title="Ubah Data Skema Hibah" active="grants">
    <x-slot:headerActions>
        <a href="{{ route('admin.grants.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar</span>
        </a>
    </x-slot:headerActions>

    <div class="w-full max-w-2xl rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
        <header class="px-gutter-lg py-gutter-md border-b border-light-outline-variant flex items-center justify-between gap-gutter-sm">
            <h2 class="font-headline text-title-lg text-light-on-surface">Ubah Data Skema Hibah</h2>
            <span class="font-mono text-mono-md text-light-primary">{{ \Illuminate\Support\Str::upper($grant->slug) }}</span>
        </header>

        <form method="POST" action="{{ route('admin.grants.update', $grant) }}" class="p-gutter-lg flex flex-col gap-gutter-md">
            @csrf
            @method('PUT')
            @include('admin.grants._form', ['grant' => $grant])
            <footer class="pt-gutter-md border-t border-light-outline-variant flex items-center justify-end gap-gutter-sm">
                <a href="{{ route('admin.grants.index') }}" class="px-4 py-2 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-low">Batal</a>
                <button type="submit" class="px-5 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change">
                    Simpan Perubahan
                </button>
            </footer>
        </form>
    </div>
</x-layouts.admin>
