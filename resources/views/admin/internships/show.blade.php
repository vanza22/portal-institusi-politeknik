@extends('layouts.admin')

@section('title', 'Detail Lowongan Magang')

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Detail Lowongan Magang
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Informasi lengkap lowongan magang.
            </p>
        </div>

        <a href="{{ route('admin.internships.index') }}"
           class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-800">
                {{ $internship->title }}
            </h2>

            <p class="text-gray-500 mt-1">
                {{ $internship->partner->company_name ?? 'Perusahaan tidak tersedia' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-gray-500">Lokasi</p>
                <p class="font-medium text-gray-800 mt-1">
                    {{ $internship->location }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Kuota Peserta</p>
                <p class="font-medium text-gray-800 mt-1">
                    {{ $internship->quota }} orang
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal Pembukaan</p>
                <p class="font-medium text-gray-800 mt-1">
                    {{ $internship->opening_date->format('d-m-Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal Penutupan</p>
                <p class="font-medium text-gray-800 mt-1">
                    {{ $internship->closing_date->format('d-m-Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status Lowongan</p>
                <p class="mt-1">
                    @if ($internship->status === 'open')
                        <span class="px-3 py-1 rounded-full text-sm bg-green-100 text-green-700">
                            Dibuka
                        </span>
                    @elseif ($internship->status === 'closed')
                        <span class="px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-700">
                            Ditutup
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-sm bg-amber-100 text-amber-700">
                            Draft
                        </span>
                    @endif
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Slug</p>
                <p class="font-medium text-gray-800 mt-1 break-all">
                    {{ $internship->slug }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Deskripsi Lowongan</p>
                <p class="text-gray-800 mt-1 whitespace-pre-line">
                    {{ $internship->description }}
                </p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Persyaratan</p>
                <p class="text-gray-800 mt-1 whitespace-pre-line">
                    {{ $internship->qualifications ?: '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Dibuat</p>
                <p class="text-gray-800 mt-1">
                    {{ $internship->created_at->format('d-m-Y H:i') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Terakhir Diperbarui</p>
                <p class="text-gray-800 mt-1">
                    {{ $internship->updated_at->format('d-m-Y H:i') }}
                </p>
            </div>

        </div>

        <div class="flex justify-end mt-8 pt-5 border-t">
            <a href="{{ route('admin.internships.edit', $internship) }}"
               class="px-5 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600">
                Edit Lowongan
            </a>
        </div>

    </div>
</div>
@endsection