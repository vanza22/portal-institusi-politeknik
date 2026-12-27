@extends('layouts.admin')

@section('title', 'Detail Mitra Industri')

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Detail Mitra Industri
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Informasi lengkap perusahaan mitra.
            </p>
        </div>

        <a href="{{ route('admin.partners.index') }}"
           class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

        @if ($partner->logo)
            <div class="mb-6">
                <img src="{{ Storage::disk('s3')->url( $partner->logo) }}"
                     alt="Logo {{ $partner->company_name }}"
                     class="w-24 h-24 object-contain rounded-lg border p-2">
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-gray-500">Nama Perusahaan</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ $partner->company_name }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Bidang Industri</p>
                <p class="font-semibold text-gray-800 mt-1">
                    {{ $partner->industry ?: '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Website</p>
                <p class="font-semibold text-gray-800 mt-1">
                    @if ($partner->website)
                        <a href="{{ $partner->website }}"
                           target="_blank"
                           class="text-blue-600 hover:underline">
                            {{ $partner->website }}
                        </a>
                    @else
                        -
                    @endif
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status Kemitraan</p>
                <p class="mt-1">
                    @if ($partner->partnership_status === 'active')
                        <span class="px-3 py-1 rounded-full text-sm bg-green-100 text-green-700">
                            Aktif
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-700">
                            Tidak Aktif
                        </span>
                    @endif
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Alamat</p>
                <p class="text-gray-800 mt-1">
                    {{ $partner->address ?: '-' }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Deskripsi Perusahaan</p>
                <p class="text-gray-800 mt-1 whitespace-pre-line">
                    {{ $partner->description ?: '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Dibuat</p>
                <p class="text-gray-800 mt-1">
                    {{ $partner->created_at->format('d-m-Y H:i') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Terakhir Diperbarui</p>
                <p class="text-gray-800 mt-1">
                    {{ $partner->updated_at->format('d-m-Y H:i') }}
                </p>
            </div>

        </div>

        <div class="flex justify-end mt-8 pt-5 border-t">
            <a href="{{ route('admin.partners.edit', $partner) }}"
               class="px-5 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600">
                Edit Mitra
            </a>
        </div>

    </div>
</div>
@endsection