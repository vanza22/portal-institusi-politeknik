@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.study-programs.index') }}"
                class="text-sm text-gray-500 hover:text-red-800">
                ← Kembali ke Program Studi
            </a>
            <h1 class="mt-3 text-2xl font-bold text-gray-800">Detail Program Studi</h1>
        </div>

        <a href="{{ route('admin.study-programs.edit', $studyProgram) }}"
            class="rounded-lg bg-amber-500 px-4 py-2 text-white hover:bg-amber-600">
            Edit Program Studi
        </a>
    </div>

    <div class="space-y-5 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        @if ($studyProgram->image)
            <img src="{{ Storage::disk('s3')->url( $studyProgram->image) }}"
                alt="{{ $studyProgram->name }}"
                class="h-56 w-full rounded-lg object-cover">
        @endif

        <div>
            <p class="text-sm text-gray-500">Nama Program Studi</p>
            <h2 class="mt-1 text-xl font-bold text-gray-800">{{ $studyProgram->name }}</h2>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">Jenjang Pendidikan</p>
                <p class="mt-1 font-medium text-gray-800">{{ $studyProgram->degree_level ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Akreditasi</p>
                <p class="mt-1 font-medium text-gray-800">{{ $studyProgram->accreditation ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Durasi Pendidikan</p>
                <p class="mt-1 font-medium text-gray-800">{{ $studyProgram->duration ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Status</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $studyProgram->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                </p>
            </div>
        </div>

        <div>
            <p class="text-sm text-gray-500">Deskripsi</p>
            <p class="mt-1 whitespace-pre-line text-gray-800">
                {{ $studyProgram->description ?: 'Belum ada deskripsi.' }}
            </p>
        </div>

        <div>
            <p class="text-sm text-gray-500">Slug</p>
            <p class="mt-1 text-sm text-gray-700">{{ $studyProgram->slug }}</p>
        </div>
    </div>
</div>
@endsection