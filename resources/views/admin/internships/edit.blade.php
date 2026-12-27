@extends('layouts.admin')

@section('title', 'Edit Lowongan Magang')

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Edit Lowongan Magang
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Perbarui informasi lowongan magang.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form action="{{ route('admin.internships.update', $internship) }}"
              method="POST">
            @method('PUT')

            @include('admin.internships._form', [
                'submitLabel' => 'Simpan Perubahan'
            ])
        </form>
    </div>

</div>
@endsection