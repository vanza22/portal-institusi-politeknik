@extends('layouts.admin')

@section('title', 'Edit Fasilitas')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    <div>
        <a href="{{ route('admin.facilities.index') }}"
            class="text-sm font-medium text-gray-500 hover:text-red-800">
            ← Kembali ke Fasilitas Kampus
        </a>

        <h1 class="mt-3 text-2xl font-bold text-gray-800">
            Edit Fasilitas Kampus
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Perbarui informasi fasilitas: {{ $facility->name }}.
        </p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <form action="{{ route('admin.facilities.update', $facility) }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6">

            @csrf
            @method('PUT')

            @include('admin.facilities._form')

            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.facilities.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                    class="rounded-lg bg-red-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-900">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection