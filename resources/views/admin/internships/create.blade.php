@extends('layouts.admin')

@section('title', 'Tambah Lowongan Magang')

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Tambah Lowongan Magang
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Masukkan informasi lowongan magang baru.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form action="{{ route('admin.internships.store') }}" method="POST">
            @include('admin.internships._form', [
                'internship' => null,
                'submitLabel' => 'Simpan Lowongan'
            ])
        </form>
    </div>

</div>
@endsection