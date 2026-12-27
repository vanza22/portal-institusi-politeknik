@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <a href="{{ route('admin.study-programs.index') }}"
            class="text-sm text-gray-500 hover:text-red-800">
            ← Kembali ke Program Studi
        </a>
        <h1 class="mt-3 text-2xl font-bold text-gray-800">Edit Program Studi</h1>
        <p class="mt-1 text-sm text-gray-500">{{ $studyProgram->name }}</p>
    </div>

    <form action="{{ route('admin.study-programs.update', $studyProgram) }}"
        method="POST" enctype="multipart/form-data"
        class="space-y-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')

        @include('admin.study-programs._form')

        <div class="flex justify-end gap-3 border-t pt-5">
            <a href="{{ route('admin.study-programs.index') }}"
                class="rounded-lg border px-4 py-2 text-gray-700 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit"
                class="rounded-lg bg-red-800 px-5 py-2 text-white hover:bg-red-900">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection