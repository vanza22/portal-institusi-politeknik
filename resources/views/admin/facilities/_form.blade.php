<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">
            Nama Fasilitas *
        </label>
        <input type="text" id="name" name="name"
            value="{{ old('name', $facility->name ?? '') }}"
            required maxlength="255"
            placeholder="Contoh: Laboratorium Komputer"
            class="mt-1 w-full rounded-lg border-gray-300 shadow-sm">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">
            Deskripsi Fasilitas
        </label>
        <textarea id="description" name="description" rows="5"
            placeholder="Jelaskan fasilitas dan kegunaannya..."
            class="mt-1 w-full rounded-lg border-gray-300 shadow-sm">{{ old('description', $facility->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="location" class="block text-sm font-medium text-gray-700">
            Lokasi Fasilitas
        </label>
        <input type="text" id="location" name="location"
            value="{{ old('location', $facility->location ?? '') }}"
            maxlength="255"
            placeholder="Contoh: Gedung A, Lantai 2"
            class="mt-1 w-full rounded-lg border-gray-300 shadow-sm">
        @error('location') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-gray-700">
            Foto Fasilitas
        </label>
        <input type="file" id="image" name="image" accept="image/*"
            class="mt-1 w-full rounded-lg border border-gray-300 p-2">

        @if (!empty($facility?->image))
            <img src="{{ Storage::disk('s3')->url( $facility->image) }}"
                alt="Foto fasilitas"
                class="mt-3 h-40 rounded-lg object-cover">
        @endif

        <p class="mt-1 text-xs text-gray-500">
            Format gambar JPG, PNG, atau format gambar lain yang didukung. Maksimal 2 MB.
        </p>
        @error('image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-gray-700">
            Status *
        </label>
        <select id="status" name="status" required
            class="mt-1 w-full rounded-lg border-gray-300 shadow-sm">
            <option value="active"
                @selected(old('status', $facility->status ?? 'active') == 'active')>
                Aktif
            </option>
            <option value="inactive"
                @selected(old('status', $facility->status ?? 'active') == 'inactive')>
                Tidak Aktif
            </option>
        </select>
        @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>