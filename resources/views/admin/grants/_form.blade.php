@php
    $categoryId = old('category_id', $grant->category_id ?? '');
    $title = old('title', $grant->title ?? '');
    $slug = old('slug', $grant->slug ?? '');
    $type = old('type', $grant->type ?? 'penelitian');
    $year = old('year', $grant->year ?? date('Y'));
    $quota = old('quota', $grant->quota ?? '');
    $status = old('status', $grant->status ?? 'dibuka');
    $summary = old('summary', $grant->summary ?? '');
    $thumbnailUrl = old('thumbnail_url', $grant->thumbnail_url ?? '');
    $publishedAt = old('published_at', isset($grant->published_at) ? $grant->published_at->format('Y-m-d\TH:i') : '');
@endphp

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label for="title" class="mb-1 block text-sm font-bold">Judul skema hibah</label>
        <input id="title" name="title" type="text" required maxlength="255" value="{{ $title }}"
            class="w-full rounded-lg border border-[#C2C7D1] bg-white px-3 py-2 text-sm focus:border-[#00355F] focus:outline-none">
        @error('title') <p class="mt-1 text-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="slug" class="mb-1 block text-sm font-bold">Slug (opsional, unik)</label>
        <input id="slug" name="slug" type="text" maxlength="255" value="{{ $slug }}" placeholder="Dibuat otomatis dari judul"
            class="w-full rounded-lg border border-[#C2C7D1] bg-white px-3 py-2 text-sm focus:border-[#00355F] focus:outline-none">
        @error('slug') <p class="mt-1 text-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category_id" class="mb-1 block text-sm font-bold">Kategori</label>
        <select id="category_id" name="category_id" required
            class="w-full rounded-lg border border-[#C2C7D1] bg-white px-3 py-2 text-sm focus:border-[#00355F] focus:outline-none">
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="type" class="mb-1 block text-sm font-bold">Jenis</label>
        <select id="type" name="type" required
            class="w-full rounded-lg border border-[#C2C7D1] bg-white px-3 py-2 text-sm focus:border-[#00355F] focus:outline-none">
            <option value="penelitian" @selected($type === 'penelitian')>Penelitian</option>
            <option value="pengabdian" @selected($type === 'pengabdian')>Pengabdian</option>
        </select>
        @error('type') <p class="mt-1 text-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="year" class="mb-1 block text-sm font-bold">Tahun</label>
        <input id="year" name="year" type="number" required min="2000" max="2100" value="{{ $year }}"
            class="w-full rounded-lg border border-[#C2C7D1] bg-white px-3 py-2 text-sm focus:border-[#00355F] focus:outline-none">
        @error('year') <p class="mt-1 text-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="quota" class="mb-1 block text-sm font-bold">Kuota (opsional)</label>
        <input id="quota" name="quota" type="number" min="0" value="{{ $quota }}"
            class="w-full rounded-lg border border-[#C2C7D1] bg-white px-3 py-2 text-sm focus:border-[#00355F] focus:outline-none">
        @error('quota') <p class="mt-1 text-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="mb-1 block text-sm font-bold">Status</label>
        <select id="status" name="status" required
            class="w-full rounded-lg border border-[#C2C7D1] bg-white px-3 py-2 text-sm focus:border-[#00355F] focus:outline-none">
            <option value="dibuka" @selected($status === 'dibuka')>Dibuka</option>
            <option value="segera_ditutup" @selected($status === 'segera_ditutup')>Segera Ditutup</option>
            <option value="ditutup" @selected($status === 'ditutup')>Ditutup</option>
        </select>
        @error('status') <p class="mt-1 text-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="published_at" class="mb-1 block text-sm font-bold">Dipublikasikan pada (opsional)</label>
        <input id="published_at" name="published_at" type="datetime-local" value="{{ $publishedAt }}"
            class="w-full rounded-lg border border-[#C2C7D1] bg-white px-3 py-2 text-sm focus:border-[#00355F] focus:outline-none">
        @error('published_at') <p class="mt-1 text-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6">
    <label for="summary" class="mb-1 block text-sm font-bold">Ringkasan</label>
    <textarea id="summary" name="summary" rows="4" maxlength="2000"
        class="w-full rounded-lg border border-[#C2C7D1] bg-white px-3 py-2 text-sm focus:border-[#00355F] focus:outline-none">{{ $summary }}</textarea>
    @error('summary') <p class="mt-1 text-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
</div>

<div class="mt-6">
    <label for="thumbnail_url" class="mb-1 block text-sm font-bold">URL thumbnail (opsional)</label>
    <input id="thumbnail_url" name="thumbnail_url" type="text" maxlength="2048" value="{{ $thumbnailUrl }}"
        class="w-full rounded-lg border border-[#C2C7D1] bg-white px-3 py-2 text-sm focus:border-[#00355F] focus:outline-none">
    @error('thumbnail_url') <p class="mt-1 text-sm text-[#BA1A1A]">{{ $message }}</p> @enderror
</div>
