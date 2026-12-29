<x-layouts.app title="Masuk — LPPM Poliban">
    <section class="py-gutter-xl lg:py-section bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center gap-gutter-lg">
            <div class="w-full max-w-md p-gutter-lg rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-md text-light-primary uppercase tracking-wider">Akses Pengelola</span>
                    <h1 class="font-headline text-headline-md text-light-on-surface">Masuk ke Portal LPPM</h1>
                    <p class="font-body text-body-md text-light-on-surface-variant">Gunakan akun admin atau editor untuk mengelola skema hibah.</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-gutter-md">
                    @csrf
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Email</span>
                        <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}"
                            class="w-full px-3.5 py-2 rounded border bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline' }}">
                        @error('email') <p class="font-body text-body-md text-light-error">{{ $message }}</p> @enderror
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Kata sandi</span>
                        <input id="password" name="password" type="password" required
                            class="w-full px-3.5 py-2 rounded border bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline' }}">
                        @error('password') <p class="font-body text-body-md text-light-error">{{ $message }}</p> @enderror
                    </label>

                    <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-5 py-3 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                        <span>Masuk ke Panel</span>
                    </button>
                </form>

                <a href="{{ route('home') }}" class="font-label text-label-md text-light-primary hover:underline text-center">Kembali ke Beranda Publik</a>
            </div>
        </div>
    </section>
</x-layouts.app>
