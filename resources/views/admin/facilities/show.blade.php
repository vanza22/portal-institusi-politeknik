@extends('layouts.admin')

@section('title', 'Detail Fasilitas')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    <div>
        <a href="{{ route('admin.facilities.index') }}"
            class="text-sm font-medium text-gray-500 hover:text-red-800">
            ← Kembali ke Fasilitas Kampus
        </a>

        <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Detail Fasilitas Kampus
                </h1>
                <p class="mt-1 text-sm text-gray-500">
                    Informasi lengkap fasilitas kampus.
                </p>
            </div>

            <a href="{{ route('admin.facilities.edit', $facility) }}"
                class="inline-flex justify-center rounded-lg bg-amber-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-amber-600">
                Edit Fasilitas
            </a>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        @if ($facility->image)
            <img src="{{ Storage::disk('s3')->url( $facility->image) }}"
                alt="{{ $facility->name }}"
                class="h-64 w-full object-cover">
        @else
            <div class="flex h-48 items-center justify-center bg-gray-100 text-gray-400">
                Foto fasilitas belum tersedia.
            </div>
        @endif

        <div class="space-y-5 p-6">

            <div>
                <p class="text-sm text-gray-500">Nama Fasilitas</p>
                <h2 class="mt-1 text-xl font-bold text-gray-800">
                    {{ $facility->name }}
                </h2>
            </div>

            <div>
                <p class="text-sm text-gray-500">Lokasi</p>
                <p class="mt-1 text-gray-800">
                    {{ $facility->location ?: 'Belum diisi' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Deskripsi</p>
                <p class="mt-1 whitespace-pre-line text-gray-700">
                    {{ $facility->description ?: 'Belum ada deskripsi.' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Slug</p>
                <p class="mt-1 break-all text-gray-700">
                    {{ $facility->slug }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status</p>
                <div class="mt-2">
                    @if ($facility->status === 'active')
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                            Aktif
                        </span>
                    @else
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                            Tidak Aktif
                        </span>
                    @endif
                </div>
            </div>

            <div class="border-t border-gray-100 pt-4 text-xs text-gray-400">
                Dibuat: {{ $facility->created_at?->format('d-m-Y H:i') }}
                <br>
                Terakhir diperbarui: {{ $facility->updated_at?->format('d-m-Y H:i') }}
            </div>

        </div>
    </div>
</div>
@endsection