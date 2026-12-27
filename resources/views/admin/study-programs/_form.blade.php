<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">
            Nama Program Studi *
        </label>
        <input type="text" id="name" name="name"
            value="{{ old('name', $studyProgram->name ?? '') }}"
            required maxlength="255"
            class="mt-1 w-full rounded-lg border-gray-300 shadow-sm">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="degree_level" class="block text-sm font-medium text-gray-700">
            Jenjang Pendidikan
        </label>
        <select id="degree_level" name="degree_level"
            class="mt-1 w-full rounded-lg border-gray-300 shadow-sm">
            <option value="">Pilih jenjang</option>
            @foreach (['D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3'] as $level)
                <option value="{{ $level }}"
                    @selected(old('degree_level', $studyProgram->degree_level ?? '') == $level)>
                    {{ $level }}
                </option>
            @endforeach
        </select>
        @error('degree_level') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">
            Deskripsi
        </label>
        <textarea id="description" name="description" rows="5"
            class="mt-1 w-full rounded-lg border-gray-300 shadow-sm">{{ old('description', $studyProgram->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="accreditation" class="block text-sm font-medium text-gray-700">
            Akreditasi
        </label>
        <input type="text" id="accreditation" name="accreditation"
            value="{{ old('accreditation', $studyProgram->accreditation ?? '') }}"
            maxlength="100"
            placeholder="Contoh: Baik Sekali"
            class="mt-1 w-full rounded-lg border-gray-300 shadow-sm">
        @error('accreditation') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="duration" class="block text-sm font-medium text-gray-700">
            Durasi Pendidikan
        </label>
        <input type="text" id="duration" name="duration"
            value="{{ old('duration', $studyProgram->duration ?? '') }}"
            maxlength="100"
            placeholder="Contoh: 3 tahun"
            class="mt-1 w-full rounded-lg border-gray-300 shadow-sm">
        @error('duration') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-gray-700">
            Gambar Program Studi
        </label>
        <input type="file" id="image" name="image" accept="image/*"
            class="mt-1 w-full rounded-lg border border-gray-300 p-2">
        @if (!empty($studyProgram?->image))
            <img src="{{ Storage::disk('s3')->url( $studyProgram->image) }}"
                alt="Gambar program studi" class="mt-3 h-32 rounded-lg object-cover">
        @endif
        @error('image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-gray-700">
            Status *
        </label>
        <select id="status" name="status" required
            class="mt-1 w-full rounded-lg border-gray-300 shadow-sm">
            <option value="active"
                @selected(old('status', $studyProgram->status ?? 'active') == 'active')>
                Aktif
            </option>
            <option value="inactive"
                @selected(old('status', $studyProgram->status ?? 'active') == 'inactive')>
                Tidak Aktif
            </option>
        </select>
        @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>