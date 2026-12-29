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

    $inputClass = 'w-full px-3.5 py-2 rounded border bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary';
    $labelClass = 'flex flex-col gap-1.5';
    $labelTextClass = 'font-label text-label-md text-light-on-surface';
@endphp

<div class="flex flex-col gap-gutter-md">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Nama Skema Hibah</span>
            <input id="title" name="title" type="text" required maxlength="255" value="{{ $title }}" placeholder="Contoh: Penelitian Terapan Vokasi Unggulan"
                class="{{ $inputClass }} {{ $errors->has('title') ? 'border-light-error' : 'border-light-outline' }}">
            @error('title') <p class="font-body text-body-md text-light-error">{{ $message }}</p> @enderror
        </label>

        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Slug (opsional, unik)</span>
            <input id="slug" name="slug" type="text" maxlength="255" value="{{ $slug }}" placeholder="Dibuat otomatis dari judul"
                class="{{ $inputClass }} font-mono text-mono-md {{ $errors->has('slug') ? 'border-light-error' : 'border-light-outline' }}">
            @error('slug') <p class="font-body text-body-md text-light-error">{{ $message }}</p> @enderror
        </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Kategori Skema</span>
            <select id="category_id" name="category_id" required
                class="{{ $inputClass }} {{ $errors->has('category_id') ? 'border-light-error' : 'border-light-outline' }}">
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $categoryId === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="font-body text-body-md text-light-error">{{ $message }}</p> @enderror
        </label>

        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Jenis Hibah</span>
            <select id="type" name="type" required
                class="{{ $inputClass }} {{ $errors->has('type') ? 'border-light-error' : 'border-light-outline' }}">
                <option value="penelitian" @selected($type === 'penelitian')>Penelitian</option>
                <option value="pengabdian" @selected($type === 'pengabdian')>Pengabdian</option>
            </select>
            @error('type') <p class="font-body text-body-md text-light-error">{{ $message }}</p> @enderror
        </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Tahun Anggaran</span>
            <input id="year" name="year" type="number" required min="2000" max="2100" value="{{ $year }}"
                class="{{ $inputClass }} tabular-nums {{ $errors->has('year') ? 'border-light-error' : 'border-light-outline' }}">
            @error('year') <p class="font-body text-body-md text-light-error">{{ $message }}</p> @enderror
        </label>

        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Kuota Proposal (opsional)</span>
            <input id="quota" name="quota" type="number" min="0" max="10000" value="{{ $quota }}"
                class="{{ $inputClass }} tabular-nums {{ $errors->has('quota') ? 'border-light-error' : 'border-light-outline' }}">
            @error('quota') <p class="font-body text-body-md text-light-error">{{ $message }}</p> @enderror
        </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Status Pendaftaran</span>
            <select id="status" name="status" required
                class="{{ $inputClass }} {{ $errors->has('status') ? 'border-light-error' : 'border-light-outline' }}">
                <option value="dibuka" @selected($status === 'dibuka')>Dibuka</option>
                <option value="segera_ditutup" @selected($status === 'segera_ditutup')>Segera Ditutup</option>
                <option value="ditutup" @selected($status === 'ditutup')>Ditutup</option>
            </select>
            @error('status') <p class="font-body text-body-md text-light-error">{{ $message }}</p> @enderror
        </label>

        <label class="{{ $labelClass }}">
            <span class="{{ $labelTextClass }}">Dipublikasikan pada (opsional)</span>
            <input id="published_at" name="published_at" type="datetime-local" value="{{ $publishedAt }}"
                class="{{ $inputClass }} tabular-nums {{ $errors->has('published_at') ? 'border-light-error' : 'border-light-outline' }}">
            @error('published_at') <p class="font-body text-body-md text-light-error">{{ $message }}</p> @enderror
        </label>
    </div>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">Ringkasan Skema</span>
        <textarea id="summary" name="summary" rows="4" maxlength="2000"
            class="{{ $inputClass }} {{ $errors->has('summary') ? 'border-light-error' : 'border-light-outline' }}">{{ $summary }}</textarea>
        @error('summary') <p class="font-body text-body-md text-light-error">{{ $message }}</p> @enderror
    </label>

    <label class="{{ $labelClass }}">
        <span class="{{ $labelTextClass }}">URL Thumbnail (opsional)</span>
        <input id="thumbnail_url" name="thumbnail_url" type="text" maxlength="2048" value="{{ $thumbnailUrl }}"
            class="{{ $inputClass }} {{ $errors->has('thumbnail_url') ? 'border-light-error' : 'border-light-outline' }}">
        @error('thumbnail_url') <p class="font-body text-body-md text-light-error">{{ $message }}</p> @enderror
    </label>
</div>
