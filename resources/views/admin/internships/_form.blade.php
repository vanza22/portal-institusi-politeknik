@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Judul Lowongan *
        </label>
        <input type="text"
               name="title"
               value="{{ old('title', $internship?->title) }}"
               required
               placeholder="Contoh: Web Developer Intern"
               class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
        @error('title')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Perusahaan Mitra *
        </label>
        <select name="partner_id"
                required
                class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
            <option value="">Pilih Perusahaan</option>
            @foreach ($partners as $partner)
                <option value="{{ $partner->id }}"
                    @selected(old('partner_id', $internship?->partner_id) == $partner->id)>
                    {{ $partner->company_name }}
                </option>
            @endforeach
        </select>
        @error('partner_id')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Lokasi *
        </label>
        <input type="text"
               name="location"
               value="{{ old('location', $internship?->location) }}"
               required
               placeholder="Contoh: Banjarmasin"
               class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
        @error('location')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Kuota Peserta *
        </label>
        <input type="number"
               name="quota"
               min="1"
               value="{{ old('quota', $internship?->quota ?? 1) }}"
               required
               class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
        @error('quota')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Tanggal Pembukaan *
        </label>
        <input type="date"
               name="opening_date"
               value="{{ old('opening_date', $internship?->opening_date?->format('Y-m-d')) }}"
               required
               class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
        @error('opening_date')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Tanggal Penutupan *
        </label>
        <input type="date"
               name="closing_date"
               value="{{ old('closing_date', $internship?->closing_date?->format('Y-m-d')) }}"
               required
               class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
        @error('closing_date')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Status *
        </label>
        <select name="status"
                required
                class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
            <option value="draft" @selected(old('status', $internship?->status ?? 'draft') === 'draft')>
                Draft
            </option>
            <option value="open" @selected(old('status', $internship?->status) === 'open')>
                Dibuka
            </option>
            <option value="closed" @selected(old('status', $internship?->status) === 'closed')>
                Ditutup
            </option>
        </select>
        @error('status')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Deskripsi Lowongan *
        </label>
        <textarea name="description"
                  rows="5"
                  required
                  placeholder="Jelaskan pekerjaan dan tanggung jawab peserta magang..."
                  class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">{{ old('description', $internship?->description) }}</textarea>
        @error('description')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Persyaratan
        </label>
        <textarea name="qualifications"
                  rows="4"
                  placeholder="Tuliskan persyaratan calon peserta..."
                  class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">{{ old('qualifications', $internship?->qualifications) }}</textarea>
        @error('qualifications')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

</div>

<div class="flex justify-end gap-3 mt-8 pt-5 border-t">
    <a href="{{ route('admin.internships.index') }}"
       class="px-5 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100">
        Batal
    </a>

    <button type="submit"
            class="px-5 py-2.5 bg-amber-500 text-white rounded-lg hover:bg-amber-600">
        {{ $submitLabel }}
    </button>
</div>