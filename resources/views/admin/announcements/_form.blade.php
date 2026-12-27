@csrf

<div class="space-y-5">
    <div>
        <label for="title" class="mb-2 block text-sm font-medium text-stone-700">Judul Pengumuman *</label>
        <input type="text" id="title" name="title"
            value="{{ old('title', $announcement->title ?? '') }}"
            required
            class="w-full rounded-lg border border-stone-300 px-4 py-2.5">
        @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category" class="mb-2 block text-sm font-medium text-stone-700">Kategori</label>
        <input type="text" id="category" name="category"
            value="{{ old('category', $announcement->category ?? '') }}"
            placeholder="Contoh: Akademik, Kemahasiswaan, Administrasi"
            class="w-full rounded-lg border border-stone-300 px-4 py-2.5">
        @error('category') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="content" class="mb-2 block text-sm font-medium text-stone-700">Isi Pengumuman *</label>
        <textarea id="content" name="content" rows="8" required
            class="w-full rounded-lg border border-stone-300 px-4 py-2.5">{{ old('content', $announcement->content ?? '') }}</textarea>
        @error('content') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="published_at" class="mb-2 block text-sm font-medium text-stone-700">Tanggal Publikasi</label>
        <input type="datetime-local" id="published_at" name="published_at"
            value="{{ old('published_at', isset($announcement) && $announcement->published_at ? $announcement->published_at->format('Y-m-d\TH:i') : '') }}"
            class="w-full rounded-lg border border-stone-300 px-4 py-2.5">
        @error('published_at') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="mb-2 block text-sm font-medium text-stone-700">Status *</label>
        <select id="status" name="status" required
            class="w-full rounded-lg border border-stone-300 px-4 py-2.5">
            <option value="draft" {{ old('status', $announcement->status ?? 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ old('status', $announcement->status ?? 'draft') === 'published' ? 'selected' : '' }}>Terbit</option>
        </select>
        @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-wrap gap-3 pt-3">
        <button type="submit"
            class="rounded-lg bg-red-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-800">
            {{ $submitLabel }}
        </button>

        <a href="{{ route('admin.announcements.index') }}"
            class="rounded-lg border border-stone-300 px-5 py-2.5 text-sm font-semibold text-stone-700 hover:bg-stone-50">
            Batal
        </a>
    </div>
</div>