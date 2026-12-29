<x-layouts.app title="Masuk — LPPM Poliban">
    <div class="mx-auto max-w-md rounded-xl border border-[#C2C7D1] bg-white p-6 md:p-8">
        <h1 class="font-display text-2xl font-bold">Masuk ke Portal LPPM</h1>
        <p class="mt-2 text-sm text-[#4F6076]">Gunakan akun admin atau editor untuk mengelola konten.</p>

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="mb-1 block text-sm font-bold">Email</label>
                <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}"
                    class="w-full rounded-lg border border-[#C2C7D1] px-3 py-2 text-sm focus:border-[#00355F] focus:outline-none">
                @error('email') <p class="mt-1 text-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-bold">Kata sandi</label>
                <input id="password" name="password" type="password" required
                    class="w-full rounded-lg border border-[#C2C7D1] px-3 py-2 text-sm focus:border-[#00355F] focus:outline-none">
                @error('password') <p class="mt-1 text-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full rounded-lg bg-[#00355F] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#0F4C81]">
                Masuk
            </button>
        </form>
    </div>
</x-layouts.app>
