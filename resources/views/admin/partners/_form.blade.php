@csrf

<div class="space-y-5">
    <div>
        <label for="company_name" class="block text-sm font-medium mb-2">
            Nama Perusahaan *
        </label>
        <input
            type="text"
            id="company_name"
            name="company_name"
            value="{{ old('company_name', $partner->company_name ?? '') }}"
            required
            maxlength="255"
            class="w-full rounded-lg border border-stone-300 px-4 py-3"
            placeholder="Contoh: PT Teknologi Indonesia"
        >
        @error('company_name')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="industry" class="block text-sm font-medium mb-2">
            Bidang Industri
        </label>
        <input
            type="text"
            id="industry"
            name="industry"
            value="{{ old('industry', $partner->industry ?? '') }}"
            class="w-full rounded-lg border border-stone-300 px-4 py-3"
            placeholder="Contoh: Teknologi Informasi"
        >
        @error('industry')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="website" class="block text-sm font-medium mb-2">
            Website Perusahaan
        </label>
        <input
            type="url"
            id="website"
            name="website"
            value="{{ old('website', $partner->website ?? '') }}"
            class="w-full rounded-lg border border-stone-300 px-4 py-3"
            placeholder="https://contoh.com"
        >
        @error('website')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="address" class="block text-sm font-medium mb-2">
            Alamat Perusahaan
        </label>
        <textarea
            id="address"
            name="address"
            rows="3"
            class="w-full rounded-lg border border-stone-300 px-4 py-3"
            placeholder="Masukkan alamat perusahaan"
        >{{ old('address', $partner->address ?? '') }}</textarea>
        @error('address')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium mb-2">
            Deskripsi Perusahaan
        </label>
        <textarea
            id="description"
            name="description"
            rows="4"
            class="w-full rounded-lg border border-stone-300 px-4 py-3"
            placeholder="Jelaskan profil singkat perusahaan"
        >{{ old('description', $partner->description ?? '') }}</textarea>
        @error('description')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="logo" class="block text-sm font-medium mb-2">
            Logo Perusahaan
        </label>

        @if (!empty($partner?->logo))
            <img
                src="{{ Storage::disk('s3')->url( $partner->logo) }}"
                alt="Logo perusahaan"
                class="w-20 h-20 object-contain mb-3"
            >
        @endif

        <input
            type="file"
            id="logo"
            name="logo"
            accept=".jpg,.jpeg,.png,.webp"
            class="w-full rounded-lg border border-stone-300 p-3"
        >
        <p class="text-xs text-stone-500 mt-1">
            Format JPG, PNG, WEBP. Maksimal 2 MB.
        </p>
        @error('logo')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="partnership_status" class="block text-sm font-medium mb-2">
            Status Kemitraan *
        </label>
        <select
            id="partnership_status"
            name="partnership_status"
            required
            class="w-full rounded-lg border border-stone-300 px-4 py-3"
        >
            <option value="active"
                @selected(old('partnership_status', $partner->partnership_status ?? 'active') === 'active')>
                Aktif
            </option>
            <option value="inactive"
                @selected(old('partnership_status', $partner->partnership_status ?? '') === 'inactive')>
                Tidak Aktif
            </option>
        </select>
        @error('partnership_status')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-wrap gap-3 pt-3">
        <button
            type="submit"
            class="bg-red-900 hover:bg-red-950 text-white px-6 py-3 rounded-lg font-semibold"
        >
            {{ $buttonText }}
        </button>

        <a
            href="{{ route('admin.partners.index') }}"
            class="bg-stone-200 hover:bg-stone-300 text-stone-700 px-6 py-3 rounded-lg"
        >
            Batal
        </a>
    </div>
</div>